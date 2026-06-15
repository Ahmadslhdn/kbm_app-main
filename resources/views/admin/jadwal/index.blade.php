@extends('layouts.app')

@section('title', 'Jadwal Pelajaran')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Kelola Jadwal Pelajaran</h5>
        <a href="/admin/jadwal/create" class="btn btn-sm btn-primary">
            <i class="fas fa-plus"></i> Tambah Jadwal
        </a>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.jadwal.index') }}" class="mb-3">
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
                <div style="min-width: 190px;">
                    <label class="form-label mb-1" style="font-size: 12px; color:#6c757d;">Filter by Hari</label>
                    <select name="hari" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        <option value="Senin" {{ request('hari') === 'Senin' ? 'selected' : '' }}>Senin</option>
                        <option value="Selasa" {{ request('hari') === 'Selasa' ? 'selected' : '' }}>Selasa</option>
                        <option value="Rabu" {{ request('hari') === 'Rabu' ? 'selected' : '' }}>Rabu</option>
                        <option value="Kamis" {{ request('hari') === 'Kamis' ? 'selected' : '' }}>Kamis</option>
                        <option value="Jumat" {{ request('hari') === 'Jumat' ? 'selected' : '' }}>Jumat</option>
                        <option value="Sabtu" {{ request('hari') === 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-search"></i>
                </button>

                <a href="/admin/jadwal/create" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> TAMBAH DATA
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwal as $j)
                    <tr>
                        <td>{{ $jadwal->firstItem() + $loop->index }}</td>
                        <td>{{ $j->guru->nama }}</td>
                        <td>{{ $j->mata_pelajaran }}</td>
                        <td>
                            <span class="badge bg-info">{{ $j->kelas->nama_kelas }}</span>
                            <br>
                            <small class="text-muted"><code>{{ $j->kelas->barcode }}</code></small>
                        </td>
                        <td>{{ $j->hari }}</td>
                        <td>{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                        <td>
                            <a href="/admin/jadwal/{{ $j->id }}/edit" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="/admin/jadwal/{{ $j->id }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada jadwal pelajaran</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3">
            {{ $jadwal->links() }}
        </div>
    </div>
</div>
@endsection
