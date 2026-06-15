<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\AgendaKbm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RekapAbsensiController extends Controller
{
    public function index()
    {
        $guru = Auth::user()->guru;

        $agendas = AgendaKbm::whereHas('absensi', function ($q) use ($guru) {
            $q->where('guru_id', $guru->id);
        })
            ->with(['absensi.jadwalPelajaran', 'absensi.kelas', 'masterKbm'])
            ->latest()
            ->get();

        return view('guru.rekap-siswa.index', compact('agendas'));
    }

    public function create($absensi_id)
    {
        $guru = Auth::user()->guru;

        $absensi = Absensi::where('id', $absensi_id)
            ->where('guru_id', $guru->id)
            ->firstOrFail();

        $agendaExisting = AgendaKbm::where('absensi_id', $absensi->id)->first();

        return view('guru.rekap-siswa.create', compact('absensi', 'agendaExisting'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'absensi_id' => 'required|exists:absensis,id',
            'catatan' => 'nullable|string',
            'jml_hadir' => 'required|integer|min:0',
            'jml_sakit' => 'required|integer|min:0',
            'jml_izin' => 'required|integer|min:0',
            'jml_alfa' => 'required|integer|min:0',
        ]);

        $agendaExisting = AgendaKbm::where('absensi_id', $validated['absensi_id'])->first();

        $data = [
            'absensi_id' => $validated['absensi_id'],
            'jml_hadir' => $validated['jml_hadir'],
            'jml_sakit' => $validated['jml_sakit'],
            'jml_izin' => $validated['jml_izin'],
            'jml_alfa' => $validated['jml_alfa'],
            'catatan' => $validated['catatan'] ?? ($agendaExisting->catatan ?? null),
        ];

        if ($agendaExisting) {
            $agendaExisting->update($data);
        } else {
            // master_kbm_id & materi akan kosong untuk saat ini,
            // karena UC8 diisi pada step sebelumnya.
            AgendaKbm::create(array_merge($data, [
                'master_kbm_id' => null,
                'materi' => null,
            ]));
        }

        return redirect()
            ->route('rekap-siswa.index')
            ->with('success', 'Rekap Absensi Siswa (UC9) berhasil disimpan.');
    }
}

