<?php
namespace App\Payments;

use App\Models\Order;
use App\Payments\Contracts\PaymentGateway;
use App\Services\Traits\HandlesTokenErrors;
use App\Support\Http;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\ServerException;

class MpesaGateway implements PaymentGateway
{
    protected string $base;
    use HandlesTokenErrors;

    public function __construct()
    {
        $this->base = config('services.mpesa.base', env('MPESA_ENV') === 'production'
            ? 'https://api.safaricom.co.ke'
            : 'https://sandbox.safaricom.co.ke');
    }

    protected function token(): string
    {
        try {
            $res = Http::client()->get($this->base . '/oauth/v1/generate?grant_type=client_credentials', [
                'auth' => [env('MPESA_CONSUMER_KEY'), env('MPESA_CONSUMER_SECRET')],
            ]);

            $data = json_decode($res->getBody(), true);

            if (!isset($data['access_token'])) {
                $this->handleTokenError('M-Pesa', $data, $res->getStatusCode());
            }

            return $data['access_token'];
        } catch (ServerException|RequestException $e) {
            Log::error('M-Pesa token request failed', ['message' => $e->getMessage()]);
            throw new \Exception("Unable to connect to M-Pesa. Please try again later.");
        }
    }

    protected function stkPassword(string $timestamp): string
    {
        return base64_encode(env('MPESA_SHORTCODE') . env('MPESA_PASSKEY') . $timestamp);
    }

    public function initiate(Order $order, array $payload = []): array
    {
        try {
            $timestamp = Carbon::now()->format('YmdHis');
            $body = [
                "BusinessShortCode" => env('MPESA_SHORTCODE'),
                "Password"          => $this->stkPassword($timestamp),
                "Timestamp"         => $timestamp,
                "TransactionType"   => "CustomerPayBillOnline",
                "Amount"            => (int) round($order->total),
                "PartyA"            => $payload['phone'], // 2547XXXXXXXX
                "PartyB"            => env('MPESA_SHORTCODE'),
                "PhoneNumber"       => $payload['phone'],
                "CallBackURL"       => env('MPESA_CALLBACK_URL'),
                "AccountReference"  => $order->order_number,
                "TransactionDesc"   => "Order " . $order->order_number,
            ];

            $client = Http::client();
            $res = $client->post($this->base . '/mpesa/stkpush/v1/processrequest', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->token(),
                    'Content-Type'  => 'application/json',
                ],
                'json' => $body,
            ]);

            $data = json_decode($res->getBody(), true);
            $order->update([
                'payment_method' => 'mpesa',
                'provider_ref'   => $data['CheckoutRequestID'] ?? ($data['MerchantRequestID'] ?? Str::uuid()),
                'status'         => 'pending'
            ]);

            // inside initiate()
return [
    'status'   => 'initiated',
    'message'  => 'STK push sent. Check your phone to authorize.',
    'redirect' => null, // no redirect, user just approves on phone
    'provider' => 'mpesa',
];

        } catch (ServerException|RequestException $e) {
            Log::error('M-Pesa initiate failed', ['message' => $e->getMessage()]);
            throw new \Exception("Could not initiate M-Pesa payment. Please try again.");
        }
    }

    public function handleCallback(array $data): Order
    {
        $cb = data_get($data, 'Body.stkCallback', []);
        $resultCode = $cb['ResultCode'] ?? 1;
        $metadata = collect($cb['CallbackMetadata']['Item'] ?? [])
            ->mapWithKeys(fn($i) => [$i['Name'] => $i['Value'] ?? null])->all();

        $order = Order::where('order_number', $cb['CheckoutRequestID'] ?? $metadata['AccountReference'] ?? null)
            ->orWhere('provider_ref', $cb['CheckoutRequestID'] ?? null)
            ->latest()->first();

        if ($order) {
            $order->update([
                'status'       => $resultCode === 0 ? 'paid' : 'cancelled',
                'provider_ref' => $cb['CheckoutRequestID'] ?? $order->provider_ref,
                'meta'         => array_merge($order->meta ?? [], ['mpesa' => $cb, 'parsed' => $metadata]),
            ]);
        }

        return $order;
    }

    public function query(Order $order): array
    {
        return ['status' => $order->status];
    }
}

