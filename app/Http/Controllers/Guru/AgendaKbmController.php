<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\AgendaKbm;
use App\Models\MasterKbm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgendaKbmController extends Controller
{
    public function index()
    {
        $guru = Auth::user()->guru;
        $agendas = AgendaKbm::whereHas('absensi', function($q) use ($guru) {
            $q->where('guru_id', $guru->id);
        })->with(['absensi.jadwalPelajaran', 'absensi.kelas', 'masterKbm'])->latest()->get();

        return view('guru.agenda.index', compact('agendas'));
    }

    public function create($absensi_id)
    {
        $guru = Auth::user()->guru;
        $absensi = Absensi::where('id', $absensi_id)->where('guru_id', $guru->id)->firstOrFail();
        $masterKbms = MasterKbm::all();

        return view('guru.agenda.create', compact('absensi', 'masterKbms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'absensi_id' => 'required|exists:absensis,id',
            'master_kbm_id' => 'required|exists:master_kbms,id',
            'materi' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        AgendaKbm::updateOrCreate(
            ['absensi_id' => $validated['absensi_id']],
            $validated
        );

        return redirect()->route('rekap-siswa.create', $validated['absensi_id'])
            ->with('success', 'UC8 (Agenda KBM) berhasil disimpan. Lanjutkan UC9 (Rekap Absensi Siswa).');
    }
}
