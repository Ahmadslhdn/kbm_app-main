<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\JadwalPelajaranController;
use App\Http\Controllers\Admin\MonitoringController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Guru\AbsensiController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\JadwalController;
use App\Http\Controllers\Guru\RiwayatAbsensiController;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            return redirect('/admin/dashboard');
        } else {
            return redirect('/guru/dashboard');
        }
    }
    return redirect('/login');
});

// Routes untuk Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [MonitoringController::class, 'dashboard'])->name('dashboard');
    
    // Kelola Data Guru
    Route::resource('guru', GuruController::class);
    
    // Kelola Kelas
    // Pastikan parameter resource menggunakan 'kelas' (bukan singular otomatis 'kela')
    Route::resource('kelas', KelasController::class)->parameters(['kelas' => 'kelas']);
    Route::get('/kelas/{kelas}/barcode', [KelasController::class, 'showBarcode'])->name('kelas.barcode');
    Route::get('/kelas/{kelas}/history', [KelasController::class, 'showHistory'])->name('kelas.history');
    Route::get('/kelas-print-all', [KelasController::class, 'printAll'])->name('kelas.print-all');

    // Kelola Data Siswa (placeholder)
    Route::get('/siswa', [\App\Http\Controllers\Admin\SiswaController::class, 'index'])->name('siswa.index');

    // Kelola Mapel
    Route::resource('mapel', \App\Http\Controllers\Admin\MapelController::class);
    
    // Kelola Jadwal Pelajaran
    Route::resource('jadwal', JadwalPelajaranController::class);
    
    // Kelola Master KBM (Prota, Prosem, Capaian Pembelajaran)
    Route::resource('master-kbm', \App\Http\Controllers\Admin\MasterKbmController::class);

    // Monitoring
    Route::get('/monitoring', [MonitoringController::class, 'monitoring'])->name('monitoring.index');
    Route::get('/monitoring/data', [MonitoringController::class, 'getMonitoringData'])->name('monitoring.data');
    
    // Haversine
    Route::get('/haversine', [\App\Http\Controllers\Admin\HaversineController::class, 'index'])->name('haversine.index');
    Route::post('/haversine/hitung', [\App\Http\Controllers\Admin\HaversineController::class, 'hitung'])->name('haversine.hitung');
    Route::post('/haversine/validasi', [\App\Http\Controllers\Admin\HaversineController::class, 'validasi'])->name('haversine.validasi');
    
    // Laporan
    Route::get('/laporan', [MonitoringController::class, 'laporan'])->name('laporan.index');
    Route::get('/laporan/data', [MonitoringController::class, 'getLaporanData'])->name('laporan.data');
    Route::get('/laporan/cetak', [MonitoringController::class, 'cetakLaporan'])->name('laporan.cetak');
    Route::get('/laporan/pdf', [MonitoringController::class, 'exportPDF'])->name('laporan.pdf');
});

// Routes untuk Guru
Route::middleware(['auth', 'guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
    
    // Absensi
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/absensi/create', [AbsensiController::class, 'create'])->name('absensi.create');
    Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::get('/absensi/lokasi', [AbsensiController::class, 'getLokasiSaat'])->name('absensi.lokasi');
    Route::get('/absensi/keluar', [AbsensiController::class, 'createKeluar'])->name('absensi.keluar');
    Route::post('/absensi/keluar', [AbsensiController::class, 'storeKeluar'])->name('absensi.keluar.store');
    Route::get('/absensi/cek/{guruId}/{jadwalId}', [AbsensiController::class, 'cekAbsensiHariIni'])
        ->name('absensi.cek')
        ->where(['guruId' => '[0-9]+', 'jadwalId' => '[0-9]+']);
    
    // UC8: Input Agenda KBM
    Route::get('/agenda/create/{absensi_id}', [\App\Http\Controllers\Guru\AgendaKbmController::class, 'create'])->name('agenda.create');
    Route::post('/agenda', [\App\Http\Controllers\Guru\AgendaKbmController::class, 'store'])->name('agenda.store');
    Route::get('/agenda', [\App\Http\Controllers\Guru\AgendaKbmController::class, 'index'])->name('agenda.index');

    // UC9: Input Rekap Absensi Siswa
    Route::get('/rekap-siswa', [\App\Http\Controllers\Guru\RekapAbsensiController::class, 'index'])->name('rekap-siswa.index');
    Route::get('/rekap-siswa/create/{absensi_id}', [\App\Http\Controllers\Guru\RekapAbsensiController::class, 'create'])->name('rekap-siswa.create');
    Route::post('/rekap-siswa', [\App\Http\Controllers\Guru\RekapAbsensiController::class, 'store'])->name('rekap-siswa.store');


    // Jadwal Mengajar
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    
    // Jadwal & Riwayat (gabungan UI)
    Route::get('/riwayat', [RiwayatAbsensiController::class, 'index'])->name('riwayat.index');
});

