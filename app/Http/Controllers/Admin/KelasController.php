<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\BarcodeHistory;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $query = Kelas::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('nama_kelas', 'like', '%' . $search . '%')
                    ->orWhere('barcode', 'like', '%' . $search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('filter') && $request->input('filter') !== 'all') {
            // Filter placeholder.
        }

        $kelasList = $query->latest()->paginate(10)->withQueryString();
        return view('admin.kelas.index', compact('kelasList'));
    }


    public function create()
    {
        return view('admin.kelas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:50',
            'barcode' => 'required|string|unique:kelas,barcode',
            'deskripsi' => 'nullable|string|max:255',
            'barcode_type' => 'required|string|in:QR,DATAMATRIX,PDF417,PHARMACODE',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius' => 'nullable|integer|min:1|max:5'
        ]);

        $validated['radius'] = $validated['radius'] ?? 5;
        $kelas = Kelas::create($validated);

        // Tambah ke barcode history
        BarcodeHistory::create([
            'kelas_id' => $kelas->id,
            'barcode' => $validated['barcode'],
            'status' => 'active',
            'started_at' => now()
        ]);

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan');
    }

    public function edit(Kelas $kelas)
    {
        return view('admin.kelas.edit', compact('kelas'));
    }

    public function update(Request $request, Kelas $kelas)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:50',
            'barcode' => 'required|string|unique:kelas,barcode,' . $kelas->id,
            'deskripsi' => 'nullable|string|max:255',
            'barcode_type' => 'required|string|in:QR,DATAMATRIX,PDF417,PHARMACODE',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius' => 'nullable|integer|min:1|max:5'
        ]);

        $validated['radius'] = $validated['radius'] ?? 5;

        // Check apakah barcode berubah
        if ($kelas->barcode !== $validated['barcode']) {
            // Archive barcode lama
            BarcodeHistory::where('kelas_id', $kelas->id)
                ->where('status', 'active')
                ->update([
                    'status' => 'archived',
                    'ended_at' => now()
                ]);

            // Tambah barcode baru ke history
            BarcodeHistory::create([
                'kelas_id' => $kelas->id,
                'barcode' => $validated['barcode'],
                'status' => 'active',
                'started_at' => now()
            ]);
        }

        $kelas->update($validated);

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil diperbarui');
    }

    public function destroy(Kelas $kelas)
    {
        // Cek jika kelas memiliki jadwal
        if ($kelas->jadwalPelajaran()->count() > 0) {
            return back()->withErrors(['error' => 'Tidak dapat menghapus kelas yang memiliki jadwal pelajaran']);
        }

        $kelas->delete();
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil dihapus');
    }

    public function showBarcode(Kelas $kelas)
    {
        return view('admin.kelas.show-barcode', compact('kelas'));
    }

    public function printAll()
    {
        $kelasList = Kelas::all();
        return view('admin.kelas.print-all-barcode', compact('kelasList'));
    }

    public function showHistory(Kelas $kelas)
    {
        $histories = $kelas->barcodeHistories()->orderByDesc('created_at')->get();
        return view('admin.kelas.history-barcode', compact('kelas', 'histories'));
    }
}
