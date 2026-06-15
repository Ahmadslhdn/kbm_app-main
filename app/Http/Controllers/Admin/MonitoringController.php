<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Guru;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function dashboard()
    {
        $totalGuru = Guru::count();
        $hadirHariIni = Absensi::whereDate('tanggal', today())->where('status', 'hadir')->count();
        $terlambatHariIni = Absensi::whereDate('tanggal', today())->where('status', 'terlambat')->count();
        $absenHariIni = Absensi::whereDate('tanggal', today())->where('status', 'tidak_hadir')->count();

        $absensiBulanIni = Absensi::whereMonth('tanggal', now()->month)->get();

        $gurus = Guru::orderBy('nama')->get();

        $latestAbsensi = Absensi::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc')
            ->first();

        return view('admin.dashboard', compact(
            'totalGuru',
            'hadirHariIni',
            'terlambatHariIni',
            'absenHariIni',
            'absensiBulanIni',
            'gurus',
            'latestAbsensi'
        ));
    }

    public function monitoring()
    {
        $absensis = Absensi::with([
            'guru',
            'jadwalPelajaran.kelas',
            'agendaKbm.masterKbm',
        ])->whereDate('tanggal', today())
            ->get();

        return view('admin.monitoring.index', compact('absensis'));
    }

    /**
     * Get monitoring data in JSON format for AJAX refresh
     */
    public function getMonitoringData()
    {
        $absensis = Absensi::with([
            'guru',
            'jadwalPelajaran.kelas',
            'agendaKbm.masterKbm',
        ])->whereDate('tanggal', today())
            ->get();

        return response()->json([
            'success' => true,
            'data' => $absensis,
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    public function laporan()
    {
        return view('admin.laporan.index');
    }

    public function getLaporanData(Request $request)
    {
        $mode = $request->input('mode', 'range');

        [$dari, $sampai] = $this->resolveLaporanRange($request, $mode);

        $absensis = Absensi::with([
            'guru',
            'jadwalPelajaran.kelas',
            'agendaKbm.masterKbm',
        ])->whereBetween('tanggal', [$dari, $sampai])
            ->get();

        $validated = [
            'dari_tanggal' => $dari->toDateString(),
            'sampai_tanggal' => $sampai->toDateString(),
            'mode' => $mode,
        ];

        return view('admin.laporan.index', compact('absensis', 'validated'));
    }

    private function resolveLaporanRange(Request $request, string $mode)
    {
        // fallback
        $now = now();

        switch ($mode) {
            case 'hari':
                $hari = $request->input('hari');
                $dari = \Carbon\Carbon::parse($hari);
                $sampai = (clone $dari);
                break;

            case 'minggu':
                $minggu = $request->input('minggu');
                $dari = \Carbon\Carbon::parse($minggu);
                $sampai = (clone $dari)->addDays(6);
                break;

            case 'bulan':
                $bulan = $request->input('bulan'); // yyyy-mm
                $dari = \Carbon\Carbon::parse($bulan . '-01')->startOfMonth();
                $sampai = (clone $dari)->endOfMonth();
                break;

            case 'tahun':
                $tahun = $request->input('tahun');
                $dari = \Carbon\Carbon::createFromDate((int)$tahun, 1, 1)->startOfYear();
                $sampai = (clone $dari)->endOfYear();
                break;

            case 'tanggal':
                $tanggal = $request->input('tanggal_tertentu');
                $dari = \Carbon\Carbon::parse($tanggal);
                $sampai = (clone $dari);
                break;

            case 'range':
            default:
                $request->validate([
                    'dari_tanggal' => 'required|date',
                    'sampai_tanggal' => 'required|date|after_or_equal:dari_tanggal',
                ]);
                $dari = \Carbon\Carbon::parse($request->input('dari_tanggal'));
                $sampai = \Carbon\Carbon::parse($request->input('sampai_tanggal'));
                break;
        }

        // safety: if kosong, pakai hari ini
        if (!$dari || !$sampai) {
            $dari = $now;
            $sampai = $now;
        }

        return [$dari, $sampai];
    }

    private function hitungRingkasanAbsensi(\Carbon\Carbon $dari, \Carbon\Carbon $sampai): array
    {
        $base = Absensi::query()->whereBetween('tanggal', [$dari, $sampai]);

        return [
            'hadir' => (clone $base)->where('status', 'hadir')->count(),
            'terlambat' => (clone $base)->where('status', 'terlambat')->count(),
            'tidak_hadir' => (clone $base)->where('status', 'tidak_hadir')->count(),
            'izin' => (clone $base)->where('status', 'izin')->count(),
            'sakit' => (clone $base)->where('status', 'sakit')->count(),
        ];
    }



    public function cetakLaporan(Request $request)
    {
        $mode = $request->input('mode', 'range');
        [$dari, $sampai] = $this->resolveLaporanRange($request, $mode);

        $absensis = Absensi::with([
            'guru',
            'jadwalPelajaran.kelas',
            'agendaKbm.masterKbm',
        ])->whereBetween('tanggal', [$dari, $sampai])
            ->get();

        // ringkasan berdasarkan hasil query (sudah memperhitungkan filter guru jika ada)
        $ringkasan = [
            'hadir' => $absensis->where('status', 'hadir')->count(),
            'terlambat' => $absensis->where('status', 'terlambat')->count(),
            'tidak_hadir' => $absensis->where('status', 'tidak_hadir')->count(),
            'izin' => $absensis->where('status', 'izin')->count(),
            'sakit' => $absensis->where('status', 'sakit')->count(),
        ];

        $validated = [
            'dari_tanggal' => $dari->toDateString(),
            'sampai_tanggal' => $sampai->toDateString(),
            'mode' => $mode,
        ];

        return view('admin.laporan.cetak', compact('absensis', 'validated', 'ringkasan'));
    }



    /**
     * Export laporan ke PDF menggunakan DomPDF
     */
    public function exportPDF(Request $request)
    {
        $mode = $request->input('mode', 'range');
        [$dari, $sampai] = $this->resolveLaporanRange($request, $mode);

        $query = Absensi::with([
            'guru',
            'jadwalPelajaran.kelas',
            'agendaKbm.masterKbm',
        ])->whereBetween('tanggal', [$dari, $sampai]);

        // optional filter per guru
        $guruId = $request->input('guru_id');
        $guru = null;
        if ($guruId) {
            $query->where('guru_id', $guruId);
            $guru = Guru::find($guruId);
        }

        $absensis = $query->get();

        $validated = [
            'dari_tanggal' => $dari->toDateString(),
            'sampai_tanggal' => $sampai->toDateString(),
            'mode' => $mode,
        ];
        $ringkasan = $this->hitungRingkasanAbsensi($dari, $sampai);

        $layout = $request->input('layout', 'standard');

        if (!class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return back()->withErrors(['error' => 'DomPDF belum diinstall. Jalankan: composer require barryvdh/laravel-dompdf']);
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.laporan.pdf', compact('absensis', 'validated', 'ringkasan', 'layout', 'guru'));

        return $pdf->download(
            'laporan-absensi-' . $validated['dari_tanggal'] . '-sampai-' . $validated['sampai_tanggal'] . '.pdf'
        );
    }

}

