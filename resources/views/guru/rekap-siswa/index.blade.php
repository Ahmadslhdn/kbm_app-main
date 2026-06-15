@extends('layouts.app')

@section('title', 'Rekap Absensi Siswa')

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0"><i class="fas fa-users"></i> Input Rekap Absensi Siswa (UC9)</h5>
        <a href="/guru/absensi" class="btn btn-sm btn-outline-secondary">+ Tambah Absensi</a>
    </div>

    <div class="card-body">
        @if($agendas->isEmpty())
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Belum ada data rekap absensi yang tersedia.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Mapel</th>
                            <th>Kelas</th>
                            <th>Hadir</th>
                            <th>Sakit</th>
                            <th>Izin</th>
                            <th>Alfa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($agendas as $agenda)
                            <tr>
                                <td>{{ optional($agenda->absensi->tanggal)->format('d-m-Y') }}</td>
                                <td>{{ $agenda->absensi->jadwalPelajaran->mata_pelajaran ?? '-' }}</td>
                                <td><code>{{ $agenda->absensi->kelas->nama_kelas ?? '-' }}</code></td>
                                <td>{{ $agenda->jml_hadir ?? 0 }}</td>
                                <td>{{ $agenda->jml_sakit ?? 0 }}</td>
                                <td>{{ $agenda->jml_izin ?? 0 }}</td>
                                <td>{{ $agenda->jml_alfa ?? 0 }}</td>
                                <td>
                                    <a class="btn btn-sm btn-primary" href="{{ route('rekap-siswa.create', $agenda->absensi_id) }}">
                                        Input Rekap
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
@endsection

