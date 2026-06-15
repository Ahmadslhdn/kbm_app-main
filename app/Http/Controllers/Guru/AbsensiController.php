<?php

namespace App\Http\Controllers\Guru;

use App\Helpers\HariHelper;
use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\JadwalPelajaran;
use App\Models\BarcodeHistory;
use App\Services\HaversineService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    /**
     * Tampilkan daftar jadwal hari ini
     */
    public function index()
    {
        $guru = Auth::user()->guru;
        $jadwalHariIni = JadwalPelajaran::where('guru_id', $guru->id)
            ->where('hari', HariHelper::hariIni())
            ->get();

        return view('guru.absensi.index', compact('guru', 'jadwalHariIni'));
    }

    /**
     * Form absensi dengan barcode
     */
    public function create()
    {
        $guru = Auth::user()->guru;
        $jadwalHariIni = JadwalPelajaran::where('guru_id', $guru->id)
            ->where('hari', HariHelper::hariIni())
            ->get();

        return view('guru.absensi.create', compact('guru', 'jadwalHariIni'));
    }

    /**
     * Proses absensi - Simplified Geofencing
     * Alur: Scan Barcode → Cek Koordinat Kelas → Hitung Jarak → Validasi
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'jadwal_pelajaran_id' => 'required|exists:jadwal_pelajarans,id',
            'barcode_kelas' => 'required|exists:kelas,barcode',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric'
        ]);

        $guru = Auth::user()->guru;
        
        // 1. Ambil data jadwal
        $jadwal = JadwalPelajaran::find($validated['jadwal_pelajaran_id']);
        
        // 2. Cari kelas dari barcode
        $barcodeRecord = BarcodeHistory::where('barcode', $validated['barcode_kelas'])->first();
        
        if (!$barcodeRecord) {
            return back()->withErrors(['error' => 'Barcode tidak dikenali']);
        }

        $kelas = $barcodeRecord->kelas;

        // 3. Validasi kelas sesuai jadwal
        if ($jadwal->kelas_id !== $kelas->id) {
            return back()->withErrors(['error' => 'Barcode tidak sesuai jadwal']);
        }

        // 4. Cek apakah kelas punya koordinat
        if (!$kelas->hasKoordinat()) {
            return back()->withErrors(['error' => 'Koordinat kelas belum diatur']);
        }

        // 5. GEOFENCING - Hitung jarak dengan Haversine
        $jarakMeter = HaversineService::calculateDistance(
            $validated['latitude'],      // Posisi guru (dari GPS)
            $validated['longitude'],
            $kelas->latitude,            // Posisi kelas (dari DB)
            $kelas->longitude
        );

        // 6. Cek apakah dalam radius
        $dalamRadius = $jarakMeter <= $kelas->radius;

        if (!$dalamRadius) {
            return back()->withErrors([
                'error' => "Anda berada {$jarakMeter}m dari kelas. " .
                          "Maksimal {$kelas->radius}m. " .
                          "Silakan mendekati kelas."
            ]);
        }

        // 7. Cek sudah absen belum
        $sudahAbsen = Absensi::where('guru_id', $guru->id)
            ->where('jadwal_pelajaran_id', $jadwal->id)
            ->where('tanggal', today())
            ->exists();

        if ($sudahAbsen) {
            return back()->withErrors(['error' => 'Anda sudah absen hari ini']);
        }

        // 8. Tentukan status (hadir/terlambat)
        $status = now()->format('H:i') > $jadwal->jam_mulai ? 'terlambat' : 'hadir';

        // 9. Simpan absensi
        $absensi = Absensi::create([
            'guru_id' => $guru->id,
            'jadwal_pelajaran_id' => $jadwal->id,
            'kelas_id' => $kelas->id,
            'tanggal' => today(),
            'jam_masuk' => now()->format('H:i:s'),
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'jarak_dari_sekolah' => $jarakMeter,
            'status' => $status,
            'barcode_scan' => $validated['barcode_kelas'],
        ]);

        return redirect()->route('guru.agenda.create', $absensi->id)
            ->with('success', "Absensi berhasil! Jarak: {$jarakMeter}m. Lanjutkan input Agenda KBM (UC8).");
    }

    /**
     * API untuk cek lokasi real-time (simplified)
     * URL: /guru/absensi/lokasi?lat=X&lon=Y&kelas_id=Z
     */
    public function getLokasiSaat(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lon' => 'required|numeric',
            'kelas_id' => 'required|exists:kelas,id'
        ]);

        $kelas = \App\Models\Kelas::find($request->kelas_id);

        // Cek koordinat kelas
        if (!$kelas->hasKoordinat()) {
            return response()->json([
                'error' => 'Koordinat kelas belum diatur'
            ], 400);
        }

        // Hitung jarak dengan Haversine
        $jarak = HaversineService::calculateDistance(
            $request->lat,
            $request->lon,
            $kelas->latitude,
            $kelas->longitude
        );

        // Cek dalam radius
        $isValid = $jarak <= $kelas->radius;

        return response()->json([
            'jarak' => round($jarak, 1),        // Meter
            'radius' => $kelas->radius,           // Meter
            'is_valid' => $isValid,             // true/false
            'kelas' => $kelas->nama_kelas,
            'pesan' => $isValid 
                ? "✅ Dalam area kelas ({$jarak}m)" 
                : "❌ Jarak {$jarak}m (max {$kelas->radius}m)"
        ]);
    }

    /**
     * Tampilkan halaman absen keluar
     */
    public function createKeluar()
    {
        $guru = Auth::user()->guru;
        
        // Ambil absensi hari ini yang belum ada jam_keluar
        $absensiHariIni = Absensi::with(['jadwalPelajaran', 'kelas'])
            ->where('guru_id', $guru->id)
            ->whereDate('tanggal', today())
            ->whereNull('jam_keluar')
            ->get();

        return view('guru.absensi.keluar', compact('guru', 'absensiHariIni'));
    }

    /**
     * Proses absen keluar
     */
    public function storeKeluar(Request $request)
    {
        $validated = $request->validate([
            'absensi_id' => 'required|exists:absensis,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric'
        ]);

        $guru = Auth::user()->guru;
        $absensi = Absensi::where('guru_id', $guru->id)
            ->where('id', $validated['absensi_id'])
            ->whereDate('tanggal', today())
            ->whereNull('jam_keluar')
            ->first();

        if (!$absensi) {
            return back()->withErrors(['error' => 'Data absensi tidak ditemukan atau sudah absen keluar']);
        }

        // Validasi lokasi saat absen keluar
        $kelas = $absensi->kelas;
        
        if ($kelas && $kelas->hasKoordinat()) {
            $jarakMeter = HaversineService::calculateDistance(
                $validated['latitude'],
                $validated['longitude'],
                $kelas->latitude,
                $kelas->longitude
            );

            // Cek apakah dalam radius
            $dalamRadius = $jarakMeter <= $kelas->radius;

            if (!$dalamRadius) {
                return back()->withErrors([
                    'error' => "Anda berada {$jarakMeter}m dari kelas. " .
                              "Maksimal {$kelas->radius}m. " .
                              "Silakan mendekati kelas."
                ]);
            }
        }

        // Update jam_keluar
        $absensi->update([
            'jam_keluar' => now()->format('H:i:s'),
            'latitude_keluar' => $validated['latitude'],
            'longitude_keluar' => $validated['longitude']
        ]);

        return redirect()->route('guru.absensi.index')
            ->with('success', 'Absen keluar berhasil!');
    }

    /**
     * Handle absen bentrok - Cek apakah guru sudah absen masuk hari ini
     */
    public function cekAbsensiHariIni($guruId, $jadwalId)
    {
        $absensi = Absensi::where('guru_id', $guruId)
            ->where('jadwal_pelajaran_id', $jadwalId)
            ->whereDate('tanggal', today())
            ->first();

        return response()->json([
            'sudah_absen' => $absensi !== null,
            'absensi' => $absensi ? [
                'jam_masuk' => $absensi->jam_masuk,
                'jam_keluar' => $absensi->jam_keluar,
                'status' => $absensi->status
            ] : null
        ]);
    }
}
