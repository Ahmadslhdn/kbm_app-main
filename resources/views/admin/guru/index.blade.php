@extends('layouts.app')

@section('title', 'Data Guru')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-chalkboard-user"></i> Kelola Data Guru</h5>
        <a href="/admin/guru/create" class="btn btn-sm btn-primary">
            <i class="fas fa-plus"></i> Tambah Guru
        </a>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.guru.index') }}" class="mb-3">
            <div class="d-flex justify-content-between align-items-center gap-2">
                <div class="flex-grow-1">
                    <input
                        type="text"
                        name="search"
                        class="form-control form-control-sm"
                        placeholder="Search..."
                        value="{{ request('search') }}"
                    >
                </div>
                <div style="min-width: 160px;">
                    <select name="filter" class="form-select form-select-sm">
                        <option value="all" {{ (request('filter') ?? 'all') === 'all' ? 'selected' : '' }}>Filter</option>
                        <option value="all">Semua</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-search"></i>
                </button>
                <a href="/admin/guru/create" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> TAMBAH DATA
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Mata Pelajaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gurus as $guru)
                    <tr>
                        <td>{{ $gurus->firstItem() + $loop->index }}</td>
                        <td><code>{{ $guru->nip }}</code></td>
                        <td>{{ $guru->nama }}</td>
                        <td>{{ $guru->email }}</td>
                        <td>{{ $guru->mata_pelajaran }}</td>
                        <td>
                            <a href="/admin/guru/{{ $guru->id }}/edit" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form method="POST" action="/admin/guru/{{ $guru->id }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data guru</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-center mt-3">
                {{ $gurus->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
