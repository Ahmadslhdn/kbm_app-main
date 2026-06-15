@extends('layouts.app')

@section('title', 'Absensi Hari Ini')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-check-square"></i> Daftar Absensi Hari Ini</h5>
    </div>
    <div class="card-body">
        @if(empty($sudahAbsen))
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> 
            <strong>Anda belum melakukan absensi hari ini.</strong><br>
            <a href="/guru/absensi/create" class="btn btn-sm btn-success mt-2">
                <i class="fas fa-qrcode"></i> Lakukan Absensi Sekarang
            </a>
        </div>
        @else
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> Anda sudah melakukan absensi hari ini
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Jadwal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Status</th>
                        <th>Jarak</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwalHariIni as $jadwal)
                    @php
                        $absensi = $jadwal->absensi()
                            ->where('tanggal', today())
                            ->where('guru_id', Auth::user()->guru->id)
                            ->first();
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $jadwal->mata_pelajaran }}</strong><br>
                            <small>{{ $jadwal->kelas->nama_kelas ?? '-' }} ({{ $jadwal->jam_mulai->format('H:i') }}-{{ $jadwal->jam_selesai->format('H:i') }})</small>
                        </td>
                        <td>{{ $absensi?->jam_masuk?->format('H:i:s') ?? '-' }}</td>
                        <td>{{ $absensi?->jam_keluar?->format('H:i:s') ?? '-' }}</td>
                        <td>
                            @if($absensi)
                                @if($absensi->status === 'hadir')
                                    <span class="badge bg-success">Hadir</span>
                                @elseif($absensi->status === 'terlambat')
                                    <span class="badge bg-warning">Terlambat</span>
                                @else
                                    <span class="badge bg-danger">{{ ucfirst($absensi->status) }}</span>
                                @endif
                            @else
                                <span class="badge bg-secondary">Belum Absen</span>
                            @endif
                        </td>
                        <td>{{ $absensi?->jarak_dari_sekolah ?? '-' }} m</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Tidak ada jadwal hari ini</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
