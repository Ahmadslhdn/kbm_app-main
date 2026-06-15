<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Guru;
use App\Models\Kelas;
use Illuminate\Http\Request;

class JadwalPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $query = JadwalPelajaran::with(['guru', 'kelas']);

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('mata_pelajaran', 'like', '%' . $search . '%')
                    ->orWhere('hari', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('hari')) {
            $hari = $request->string('hari')->trim();
            $query->where('hari', $hari);
        }

        $jadwal = $query->latest()->paginate(10)->withQueryString();


        return view('admin.jadwal.index', compact('jadwal'));
    }


    public function create()
    {
        $gurus = Guru::all();
        $kelasList = Kelas::all();
        return view('admin.jadwal.create', compact('gurus', 'kelasList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'guru_id' => 'required|exists:gurus,id',
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran' => 'required',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai'
        ]);

        JadwalPelajaran::create($validated);
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal Pelajaran berhasil ditambahkan');
    }

    public function edit(JadwalPelajaran $jadwal)
    {
        $gurus = Guru::all();
        $kelasList = Kelas::all();
        return view('admin.jadwal.edit', compact('jadwal', 'gurus', 'kelasList'));
    }

    public function update(Request $request, JadwalPelajaran $jadwal)
    {
        $validated = $request->validate([
            'guru_id' => 'required|exists:gurus,id',
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran' => 'required',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai'
        ]);

        $jadwal->update($validated);
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal Pelajaran berhasil diubah');
    }

    public function destroy(JadwalPelajaran $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal Pelajaran berhasil dihapus');
    }
}
