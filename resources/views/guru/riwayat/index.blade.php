@extends('layouts.app')

@section('title', 'Riwayat Absensi')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-history"></i> Riwayat Absensi Saya</h5>
    </div>
    <div class="card-body">
        @if($riwayat->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Belum ada riwayat absensi
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Status</th>
                        <th>Jarak (m)</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayat as $absensi)
                    <tr>
                        <td>{{ $absensi->tanggal->format('d-m-Y') }}</td>
                        <td>{{ $absensi->jadwalPelajaran->mata_pelajaran }}</td>
                        <td><code>{{ $absensi->jadwalPelajaran->kelas->nama_kelas ?? '-' }}</code></td>
                        <td>{{ $absensi->jam_masuk->format('H:i:s') }}</td>
                        <td>{{ $absensi->jam_keluar ? $absensi->jam_keluar->format('H:i:s') : '-' }}</td>
                        <td>
                            @if($absensi->status === 'hadir')
                                <span class="badge bg-success">Hadir</span>
                            @elseif($absensi->status === 'terlambat')
                                <span class="badge bg-warning">Terlambat</span>
                            @elseif($absensi->status === 'tidak_hadir')
                                <span class="badge bg-danger">Tidak Hadir</span>
                            @elseif($absensi->status === 'izin')
                                <span class="badge bg-info">Izin</span>
                            @else
                                <span class="badge bg-secondary">Sakit</span>
                            @endif
                        </td>
                        <td>{{ $absensi->jarak_dari_sekolah }}</td>
                        <td><small>{{ $absensi->keterangan ?? '-' }}</small></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $riwayat->links() }}
        </div>

        <!-- Statistik -->
        <div class="row mt-4">
            @php
                $totalAbsensi = $riwayat->total();
                $totalHadir = \App\Models\Absensi::where('guru_id', Auth::user()->guru->id)->where('status', 'hadir')->count();
                $totalTerlambat = \App\Models\Absensi::where('guru_id', Auth::user()->guru->id)->where('status', 'terlambat')->count();
                $totalTidakHadir = \App\Models\Absensi::where('guru_id', Auth::user()->guru->id)->where('status', 'tidak_hadir')->count();
            @endphp
            <div class="col-md-3">
                <div class="card stat-card guru">
                    <h3>{{ $totalAbsensi }}</h3>
                    <p>Total Absensi</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card hadir">
                    <h3>{{ $totalHadir }}</h3>
                    <p>Hadir</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card terlambat">
                    <h3>{{ $totalTerlambat }}</h3>
                    <p>Terlambat</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card tidak-hadir">
                    <h3>{{ $totalTidakHadir }}</h3>
                    <p>Tidak Hadir</p>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
