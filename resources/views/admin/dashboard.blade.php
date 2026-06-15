@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card guru">
            <h3>{{ $totalGuru }}</h3>
            <p><i class="fas fa-users"></i> Total Guru</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card hadir">
            <h3>{{ $hadirHariIni }}</h3>
            <p><i class="fas fa-check"></i> Hadir Hari Ini</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card terlambat">
            <h3>{{ $terlambatHariIni }}</h3>
            <p><i class="fas fa-clock"></i> Terlambat Hari Ini</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card tidak-hadir">
            <h3>{{ $absenHariIni }}</h3>
            <p><i class="fas fa-times"></i> Tidak Hadir Hari Ini</p>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-2"><i class="fas fa-calendar-day"></i> Tanggal Hari Ini</h6>
                <p class="mb-0">{{ now()->format('d F Y') }}</p>
                <small class="text-muted">{{ now()->locale('id')->isoFormat('dddd') }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-2"><i class="fas fa-map-marker-alt"></i> Koordinat Absensi Terakhir</h6>
                @if($latestAbsensi)
                    <p class="mb-1"><strong>Lat:</strong> {{ $latestAbsensi->latitude }}</p>
                    <p class="mb-1"><strong>Lon:</strong> {{ $latestAbsensi->longitude }}</p>
                    <p class="mb-0"><strong>Status:</strong> {{ ucfirst($latestAbsensi->status) }}</p>
                @else
                    <p class="mb-0 text-muted">Belum ada data koordinat absensi.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Grafik Kehadiran Bulan Ini</h5>
    </div>
    <div class="card-body">
        <canvas id="grafikKehadiran" height="80"></canvas>
    </div>
</div>

<!-- Cetak Laporan Card -->
<div class="card mt-3">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-file-pdf"></i> Cetak Laporan Rekap Kehadiran</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.laporan.pdf') }}" target="_blank" id="form-cetak-laporan" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Mode</label>
                <select name="mode" id="lap-mode" class="form-select">
                    <option value="hari">Per Hari</option>
                    <option value="minggu">Per Minggu</option>
                    <option value="bulan">Per Bulan</option>
                    <option value="range">Rentang Tanggal</option>
                </select>
            </div>

            <div class="col-md-2 input-hari d-none">
                <label class="form-label">Pilih Hari</label>
                <input type="date" name="hari" class="form-control">
            </div>

            <div class="col-md-2 input-minggu d-none">
                <label class="form-label">Pilih Tanggal Awal Minggu</label>
                <input type="date" name="minggu" class="form-control">
            </div>

            <div class="col-md-2 input-bulan d-none">
                <label class="form-label">Pilih Bulan</label>
                <input type="month" name="bulan" class="form-control">
            </div>

            <div class="col-md-2 input-range d-none">
                <label class="form-label">Dari</label>
                <input type="date" name="dari_tanggal" class="form-control">
            </div>

            <div class="col-md-2 input-range d-none">
                <label class="form-label">Sampai</label>
                <input type="date" name="sampai_tanggal" class="form-control">
            </div>

            <div class="col-md-3">
                <label class="form-label">Pilih Guru</label>
                <select name="guru_id" class="form-select">
                    <option value="">Semua Guru</option>
                    @foreach($gurus as $g)
                        <option value="{{ $g->id }}">{{ $g->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Layout</label>
                <select name="layout" class="form-select">
                    <option value="standard">Standar</option>
                    <option value="compact">Ringkas</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">Cetak PDF</button>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-list"></i> Ringkasan Absensi Terbaru</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>Jam Masuk</th>
                        <th>Status</th>
                        <th>Jarak (m)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absensiBulanIni->take(10) as $absensi)
                    <tr>
                        <td>{{ $absensi->tanggal->format('d-m-Y') }}</td>
                        <td>{{ $absensi->guru->nama }}</td>
                        <td>{{ $absensi->jadwalPelajaran->mata_pelajaran }}</td>
                        <td>{{ $absensi->jam_masuk->format('H:i') }}</td>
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
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data absensi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('grafikKehadiran').getContext('2d');
    
    const chartData = {
        hadir: Array(30).fill(0),
        terlambat: Array(30).fill(0),
        tidak_hadir: Array(30).fill(0)
    };
    
    // Fill data dari backend
    const absensiBulanIni = @json($absensiBulanIni);
    absensiBulanIni.forEach(item => {
        const day = parseInt(item.tanggal.split('-')[2]) - 1;
        if (item.status === 'hadir') chartData.hadir[day]++;
        else if (item.status === 'terlambat') chartData.terlambat[day]++;
        else if (item.status === 'tidak_hadir') chartData.tidak_hadir[day]++;
    });
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: Array.from({length: 30}, (_, i) => (i+1)),
            datasets: [
                {
                    label: 'Hadir',
                    data: chartData.hadir,
                    backgroundColor: '#27ae60'
                },
                {
                    label: 'Terlambat',
                    data: chartData.terlambat,
                    backgroundColor: '#f39c12'
                },
                {
                    label: 'Tidak Hadir',
                    data: chartData.tidak_hadir,
                    backgroundColor: '#e74c3c'
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mode = document.getElementById('lap-mode');
    const inputs = {
        hari: document.querySelectorAll('.input-hari'),
        minggu: document.querySelectorAll('.input-minggu'),
        bulan: document.querySelectorAll('.input-bulan'),
        range: document.querySelectorAll('.input-range'),
    };

    function hideAll() {
        Object.values(inputs).flat().forEach(el => el.classList.add('d-none'));
    }

    function showFor(value) {
        hideAll();
        const list = inputs[value] || [];
        list.forEach(el => el.classList.remove('d-none'));
    }

    mode.addEventListener('change', function() {
        showFor(this.value);
    });

    // initial
    showFor(mode.value);
});
</script>
@endsection
