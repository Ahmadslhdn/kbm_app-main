<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;

class RiwayatAbsensiController extends Controller
{
    public function index()
    {
        $guru = Auth::user()->guru;

        // Dataset gabungan versi sederhana: gunakan riwayat absensi, mapping kolom yang dibutuhkan UI
        $rows = Absensi::where('guru_id', $guru->id)
            ->with([
                'jadwalPelajaran',
                'jadwalPelajaran.kelas',
            ])
            ->latest('tanggal')
            ->paginate(10);

        return view('guru.jadwal-riwayat.index', [
            'rows' => $rows->through(function ($absensi) {
                $jadwal = $absensi->jadwalPelajaran;
                return (object) [
                    'hari' => optional($jadwal)->hari,
                    'jam_mulai' => optional($jadwal)->jam_mulai,
                    'jam_selesai' => optional($jadwal)->jam_selesai,
                    'mata_pelajaran' => optional($jadwal)->mata_pelajaran,
                    'nama_kelas' => optional(optional($jadwal)->kelas)->nama_kelas,
                    'ruang' => optional(optional($jadwal)->kelas)->ruang ?? null,
                    'status_kbm' => $absensi->status === 'hadir'
                        ? 'Selesai'
                        : ($absensi->status === 'terlambat' ? 'Sedang Berlangsung' : 'Terjadwal'),
                ];
            }),
        ]);
    }
}

