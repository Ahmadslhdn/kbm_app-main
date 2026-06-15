@extends('layouts.app')

@section('title', 'Agenda KBM & Rekap Presensi')

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0"><i class="fas fa-clipboard-list"></i> Agenda KBM & Rekap Presensi Siswa</h5>
        <a href="/guru/absensi" class="btn btn-sm btn-outline-secondary">+ Tambah Absensi</a>
    </div>

    <div class="card-body">
        @if($agendas->isEmpty())
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Belum ada agenda KBM yang tersimpan.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Mapel</th>
                            <th>Kelas</th>
                            <th>Materi</th>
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
                                <td>
                                    <div class="small text-muted mb-1">Master KBM</div>
                                    <strong>{{ $agenda->masterKbm->capaian_pembelajaran ?? '-' }}</strong>
                                    <div class="mt-1">{{ $agenda->materi }}</div>
                                </td>
                                <td>{{ $agenda->jml_hadir }}</td>
                                <td>{{ $agenda->jml_sakit }}</td>
                                <td>{{ $agenda->jml_izin }}</td>
                                <td>{{ $agenda->jml_alfa }}</td>
                                <td>
                                    <a class="btn btn-sm btn-primary me-1" href="{{ route('agenda.create', $agenda->absensi_id) }}">
                                        Edit Agenda
                                    </a>
                                    <a class="btn btn-sm btn-success" href="{{ route('rekap-siswa.create', $agenda->absensi_id) }}">
                                        Edit Rekap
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

