<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $query = Guru::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('nip', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('mata_pelajaran', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('filter') && $request->input('filter') !== 'all') {
            // Filter placeholder.
        }

        $gurus = $query->latest()->paginate(10)->withQueryString();
        return view('admin.guru.index', compact('gurus'));
    }


    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|unique:gurus',
            'nama' => 'required',
            'email' => 'required|email|unique:gurus|unique:users',
            'mata_pelajaran' => 'required',
            'username' => 'required|unique:users',
            'password' => 'required|min:6'
        ]);

        // Create User account first
        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'name' => $validated['nama'],
            'password' => Hash::make($validated['password']),
            'role' => 'guru'
        ]);

        // Create Guru record with user_id
        $validated['user_id'] = $user->id;
        Guru::create($validated);
        return redirect()->route('admin.guru.index')->with('success', 'Data Guru dan akun berhasil ditambahkan.');
    }

    public function edit(Guru $guru)
    {
        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, Guru $guru)
    {
        $validated = $request->validate([
            'nip' => 'required|unique:gurus,nip,' . $guru->id,
            'nama' => 'required',
            'email' => 'required|email|unique:gurus,email,' . $guru->id . '|unique:users,email,' . $guru->user_id,
            'mata_pelajaran' => 'required',
            'username' => 'required|unique:users,username,' . $guru->user_id,
            'password' => 'nullable|min:6'
        ]);

        // Update Guru record
        $guru->update($validated);

        // Update User account
        $userData = [
            'username' => $validated['username'],
            'email' => $validated['email'],
            'name' => $validated['nama']
        ];

        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }

        $guru->user->update($userData);

        return redirect()->route('admin.guru.index')->with('success', 'Data Guru dan akun berhasil diubah');
    }

    public function destroy(Guru $guru)
    {
        // Hapus akun user, otomatis akan Cascade Delete data Guru, Jadwal, dan Absensi
        if ($guru->user) {
            $guru->user->delete();
        } else {
            $guru->delete();
        }

        return redirect()->route('admin.guru.index')->with('success', 'Data Guru dan akun berhasil dihapus');
    }
}
