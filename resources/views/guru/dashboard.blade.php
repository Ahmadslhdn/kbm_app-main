@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-user-circle"></i> Profil Anda</h5>
                <table class="table table-sm table-borderless">
                    <tr>
                        <td><strong>Nama</strong></td>
                        <td>: {{ $guru->nama }}</td>
                    </tr>
                    <tr>
                        <td><strong>NIP</strong></td>
                        <td>: {{ $guru->nip }}</td>
                    </tr>
                    <tr>
                        <td><strong>Email</strong></td>
                        <td>: {{ $guru->email }}</td>
                    </tr>
                    <tr>
                        <td><strong>Mata Pelajaran</strong></td>
                        <td>: {{ $guru->mata_pelajaran }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card hadir">
            <h3>{{ $sudahAbsenHariIni }}</h3>
            <p><i class="fas fa-check-square"></i> Sudah Absen Hari Ini</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-calendar-day"></i> Jadwal Mengajar Hari Ini</h5>
    </div>
    <div class="card-body">
        @if($jadwalHariIni->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Anda tidak memiliki jadwal mengajar hari ini
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                        <th>Jam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jadwalHariIni as $jadwal)
                    <tr>
                        <td>{{ $jadwal->mata_pelajaran }}</td>
                        <td><code>{{ $jadwal->kelas->nama_kelas ?? '-' }}</code></td>
                        <td>{{ $jadwal->jam_mulai->format('H:i') }} - {{ $jadwal->jam_selesai->format('H:i') }}</td>
                        <td>
                            <a href="/guru/absensi/create" class="btn btn-sm btn-success">
                                <i class="fas fa-qrcode"></i> Absensi
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-history"></i> Riwayat Absensi Terakhir (5 Hari)</h5>
    </div>
    <div class="card-body">
        @if($riwayatAbsensi->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Belum ada riwayat absensi
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-sm">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Mata Pelajaran</th>
                        <th>Jam Masuk</th>
                        <th>Status</th>
                        <th>Jarak (m)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayatAbsensi as $absensi)
                    <tr>
                        <td>{{ $absensi->tanggal->format('d-m-Y') }}</td>
                        <td>{{ $absensi->jadwalPelajaran->mata_pelajaran }}</td>
                        <td>{{ $absensi->jam_masuk->format('H:i') }}</td>
                        <td>
                            @if($absensi->status === 'hadir')
                                <span class="badge bg-success">Hadir</span>
                            @elseif($absensi->status === 'terlambat')
                                <span class="badge bg-warning">Terlambat</span>
                            @else
                                <span class="badge bg-danger">{{ ucfirst($absensi->status) }}</span>
                            @endif
                        </td>
                        <td>{{ $absensi->jarak_dari_sekolah }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection
