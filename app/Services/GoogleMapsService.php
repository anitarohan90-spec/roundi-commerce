<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class GoogleMapsService
{
    protected string $apiKey;
    protected string $baseUrl = 'https://maps.googleapis.com/maps/api/distancematrix/json';

    public function __construct()
    {
        $this->apiKey = config('services.google_maps.key'); // Ensure consistent config usage
    }

    /**
     * Fetch travel data between two points.
     */
    protected function fetchTravelData(
        float $originLat,
        float $originLng,
        float $destLat,
        float $destLng,
        string $mode = 'driving'
    ): ?array {
        $response = Http::get($this->baseUrl, [
            'origins'      => "{$originLat},{$originLng}",
            'destinations' => "{$destLat},{$destLng}",
            'mode'         => $mode,
            'key'          => $this->apiKey,
        ]);

        if (! $response->ok() || $response->json('status') !== 'OK') {
            return null;
        }

        return $response->json('rows.0.elements.0');
    }

    /**
     * Get travel duration in seconds.
     */
    public function getTravelDuration(
        float $originLat,
        float $originLng,
        float $destLat,
        float $destLng
    ): ?int {
        $element = $this->fetchTravelData($originLat, $originLng, $destLat, $destLng);

        return $element['duration']['value'] ?? null; // seconds
    }

    /**
     * Get ETA in minutes (rounded up).
     */
    public function etaInMinutes(
        float $originLat,
        float $originLng,
        float $destLat,
        float $destLng
    ): ?int {
        $seconds = $this->getTravelDuration($originLat, $originLng, $destLat, $destLng);

        return $seconds ? (int) ceil($seconds / 60) : null;
    }
}
