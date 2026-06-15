@extends('layouts.app')
@section('title', 'Data Master KBM')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-book"></i> Data Master KBM</h5>
        <a href="{{ route('admin.master-kbm.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Data
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Mata Pelajaran</th>
                        <th>Capaian Pembelajaran (Prota/Prosem)</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($masterKbms as $kbm)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $kbm->mata_pelajaran }}</td>
                        <td>{{ Str::limit($kbm->capaian_pembelajaran, 100) }}</td>
                        <td>
                            <a href="{{ route('admin.master-kbm.edit', $kbm->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('admin.master-kbm.destroy', $kbm->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data Master KBM</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection