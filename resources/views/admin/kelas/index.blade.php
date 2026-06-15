@extends('layouts.app')

@section('title', 'Kelola Kelas')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-chalkboard"></i> Kelola Kelas</h5>
        <div class="btn-group" role="group">
            <a href="{{ route('admin.kelas.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus"></i> Tambah Kelas
            </a>
            <a href="{{ route('admin.kelas.print-all') }}" class="btn btn-sm btn-info" target="_blank">
                <i class="fas fa-print"></i> Cetak Semua Barcode
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.kelas.index') }}" class="mb-3">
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
                <a href="{{ route('admin.kelas.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> TAMBAH DATA
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Kelas</th>
                        <th>Barcode/QR Code</th>
                        <th>Deskripsi</th>
                        <th>Koordinat GPS</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kelasList as $kelas)
                    <tr>
                        <td>{{ $kelasList->firstItem() + $loop->index }}</td>
                        <td><strong>{{ $kelas->nama_kelas }}</strong></td>
                        <td><code class="bg-light p-2">{{ $kelas->barcode }}</code></td>
                        <td>{{ $kelas->deskripsi ?? '-' }}</td>
                        <td>
                            @if($kelas->hasKoordinat())
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle"></i> Tersedia
                                </span>
                                <small class="d-block text-muted mt-1">
                                    {{ number_format($kelas->latitude, 6) }}, {{ number_format($kelas->longitude, 6) }}
                                </small>
                                <small class="d-block text-muted">Radius: {{ $kelas->radius ?? 5 }}m</small>
                            @else
                                <span class="badge bg-warning">
                                    <i class="fas fa-exclamation-circle"></i> Belum
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.kelas.barcode', ['kelas' => $kelas->id]) }}" class="btn btn-sm btn-info" target="_blank">
                                <i class="fas fa-barcode"></i> Lihat Barcode
                            </a>
                            <a href="{{ route('admin.kelas.edit', ['kelas' => $kelas->id]) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form method="POST" action="{{ route('admin.kelas.destroy', ['kelas' => $kelas->id]) }}" style="display: inline;">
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
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data kelas</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3">
            {{ $kelasList->links() }}
        </div>
    </div>
</div>
@endsection
