@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3">Data Mapel</h1>
            <p class="text-muted">Kelola daftar mata pelajaran yang digunakan di sistem.</p>
        </div>
        <a href="{{ route('admin.mapel.create') }}" class="btn btn-primary">Tambah Mapel</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode Mapel</th>
                            <th>Nama Mapel</th>
                            <th>Deskripsi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mapels as $mapel)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $mapel->kode_mapel ?? '-' }}</td>
                                <td>{{ $mapel->nama_mapel }}</td>
                                <td>{{ $mapel->deskripsi ?? '-' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.mapel.edit', $mapel) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="{{ route('admin.mapel.destroy', $mapel) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Hapus mapel ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">Belum ada data mapel.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
