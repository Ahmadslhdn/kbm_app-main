@extends('layouts.app')

@section('title', 'Monitoring Kehadiran')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
<h5 class="mb-0"><i class="fas fa-eye"></i> Monitoring KBM - Kehadiran Hari Ini</h5>
            <div>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-primary btn-sm" id="refreshBtn">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                    <button type="button" class="btn btn-outline-success btn-sm" id="autoRefreshToggle">
                        <i class="fas fa-clock"></i> Auto Refresh: <span id="autoRefreshStatus">OFF</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <p class="text-muted">
                <strong>Tanggal:</strong> <span id="tanggalHariIni">{{ now()->format('d F Y') }}</span> (<span id="hariIni">{{ now()->locale('id')->isoFormat('dddd') }}</span>)
                <span class="ms-3 text-info"><i class="fas fa-clock"></i> Last updated: <span id="lastUpdate">-</span></span>
            </p>
        </div>

        <div id="tabelAbsensi">
            @if($absensis->isEmpty())
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Belum ada data absensi hari ini
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Guru</th>
                            <th>NIP</th>
                            <th>Email</th>
                            <th>Mata Pelajaran</th>
                            <th>Kelas</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Status</th>
                            <th>Jarak (m)</th>
                            <th>Lokasi GPS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($absensis as $absensi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $absensi->guru->nama }}</strong></td>
                            <td><code>{{ $absensi->guru->nip }}</code></td>
                            <td>{{ $absensi->guru->email ?? '-' }}</td>
                            <td>{{ $absensi->jadwalPelajaran->mata_pelajaran }}</td>
                            <td><code>{{ $absensi->jadwalPelajaran->kelas->nama_kelas ?? '-' }}</code></td>
                            <td>{{ $absensi->jam_masuk ? $absensi->jam_masuk->format('H:i:s') : '-' }}</td>
                            <td>{{ $absensi->jam_keluar ? $absensi->jam_keluar->format('H:i:s') : '-' }}</td>
                            <td>
                                @if($absensi->status === 'hadir')
                                    <span class="badge bg-success"><i class="fas fa-check"></i> Hadir</span>
                                @elseif($absensi->status === 'terlambat')
                                    <span class="badge bg-warning"><i class="fas fa-clock"></i> Terlambat</span>
                                @elseif($absensi->status === 'tidak_hadir')
                                    <span class="badge bg-danger"><i class="fas fa-times"></i> Tidak Hadir</span>
                                @elseif($absensi->status === 'izin')
                                    <span class="badge bg-info"><i class="fas fa-file-alt"></i> Izin</span>
                                @else
                                    <span class="badge bg-secondary"><i class="fas fa-hospital-user"></i> Sakit</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge @if($absensi->jarak_dari_sekolah <= 100) bg-success @else bg-warning @endif">
                                    {{ $absensi->jarak_dari_sekolah ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <div class="small text-muted mb-1">{{ $absensi->latitude ?? '-' }}, {{ $absensi->longitude ?? '-' }}</div>
                                @if($absensi->latitude && $absensi->longitude)
                                <button class="btn btn-sm btn-info" onclick="showMap({{ $absensi->latitude }}, {{ $absensi->longitude }})">
                                    <i class="fas fa-map-pin"></i> Lihat
                                </button>
                                @else
                                <span class="text-muted">Koordinat tidak tersedia</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        <!-- Map Modal -->
        <div class="modal fade" id="mapModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Lokasi GPS Guru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div id="map" style="width: 100%; height: 400px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" />

<script>
let map = null;
let autoRefreshInterval = null;
let isAutoRefresh = false;

function showMap(latitude, longitude) {
    const modal = new bootstrap.Modal(document.getElementById('mapModal'));
    modal.show();
    
    setTimeout(() => {
        if (map) {
            map.remove();
        }
        
        map = L.map('map').setView([latitude, longitude], 16);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);

        L.marker([latitude, longitude], {
            title: 'Lokasi Guru saat Absensi'
        }).addTo(map).bindPopup('<b>Lokasi Guru</b><br>Latitude: ' + latitude + '<br>Longitude: ' + longitude);
    }, 500);
}

// Get status badge HTML
function getStatusBadge(status) {
    switch(status) {
        case 'hadir':
            return '<span class="badge bg-success"><i class="fas fa-check"></i> Hadir</span>';
        case 'terlambat':
            return '<span class="badge bg-warning"><i class="fas fa-clock"></i> Terlambat</span>';
        case 'tidak_hadir':
            return '<span class="badge bg-danger"><i class="fas fa-times"></i> Tidak Hadir</span>';
        case 'izin':
            return '<span class="badge bg-info"><i class="fas fa-file-alt"></i> Izin</span>';
        case 'sakit':
            return '<span class="badge bg-secondary"><i class="fas fa-hospital-user"></i> Sakit</span>';
        default:
            return '<span class="badge bg-secondary">-</span>';
    }
}

// Get distance badge HTML
function getDistanceBadge(jarak) {
    if (!jarak) return '<span class="badge bg-secondary">-</span>';
    const badgeClass = jarak <= 100 ? 'bg-success' : 'bg-warning';
    return `<span class="badge ${badgeClass}">${jarak}</span>`;
}

// Refresh data
function refreshData() {
    fetch('/admin/monitoring/data')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const absensis = data.data;
                const tbody = document.querySelector('#tabelAbsensi tbody');
                
                if (absensis.length === 0) {
                    document.getElementById('tabelAbsensi').innerHTML = 
                        '<div class="alert alert-info"><i class="fas fa-info-circle"></i> Belum ada data absensi hari ini</div>';
                } else {
                    let html = '';
                    absensis.forEach((absensi, index) => {
                        const jamMasuk = absensi.jam_masuk ? absensi.jam_masuk.substring(0, 8) : '-';
                        const jamKeluar = absensi.jam_keluar ? absensi.jam_keluar.substring(0, 8) : '-';
                        
                        html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td><strong>${absensi.guru.nama}</strong></td>
                            <td><code>${absensi.guru.nip}</code></td>
                            <td>${absensi.jadwalPelajaran?.mata_pelajaran ?? '-'}</td>
                            <td><code>${absensi.jadwalPelajaran?.kelas?.nama_kelas ?? '-'}</code></td>

                            <td>${jamMasuk}</td>
                            <td>${jamKeluar}</td>
                            <td>${getStatusBadge(absensi.status)}</td>
                            <td>${getDistanceBadge(absensi.jarak_dari_sekolah)}</td>
                            <td>
                                <button class="btn btn-sm btn-info" onclick="showMap(${absensi.latitude}, ${absensi.longitude})">
                                    <i class="fas fa-map-pin"></i> Lihat
                                </button>
                            </td>
                        </tr>`;
                    });
                    
                    document.querySelector('#tabelAbsensi .table-responsive').innerHTML = 
                        `<table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Guru</th>
                                    <th>NIP</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Kelas</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Keluar</th>
                                    <th>Status</th>
                                    <th>Jarak (m)</th>
                                    <th>Lokasi GPS</th>
                                </tr>
                            </thead>
                            <tbody>${html}</tbody>
                        </table>`;
                }
                
                // Update last update time
                document.getElementById('lastUpdate').textContent = new Date().toLocaleTimeString('id-ID');
            }
        })
        .catch(error => {
            console.error('Error fetching data:', error);
        });
}

// Manual refresh button
document.getElementById('refreshBtn').addEventListener('click', function() {
    refreshData();
});

// Auto refresh toggle
document.getElementById('autoRefreshToggle').addEventListener('click', function() {
    isAutoRefresh = !isAutoRefresh;
    const statusSpan = document.getElementById('autoRefreshStatus');
    
    if (isAutoRefresh) {
        statusSpan.textContent = 'ON';
        this.classList.remove('btn-outline-success');
        this.classList.add('btn-success');
        
        // Refresh every 30 seconds
        autoRefreshInterval = setInterval(refreshData, 30000);
    } else {
        statusSpan.textContent = 'OFF';
        this.classList.remove('btn-success');
        this.classList.add('btn-outline-success');
        
        if (autoRefreshInterval) {
            clearInterval(autoRefreshInterval);
            autoRefreshInterval = null;
        }
    }
});
</script>
@endsection
