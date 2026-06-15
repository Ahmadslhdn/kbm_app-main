@extends('layouts.app')

@section('title', 'Jadwal Mengajar')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-calendar-check"></i> Jadwal Mengajar Saya</h5>
    </div>
    <div class="card-body">
        @if($jadwal->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Belum ada jadwal mengajar yang ditentukan
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Hari</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>Durasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jadwal as $j)
                    <tr>
                        <td><strong>{{ $j->hari }}</strong></td>
                        <td>{{ $j->mata_pelajaran }}</td>
                        <td><code>{{ $j->kelas->nama_kelas ?? '-' }}</code></td>
                        <td>{{ $j->jam_mulai->format('H:i') }}</td>
                        <td>{{ $j->jam_selesai->format('H:i') }}</td>
                        <td>
                            @php
                                $start = $j->jam_mulai;
                                $end = $j->jam_selesai;
                                $diff = $start->diffInMinutes($end);
                                $hours = floor($diff / 60);
                                $minutes = $diff % 60;
                            @endphp
                            {{ $hours }}h {{ $minutes }}m
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Ringkasan mingguan -->
        <div class="mt-4">
            <h6>Total Jadwal per Hari:</h6>
            <div class="row">
                @php
                    $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                @endphp
                @foreach($hariList as $hari)
                @php
                    $count = $jadwal->where('hari', $hari)->count();
                @endphp
                <div class="col-md-2 text-center">
                    <strong>{{ $hari }}</strong><br>
                    <span class="badge bg-primary">{{ $count }} jadwal</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
