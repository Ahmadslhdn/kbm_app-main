@extends('layouts.app')

@section('title', 'Kelola Data Master KBM')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-book-open"></i> Kelola Data Master KBM</h5>
            <a href="{{ route('admin.master-kbm.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Data
            </a>
        </div>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('admin.master-kbm.index') }}" class="mb-3">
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
                    <label class="form-label mb-1" style="font-size: 12px; color:#6c757d;">Filter</label>
                    <select name="filter" class="form-select form-select-sm">
                        <option value="all" {{ (request('filter') ?? 'all') === 'all' ? 'selected' : '' }}>Semua</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-search"></i>
                </button>
                <a href="{{ route('admin.master-kbm.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> + TAMBAH DATA
                </a>
            </div>
        </form>


        <div class="table-responsive">
            @if($masterKbms->isEmpty())
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Belum ada data master KBM.
                </div>
            @else
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">No</th>
                            <th>Mata Pelajaran</th>
                            <th>Capaian Pembelajaran</th>
                            <th style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($masterKbms as $masterKbm)
                            <tr>
                                <td>{{ $masterKbms->firstItem() + $loop->index }}</td>
                                <td>{{ $masterKbm->mata_pelajaran }}</td>
                                <td>
                                    <span class="text-muted">{{ \Illuminate\Support\Str::limit($masterKbm->capaian_pembelajaran, 120) }}</span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.master-kbm.edit', $masterKbm) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.master-kbm.destroy', $masterKbm) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @endif

            <div class="d-flex justify-content-center mt-3">
                {{ $masterKbms->links() }}
            </div>

        </div>
    </div>

</div>
@endsection

@section('scripts')
{{-- no scripts --}}
@endsection

