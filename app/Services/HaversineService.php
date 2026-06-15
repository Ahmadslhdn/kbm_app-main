<?php

namespace App\Services;

class HaversineService
{
    /**
     * Menghitung jarak antara dua titik koordinat menggunakan Algoritma Haversine
     * 
     * @param float $lat1 Latitude titik 1
     * @param float $lon1 Longitude titik 1
     * @param float $lat2 Latitude titik 2
     * @param float $lon2 Longitude titik 2
     * @return float Jarak dalam meter
     */
    public static function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        // Radius bumi dalam kilometer
        $R = 6371;

        // Konversi dari derajat ke radian
        $lat1Rad = deg2rad($lat1);
        $lat2Rad = deg2rad($lat2);
        $deltaLat = deg2rad($lat2 - $lat1);
        $deltaLon = deg2rad($lon2 - $lon1);

        // Rumus Haversine
        $a = sin($deltaLat / 2) * sin($deltaLat / 2) +
             cos($lat1Rad) * cos($lat2Rad) *
             sin($deltaLon / 2) * sin($deltaLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $R * $c;

        // Konversi dari kilometer ke meter
        return round($distance * 1000, 2);
    }

    /**
     * Validasi apakah posisi user berada dalam radius yang ditentukan
     * 
     * @param float $userLat Latitude user
     * @param float $userLon Longitude user
     * @param float $centerLat Latitude titik pusat
     * @param float $centerLon Longitude titik pusat
     * @param int $radius Radius dalam meter
     * @return bool
     */
    public static function isWithinRadius($userLat, $userLon, $centerLat, $centerLon, $radius)
    {
        $distance = self::calculateDistance($userLat, $userLon, $centerLat, $centerLon);
        return $distance <= $radius;
    }

    /**
     * Dapatkan informasi jarak dan status validasi
     * 
     * @param float $userLat Latitude user
     * @param float $userLon Longitude user
     * @param float $centerLat Latitude titik pusat
     * @param float $centerLon Longitude titik pusat
     * @param int $radius Radius dalam meter
     * @return array
     */
    public static function validateGeofencing($userLat, $userLon, $centerLat, $centerLon, $radius)
    {
        $distance = self::calculateDistance($userLat, $userLon, $centerLat, $centerLon);
        $isValid = self::isWithinRadius($userLat, $userLon, $centerLat, $centerLon, $radius);

        return [
            'distance' => $distance,
            'radius' => $radius,
            'is_valid' => $isValid,
            'message' => $isValid ? 'Lokasi valid' : 'Lokasi diluar jangkauan (' . ($distance - $radius) . 'm melebihi radius)'
        ];
    }
}
