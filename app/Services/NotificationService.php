<?php

namespace App\Services;

use App\Models\Shop;
use App\Models\User;
use App\Models\Driver;
use App\Models\CollectionPoint;
use App\Models\Assignment;
use App\Models\Customer;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class NotificationService
{
    protected WhatsAppService $whatsapp;

    public function __construct(WhatsAppService $whatsapp)
    {
        $this->whatsapp = $whatsapp;
    }

    /**
     * Notify shop owner about new driver registration
     */
    public function notifyNewDriver(Driver $driver): void
    {
        try {
            $shopOwner = $driver->shop?->owner;
            
            if (!$shopOwner || empty($shopOwner->phone)) {
                Log::warning("WhatsApp notification skipped: no shop owner phone for driver ID: {$driver->id}");
                return;
            }

            $shopName = $driver->shop->name ?? 'Your Shop';
            
            $msg = "👨‍💼 *New Driver Registered - {$shopName}*\n\n"
                . "Driver: {$driver->name}\n"
                . "Phone: {$driver->phone}\n"
                . "Vehicle: {$driver->vehicle_type} ({$driver->vehicle_plate})\n"
                . "License: {$driver->license_number}\n\n"
                . "Collection Point: " . ($driver->collectionPoint?->name ?? 'Not assigned') . "\n\n"
                . "Please review and approve the driver.";
                
            $this->whatsapp->sendTemplate($shopOwner->phone, $msg, 'new_driver_notification');
            
            Log::info("WhatsApp notification sent to shop owner for new driver: {$driver->name}");
            
        } catch (\Throwable $e) {
            Log::error("Failed to send WhatsApp notification for new driver: " . $e->getMessage());
        }
    }

    /**
     * Notify driver about new assignment
     */
    public function notifyDriverAssignment(Driver $driver, Assignment $assignment): void
    {
        try {
            if (empty($driver->phone)) {
                Log::warning("WhatsApp notification skipped: no driver phone for driver ID: {$driver->id}");
                return;
            }

            $collectionPoint = $assignment->collectionPoint;
            
            $msg = "📍 *New Assignment - {$collectionPoint?->name}*\n\n"
                . "Hi {$driver->name},\n"
                . "You have been assigned to:\n"
                . "Collection Point: {$collectionPoint?->name}\n"
                . "Address: {$collectionPoint?->address}\n\n"
                . "Please check your dashboard for orders.";
                
            $this->whatsapp->sendTemplate($driver->phone, $msg, 'driver_assignment');
            
            Log::info("WhatsApp notification sent to driver for assignment: {$driver->name}");
            
        } catch (\Throwable $e) {
            Log::error("Failed to send WhatsApp notification for driver assignment: " . $e->getMessage());
        }
    }

    /**
     * Notify shop owner about new collection point
     */
    public function notifyNewCollectionPoint(CollectionPoint $collectionPoint): void
    {
        try {
            $shopOwner = $collectionPoint->shop?->owner;
            
            if (!$shopOwner || empty($shopOwner->phone)) {
                Log::warning("WhatsApp notification skipped: no shop owner phone for collection point ID: {$collectionPoint->id}");
                return;
            }

            $shopName = $collectionPoint->shop?->name ?? 'Your Shop';
            
            $msg = "📍 *New Collection Point Added - {$shopName}*\n\n"
                . "Collection Point: {$collectionPoint->name}\n"
                . "Address: {$collectionPoint->address}\n"
                . "Coordinates: {$collectionPoint->latitude}, {$collectionPoint->longitude}\n\n"
                . "You can now assign drivers to this location.";
                
            $this->whatsapp->sendTemplate($shopOwner->phone, $msg, 'new_collection_point');
            
            Log::info("WhatsApp notification sent to shop owner for new collection point: {$collectionPoint->name}");
            
        } catch (\Throwable $e) {
            Log::error("Failed to send WhatsApp notification for new collection point: " . $e->getMessage());
        }
    }

    /**
     * Notify shop owner about new customer registration
     */
    public function notifyNewCustomer(Customer $customer): void
    {
        try {
            $shopOwner = $customer->shop?->owner;
            
            if (!$shopOwner || empty($shopOwner->phone)) {
                Log::warning("WhatsApp notification skipped: no shop owner phone for customer ID: {$customer->id}");
                return;
            }

            $shopName = $customer->shop?->name ?? 'Your Shop';
            
            $msg = "👤 *New Customer Registered - {$shopName}*\n\n"
                . "Customer: {$customer->name}\n"
                . "Email: {$customer->email}\n"
                . "Phone: {$customer->phone}\n"
                . "City: {$customer->city}\n"
                . "Address: {$customer->address}\n\n"
                . "New customer ready to place orders!";
                
            $this->whatsapp->sendTemplate($shopOwner->phone, $msg, 'new_customer_notification');
            
            Log::info("WhatsApp notification sent to shop owner for new customer: {$customer->name}");
            
        } catch (\Throwable $e) {
            Log::error("Failed to send WhatsApp notification for new customer: " . $e->getMessage());
        }
    }

    /**
     * Notify driver about order assignment
     */
    public function notifyDriverOrderAssignment(Driver $driver, $orderNumber): void
    {
        try {
            if (empty($driver->phone)) {
                Log::warning("WhatsApp notification skipped: no driver phone for driver ID: {$driver->id}");
                return;
            }

            $msg = "📦 *New Order Assigned*\n\n"
                . "Hi {$driver->name},\n"
                . "You have a new order:\n"
                . "Order #: {$orderNumber}\n\n"
                . "Please check your dashboard for details and proceed to pickup.";
                
            $this->whatsapp->sendTemplate($driver->phone, $msg, 'order_assignment');
            
            Log::info("WhatsApp notification sent to driver for order assignment: {$orderNumber}");
            
        } catch (\Throwable $e) {
            Log::error("Failed to send WhatsApp notification for driver order assignment: " . $e->getMessage());
        }
    }

    /**
     * Send bulk notification to all drivers in a collection point
     */
    public function notifyCollectionPointDrivers(CollectionPoint $collectionPoint, string $message): void
    {
        try {
            $drivers = $collectionPoint->drivers()->where('is_online', true)->get();
            
            foreach ($drivers as $driver) {
                if (!empty($driver->phone)) {
                    $this->whatsapp->sendTemplate($driver->phone, $message, 'bulk_notification');
                }
            }
            
            Log::info("Bulk WhatsApp notification sent to {$drivers->count()} drivers in collection point: {$collectionPoint->name}");
            
        } catch (\Throwable $e) {
            Log::error("Failed to send bulk WhatsApp notification: " . $e->getMessage());
        }
    }
}
