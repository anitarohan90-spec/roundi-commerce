<?php
namespace App\Payments;

use App\Models\Order;
use App\Models\Shop;
use App\Payments\Contracts\PaymentGateway;
use App\Services\Traits\HandlesTokenErrors;
use App\Services\TenantService;
use App\Support\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\ServerException;

class PesapalGateway implements PaymentGateway
{
    protected string $base;
    protected string $token;
    protected TenantService $tenantService;
    use HandlesTokenErrors;

    public function __construct(TenantService $tenantService)
    {
        $this->tenantService = $tenantService;
        $this->base = $this->getBaseUrl();
        $this->token = $this->accessToken();
    }

    protected function getBaseUrl(): string
    {
        $tenant = $this->tenantService->getTenant();
        $pesapalEnv = $tenant?->getSetting('pesapal_env', 'sandbox') ?? 'sandbox';
        
        return $pesapalEnv === 'production'
            ? 'https://pay.pesapal.com/v3'
            : 'https://cybqa.pesapal.com/pesapalv3'; // sandbox base
    }

    protected function getTenantSetting(string $key, $default = null)
    {
        $tenant = $this->tenantService->getTenant();
        return $tenant?->getSetting($key, $default) ?? $default;
    }

    protected function accessToken(): string
    {
        try {
            $consumerKey = $this->getTenantSetting('pesapal_consumer_key');
            $consumerSecret = $this->getTenantSetting('pesapal_consumer_secret');
            
            if (!$consumerKey || !$consumerSecret) {
                throw new \Exception('Pesapal credentials not configured for this tenant');
            }
            
            $res = Http::client()->post($this->base . '/api/Auth/RequestToken', [
                'json' => [
                    'consumer_key'    => $consumerKey,
                    'consumer_secret' => $consumerSecret,
                ]
            ]);

            $data = json_decode($res->getBody(), true) ?? [];

            if (!isset($data['token'])) {
                Log::error('Pesapal token request failed', [
                    'status'   => $res->getStatusCode(),
                    'response' => $res->getBody(),
                    'parsed'   => $data,
                ]);

                $this->handleTokenError('Pesapal', $data, $res->getStatusCode());
                return '';
            }

            return $data['token'];
        } catch (\Throwable $e) {
            Log::error('Pesapal token exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            $this->handleTokenError('Pesapal', ['exception' => $e->getMessage()], 500);
            return '';
        }
    }

    protected function ensureIpnId(): string
    {
        try {
            $ipnUrl = $this->getTenantSetting('pesapal_ipn_url') ?: route('pesapal.ipn');
            $res = Http::client()->post($this->base . '/api/URLSetup/RegisterIPN', [
                'headers' => ['Authorization' => 'Bearer ' . $this->token],
                'json' => [
                    'url'  => $ipnUrl,
                    'ipn_notification_type' => 'POST',
                ]
            ]);

            $data = json_decode($res->getBody(), true) ?? [];
            return $data['ipn_id'] ?? '';
        } catch (ServerException|RequestException $e) {
            Log::error('Pesapal IPN registration failed', ['message' => $e->getMessage()]);
            throw new \Exception("Unable to register payment notification URL. Please try again later.");
        }
    }

    public function initiate(Order $order, array $payload = []): array
    {
        try {
            $ipnId = $this->ensureIpnId();
            $callbackUrl = $this->getTenantSetting('pesapal_callback_url') ?: route('pesapal.callback');

            $body = [
                "id"               => (string) Str::uuid(),
                "currency"         => "KES",
                "amount"           => number_format($order->total, 2, '.', ''),
                "description"      => "Order " . $order->order_number,
                "callback_url"     => $callbackUrl,
                "notification_id"  => $ipnId,
                "branch"           => "Online",
                "billing_address"  => [
                    "email_address" => $payload['email'] ?? ($order->user->email ?? 'customer@example.com'),
                    "phone_number"  => $payload['phone'] ?? null,
                    "first_name"    => $payload['first_name'] ?? 'Customer',
                    "last_name"     => $payload['last_name'] ?? 'Ecommerce',
                ]
            ];

            $res = Http::client()->post($this->base . '/api/Transactions/SubmitOrderRequest', [
                'headers' => ['Authorization' => 'Bearer ' . $this->token],
                'json'    => $body
            ]);

            $data = json_decode($res->getBody(), true) ?? [];

            $order->update([
                'payment_method' => 'pesapal',
                'provider_ref'   => $data['order_tracking_id'] ?? null,
                'status'         => 'pending',
                'meta'           => array_merge($order->meta ?? [], ['pesapal_request' => $body]),
            ]);

            // inside initiate()
return [
    'status'   => 'initiated',
    'message'  => 'Redirecting to Pesapal for payment...',
    'redirect' => $data['redirect_url'] ?? null,
    'provider' => 'pesapal',
];

        } catch (ServerException|RequestException $e) {
            Log::error('Pesapal initiate failed', ['message' => $e->getMessage()]);
            throw new \Exception("Payment service is temporarily unavailable. Please try again later.");
        }
    }

    public function handleCallback(array $data): Order
    {
        $trackingId = $data['OrderTrackingId'] ?? $data['order_tracking_id'] ?? null;

        $order = Order::where('provider_ref', $trackingId)->latest()->first();

        if ($order) {
            try {
                $res = Http::client()->get($this->base . '/api/Transactions/GetTransactionStatus?orderTrackingId=' . $trackingId, [
                    'headers' => ['Authorization' => 'Bearer ' . $this->token]
                ]);
                $status = json_decode($res->getBody(), true) ?? [];

                $mapped = match (strtolower($status['payment_status'] ?? '')) {
                    'completed' => 'paid',
                    'failed', 'invalid', 'reversed' => 'cancelled',
                    'pending', 'unknown' => 'pending',
                    default => 'pending'
                };

                $order->update([
                    'status' => $mapped,
                    'meta'   => array_merge($order->meta ?? [], ['pesapal_status' => $status]),
                ]);
            } catch (ServerException|RequestException $e) {
                Log::error('Pesapal callback query failed', ['message' => $e->getMessage()]);
                throw new \Exception("Unable to verify payment status at the moment.");
            }
        }

        return $order;
    }

    public function query(Order $order): array
    {
        try {
            $res = Http::client()->get($this->base . '/api/Transactions/GetTransactionStatus?orderTrackingId=' . $order->provider_ref, [
                'headers' => ['Authorization' => 'Bearer ' . $this->token]
            ]);
            return json_decode($res->getBody(), true) ?? [];
        } catch (ServerException|RequestException $e) {
            Log::error('Pesapal query failed', ['message' => $e->getMessage()]);
            return ['status' => 'unknown', 'error' => 'Could not reach payment gateway'];
        }
    }
}

