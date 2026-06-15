<?php

namespace Tests\Unit;

use App\Services\HaversineService;
use PHPUnit\Framework\TestCase;

class HaversineServiceTest extends TestCase
{
    /**
     * Test perhitungan jarak dengan algoritma Haversine
     */
    public function test_calculate_distance_between_two_points()
    {
        // Koordinat Jakarta
        $lat1 = -6.2088;
        $lon1 = 106.8456;
        
        // Koordinat Bandung (sekitar 120km dari Jakarta)
        $lat2 = -6.9175;
        $lon2 = 107.6191;
        
        $distance = HaversineService::calculateDistance($lat1, $lon1, $lat2, $lon2);
        
        // Jarak sekitar 120km = 120000 meter
        $this->assertGreaterThan(100000, $distance); // Lebih dari 100km
        $this->assertLessThan(150000, $distance);  // Kurang dari 150km
    }

    /**
     * Test jarak 0 untuk koordinat yang sama
     */
    public function test_zero_distance_for_same_coordinates()
    {
        $lat = -6.2088;
        $lon = 106.8456;
        
        $distance = HaversineService::calculateDistance($lat, $lon, $lat, $lon);
        
        $this->assertEquals(0, $distance);
    }

    /**
     * Test validasi radius - dalam radius
     */
    public function test_is_within_radius_true()
    {
        // Koordinat pusat
        $centerLat = -6.2088;
        $centerLon = 106.8456;
        
        // Koordinat dalam radius 100m
        $userLat = -6.2089;
        $userLon = 106.8457;
        
        $isWithin = HaversineService::isWithinRadius($userLat, $userLon, $centerLat, $centerLon, 100);
        
        $this->assertTrue($isWithin);
    }

    /**
     * Test validasi radius - luar radius
     */
    public function test_is_within_radius_false()
    {
        // Koordinat pusat
        $centerLat = -6.2088;
        $centerLon = 106.8456;
        
        // Koordinat di Jakarta, pusat di Bandung (jarak > 100km)
        $userLat = -6.9175; // Bandung
        $userLon = 107.6191;
        
        $isWithin = HaversineService::isWithinRadius($userLat, $userLon, $centerLat, $centerLon, 100);
        
        $this->assertFalse($isWithin);
    }

    /**
     * Test validasi geofencing
     */
    public function test_validate_geofencing()
    {
        $centerLat = -6.2088;
        $centerLon = 106.8456;
        $radius = 100;
        
        // Test dalam radius
        $result = HaversineService::validateGeofencing(
            -6.2089, 106.8457, // User location (dekat pusat)
            $centerLat, $centerLon,
            $radius
        );
        
        $this->assertArrayHasKey('distance', $result);
        $this->assertArrayHasKey('radius', $result);
        $this->assertArrayHasKey('is_valid', $result);
        $this->assertArrayHasKey('message', $result);
        $this->assertTrue($result['is_valid']);
        $this->assertEquals($radius, $result['radius']);
    }

    /**
     * Test jarak dalam meter untuk jarak dekat
     */
    public function test_short_distance_in_meters()
    {
        // Dua titik yang berdekatan (sekitar 50 meter)
        $lat1 = -6.208800;
        $lon1 = 106.845600;
        $lat2 = -6.208850;
        $lon2 = 106.845650;
        
        $distance = HaversineService::calculateDistance($lat1, $lon1, $lat2, $lon2);
        
        // Jarak sekitar 50-100 meter
        $this->assertGreaterThan(0, $distance);
        $this->assertLessThan(200, $distance);
    }

    /**
     * Test presisi perhitungan
     */
    public function test_calculation_precision()
    {
        $lat1 = 0;
        $lon1 = 0;
        $lat2 = 0;
        $lon2 = 1; // 1 derajat longitude di equator = sekitar 111km
        
        $distance = HaversineService::calculateDistance($lat1, $lon1, $lat2, $lon2);
        
        // 1 derajat longitude di equator = 111.32 km
        $this->assertGreaterThan(111000, $distance); // Lebih dari 111km
        $this->assertLessThan(112000, $distance);     // Kurang dari 112km
    }
}
