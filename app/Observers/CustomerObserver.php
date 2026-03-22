<?php

namespace App\Observers;

use App\Models\Customer;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CustomerObserver
{
    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function saving(Customer $customer)
    {
        // If customer has no coords but has address
        if ((!$customer->latitude || !$customer->longitude) && $customer->address) {
            $fullAddress = trim("{$customer->address}, {$customer->city}");

            try {
                // Use OpenStreetMap Nominatim (Free API)
                $response = Http::get('https://nominatim.openstreetmap.org/search', [
                    'q' => $fullAddress,
                    'format' => 'json',
                    'limit' => 1,
                ]);

                if ($response->successful() && count($response->json()) > 0) {
                    $data = $response->json()[0];
                    $customer->latitude = $data['lat'];
                    $customer->longitude = $data['lon'];
                }
            } catch (\Exception $e) {
                // Log error but don't break saving
                Log::warning("Geocoding failed: " . $e->getMessage());
            }
        }
    }

    public function created(Customer $customer): void
    {
        // Notify shop owner about new customer registration
        $this->notificationService->notifyNewCustomer($customer);
    }
}
