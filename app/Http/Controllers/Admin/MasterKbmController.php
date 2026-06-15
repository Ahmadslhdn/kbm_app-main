<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MasterKbm;
use Illuminate\Http\Request;

class MasterKbmController extends Controller
{
    public function index(Request $request)
    {
        $query = MasterKbm::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('mata_pelajaran', 'like', '%' . $search . '%')
                    ->orWhere('capaian_pembelajaran', 'like', '%' . $search . '%');
            });
        }

        // Filter sederhana untuk placeholder UI
        if ($request->filled('filter') && $request->input('filter') !== 'all') {
            // Tidak ada filter spesifik dulu; menjaga struktur opsi UI.
        }

        $masterKbms = $query->latest()->paginate(10)->withQueryString();
        return view('admin.master-kbm.index', compact('masterKbms'));
    }


    public function create()
    {
        return view('admin.master-kbm.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mata_pelajaran' => 'required|string|max:255',
            'capaian_pembelajaran' => 'required|string',
        ]);

        MasterKbm::create($validated);
        return redirect()->route('admin.master-kbm.index')->with('success', 'Data Master KBM berhasil ditambahkan.');
    }

    public function edit(MasterKbm $masterKbm)
    {
        return view('admin.master-kbm.edit', compact('masterKbm'));
    }

    public function update(Request $request, MasterKbm $masterKbm)
    {
        $validated = $request->validate([
            'mata_pelajaran' => 'required|string|max:255',
            'capaian_pembelajaran' => 'required|string',
        ]);

        $masterKbm->update($validated);
        return redirect()->route('admin.master-kbm.index')->with('success', 'Data Master KBM berhasil diperbarui.');
    }

    public function destroy(MasterKbm $masterKbm)
    {
        $masterKbm->delete();
        return redirect()->route('admin.master-kbm.index')->with('success', 'Data Master KBM berhasil dihapus.');
    }
}