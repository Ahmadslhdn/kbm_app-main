@extends('layouts.app')

@section('title', 'Jadwal dan Riwayat')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Jadwal dan Riwayat</h5>
        </div>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ url()->current() }}" class="mb-3">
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
            </div>
        </form>

        <div class="table-responsive">
            @if($rows->isEmpty())
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Tidak ada data.
                </div>
            @else
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">No</th>
                            <th>Hari</th>
                            <th>Waktu</th>
                            <th>Mata Pelajaran</th>
                            <th>Kelas</th>
                            <th>Ruang</th>
                            <th>Status KBM</th>
                            <th style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $i => $row)
                            <tr>
                                <td>{{ $rows->firstItem() + $i }}</td>
                                <td>{{ $row->hari ?? '-' }}</td>
                                <td>{{ $row->jam_mulai ? $row->jam_mulai->format('H:i') : '-' }} - {{ $row->jam_selesai ? $row->jam_selesai->format('H:i') : '-' }}</td>
                                <td>{{ $row->mata_pelajaran ?? '-' }}</td>
                                <td><code>{{ $row->nama_kelas ?? '-' }}</code></td>
                                <td>{{ $row->ruang ?? '-' }}</td>
                                <td>
                                    @if(($row->status_kbm ?? null) === 'Selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @elseif(($row->status_kbm ?? null) === 'Sedang Berlangsung')
                                        <span class="badge bg-info text-dark">Sedang Berlangsung</span>
                                    @elseif(($row->status_kbm ?? null) === 'Terjadwal')
                                        <span class="badge bg-secondary">Terjadwal</span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ url('/guru/agenda') }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                        <form method="POST" action="#" style="display:inline;">
                                            @csrf
                                            <button class="btn btn-sm btn-danger" type="button" disabled><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-center mt-3">
                    {{ $rows->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

