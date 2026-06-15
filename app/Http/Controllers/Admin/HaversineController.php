<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Services\HaversineService;
use Illuminate\Http\Request;

class HaversineController extends Controller
{
    /**
     * Tampilkan halaman perhitungan Haversine realtime
     */
    public function index()
    {
        $kelas = Kelas::all();
        
        return view('admin.haversine.index', compact('kelas'));
    }

    /**
     * Hitung jarak antara dua titik koordinat
     */
    public function hitung(Request $request)
    {
        $validated = $request->validate([
            'lat1' => 'required|numeric',
            'lon1' => 'required|numeric',
            'lat2' => 'required|numeric',
            'lon2' => 'required|numeric',
        ]);

        $jarak = HaversineService::calculateDistance(
            $validated['lat1'],
            $validated['lon1'],
            $validated['lat2'],
            $validated['lon2']
        );

        return response()->json([
            'jarak_meter' => round($jarak, 2),
            'jarak_kilometer' => round($jarak / 1000, 4),
            'titik1' => [
                'latitude' => $validated['lat1'],
                'longitude' => $validated['lon1']
            ],
            'titik2' => [
                'latitude' => $validated['lat2'],
                'longitude' => $validated['lon2']
            ]
        ]);
    }

    /**
     * Validasi apakah posisi user dalam radius kelas
     */
    public function validasi(Request $request)
    {
        $validated = $request->validate([
            'user_lat' => 'required|numeric',
            'user_lon' => 'required|numeric',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        $kelas = Kelas::find($validated['kelas_id']);

        if (!$kelas->hasKoordinat()) {
            return response()->json([
                'error' => 'Koordinat kelas belum diatur'
            ], 400);
        }

        $result = HaversineService::validateGeofencing(
            $validated['user_lat'],
            $validated['user_lon'],
            $kelas->latitude,
            $kelas->longitude,
            $kelas->radius
        );

        return response()->json([
            'kelas' => $kelas->nama_kelas,
            'kelas_koordinat' => [
                'latitude' => $kelas->latitude,
                'longitude' => $kelas->longitude
            ],
            'user_koordinat' => [
                'latitude' => $validated['user_lat'],
                'longitude' => $validated['user_lon']
            ],
            'radius' => $kelas->radius,
            'jarak_meter' => round($result['distance'], 2),
            'is_valid' => $result['is_valid'],
            'message' => $result['message']
        ]);
    }
}
