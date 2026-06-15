@extends('layouts.app')

@section('title', 'History Barcode Kelas')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-history"></i> History Barcode: {{ $kelas->nama_kelas }}
        </h5>
        <a href="{{ route('admin.kelas.index') }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        @if($histories->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Belum ada history barcode untuk kelas ini
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Barcode</th>
                        <th>Status</th>
                        <th>Mulai Digunakan</th>
                        <th>Berakhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($histories as $history)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <code>{{ $history->barcode }}</code>
                        </td>
                        <td>
                            @if($history->status === 'active')
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle"></i> Aktif
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    <i class="fas fa-archive"></i> Archived
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($history->started_at)
                                <small>{{ $history->started_at->format('d M Y H:i') }}</small>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($history->ended_at)
                                <small>{{ $history->ended_at->format('d M Y H:i') }}</small>
                            @else
                                Masih aktif
                            @endif
                        </td>
                        <td>
                            @if($history->status === 'active')
                            <button class="btn btn-sm btn-info" title="Barcode ini sedang aktif">
                                <i class="fas fa-circle"></i> Aktif
                            </button>
                            @else
                            <span class="text-muted">Tidak aktif lagi</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="alert alert-info mt-4">
            <h6><i class="fas fa-lightbulb"></i> Informasi Penting:</h6>
            <ul class="mb-0">
                <li><strong>Barcode Aktif</strong> - Guru dapat scan barcode ini untuk absensi</li>
                <li><strong>Barcode Archived</strong> - Barcode lama tetap tercatat di sistem (untuk audit trail)</li>
                <li>Semua barcode yang pernah digunakan dapat di-scan, asalkan masih ada di history</li>
                <li>Admin dapat melacak kapan barcode diubah dan kapan mulai/berakhir digunakan</li>
            </ul>
        </div>
        @endif
    </div>
</div>

<!-- Info Current Barcode -->
<div class="card mt-3">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Barcode Saat Ini</h5>
    </div>
    <div class="card-body text-center">
        <h3 class="mb-3">{{ $kelas->nama_kelas }}</h3>
        <code style="font-size: 18px; font-weight: bold;">{{ $kelas->barcode }}</code>
        <p class="text-muted mt-3">
            <i class="fas fa-check-circle text-success"></i> Barcode ini aktif dan dapat di-scan
        </p>
        <a href="{{ route('admin.kelas.barcode', ['kelas' => $kelas->id]) }}" class="btn btn-sm btn-primary" target="_blank">
            <i class="fas fa-barcode"></i> Lihat & Cetak Barcode
        </a>
    </div>
</div>
@endsection
