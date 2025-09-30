<?php
namespace App\Services;

use App\Models\CollectionPoint;
use App\Models\Driver;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderAssignmentService
{
    /**
     * Finds the nearest available driver to a given collection point.
     *
     * @param CollectionPoint $collectionPoint
     * @param int $radiusInKm The maximum distance to search for a driver.
     * @return Driver|null
     */
    public function findNearestDriver(CollectionPoint $collectionPoint, int $radiusInKm = 50): ?Driver
    {
        // Haversine formula to calculate distance between two lat/lng points.
        // 6371 is the radius of the Earth in kilometers.
        $haversine = "(
            6371 * acos(
                cos(radians(?))
                * cos(radians(driver_current_lat))
                * cos(radians(driver_current_lng) - radians(?))
                + sin(radians(?)) * sin(radians(driver_current_lat))
            )
        )";

        return Driver::select('id', 'name')
            ->selectRaw("{$haversine} AS distance", [
                $collectionPoint->lat,
                $collectionPoint->lng,
                $collectionPoint->lat,
            ])
            ->having('distance', '<=', $radiusInKm)
            ->orderBy('distance', 'asc')
            ->first();
    }

    /**
     * Assigns all pending orders for a collection point to a specific driver.
     *
     * @param CollectionPoint $collectionPoint
     * @param Driver $driver
     * @return int The number of orders assigned.
     */
    public function assignOrdersToDriver(CollectionPoint $collectionPoint, Driver $driver): int
    {
        // Use a transaction to ensure data integrity.
        // If one update fails, all are rolled back.
        return DB::transaction(function () use ($collectionPoint, $driver) {
            return Order::where('collection_point_id', $collectionPoint->id)
                ->whereNull('driver_id')  // Only assign unassigned orders
                ->where('status', 'paid') // Or whatever status means "ready for assignment"
                ->update(['driver_id' => $driver->id]);
        });
    }
}
