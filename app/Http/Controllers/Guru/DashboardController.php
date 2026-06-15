<?php

namespace App\Http\Controllers\Guru;

use App\Helpers\HariHelper;
use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $guru = Auth::user()->guru;
        $jadwalHariIni = JadwalPelajaran::where('guru_id', $guru->id)
            ->where('hari', HariHelper::hariIni())
            ->orderBy('jam_mulai')
            ->get();

        $sudahAbsenHariIni = Absensi::where('guru_id', $guru->id)
            ->whereDate('tanggal', today())
            ->count();

        $riwayatAbsensi = Absensi::where('guru_id', $guru->id)
            ->latest('tanggal')
            ->limit(5)
            ->get();

        return view('guru.dashboard', compact('guru', 'jadwalHariIni', 'sudahAbsenHariIni', 'riwayatAbsensi'));
    }
}
