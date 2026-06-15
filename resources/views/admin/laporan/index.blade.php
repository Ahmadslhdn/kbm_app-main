@extends('layouts.app')

@section('title', 'Laporan Absensi')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-file-pdf"></i> Laporan Absensi</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.laporan.data') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Mode</label>
                <select class="form-select" name="mode" id="laporan_mode">
                    <option value="range" selected>Periode Tanggal (Dari-Sampai)</option>
                    <option value="hari">Hari</option>
                    <option value="minggu">Minggu</option>
                    <option value="bulan">Bulan</option>
                    <option value="tahun">Tahun</option>
                    <option value="tanggal">Tanggal Tertentu</option>
                </select>
            </div>

            <div class="col-md-3" id="field_hari">
                <label class="form-label">Hari</label>
                <input type="date" class="form-control" name="hari" value="{{ request('hari') }}">
            </div>

            <div class="col-md-3" id="field_minggu">
                <label class="form-label">Minggu (tanggal awal)</label>
                <input type="date" class="form-control" name="minggu" value="{{ request('minggu') }}">
            </div>

            <div class="col-md-3" id="field_bulan">
                <label class="form-label">Bulan</label>
                <input type="month" class="form-control" name="bulan" value="{{ request('bulan') }}">
            </div>

            <div class="col-md-3" id="field_tahun">
                <label class="form-label">Tahun</label>
                <input type="number" class="form-control" name="tahun" min="2000" max="2100" value="{{ request('tahun') }}">
            </div>

            <div class="col-md-3" id="field_tanggal">
                <label class="form-label">Tanggal Tertentu</label>
                <input type="date" class="form-control" name="tanggal_tertentu" value="{{ request('tanggal_tertentu') }}">
            </div>

            <div class="col-md-3" id="field_range_mulai">
                <label for="dari_tanggal" class="form-label">Dari Tanggal</label>
                <input type="date" class="form-control" id="dari_tanggal" name="dari_tanggal" value="{{ request('dari_tanggal') }}">
            </div>

            <div class="col-md-3" id="field_range_sampai">
                <label for="sampai_tanggal" class="form-label">Sampai Tanggal</label>
                <input type="date" class="form-control" id="sampai_tanggal" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i> Filter
                </button>
            </div>
        </form>

        <script>
            (function(){
                const sel = document.getElementById('laporan_mode');
                const ids = ['field_hari','field_minggu','field_bulan','field_tahun','field_tanggal','field_range_mulai','field_range_sampai'];
                const toggle = () => {
                    const mode = sel.value;
                    // default hide all
                    ids.forEach(id => {
                        const el = document.getElementById(id);
                        if (el) el.style.display = 'none';
                    });

                    if (mode === 'range') {
                        document.getElementById('field_range_mulai').style.display = 'block';
                        document.getElementById('field_range_sampai').style.display = 'block';
                    } else if (mode === 'hari') {
                        document.getElementById('field_hari').style.display = 'block';
                    } else if (mode === 'minggu') {
                        document.getElementById('field_minggu').style.display = 'block';
                    } else if (mode === 'bulan') {
                        document.getElementById('field_bulan').style.display = 'block';
                    } else if (mode === 'tahun') {
                        document.getElementById('field_tahun').style.display = 'block';
                    } else if (mode === 'tanggal') {
                        document.getElementById('field_tanggal').style.display = 'block';
                    }
                }

                sel.addEventListener('change', toggle);
                toggle();
            })();
        </script>


        @if(isset($absensis) && $absensis->count() > 0)
        <div class="mt-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6>Total Absensi: {{ $absensis->count() }}</h6>
                <div class="btn-group">
                    <a href="{{ route('admin.laporan.cetak', request()->query()) }}" class="btn btn-danger btn-sm" target="_blank">
                        <i class="fas fa-print"></i> Cetak
                    </a>
                    <a href="{{ route('admin.laporan.pdf', request()->query()) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Guru</th>
                            <th>Mata Pelajaran</th>
                            <th>Kelas</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Status</th>
                            <th>Jarak (m)</th>
                            <th>Lokasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($absensis as $absensi)
                        <tr>
                            <td>{{ $absensi->tanggal->format('d-m-Y') }}</td>
                            <td>{{ $absensi->guru->nama }}</td>
                            <td>{{ $absensi->jadwalPelajaran->mata_pelajaran }}</td>
                            <td>{{ $absensi->jadwalPelajaran->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $absensi->jam_masuk->format('H:i') }}</td>
                            <td>{{ $absensi->jam_keluar ? $absensi->jam_keluar->format('H:i') : '-' }}</td>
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
                            <td>
                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modalLokasi{{ $absensi->id }}">
                                    <i class="fas fa-map-marker-alt"></i>
                                </button>
                                <div class="modal fade" id="modalLokasi{{ $absensi->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Lokasi: {{ $absensi->guru->nama }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div id="map{{ $absensi->id }}" style="height: 300px; border-radius: 8px;"></div>
                                                <p class="mt-3 mb-0">
                                                    <strong>Koordinat:</strong><br>
                                                    Lat: {{ $absensi->latitude }}<br>
                                                    Lon: {{ $absensi->longitude }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @elseif(request()->has('dari_tanggal'))
        <div class="alert alert-info mt-3">
            <i class="fas fa-info-circle"></i> Tidak ada data absensi untuk periode yang dipilih.
        </div>
        @else
        <div class="alert alert-secondary mt-3">
            <i class="fas fa-calendar-alt"></i> Pilih periode tanggal untuk menampilkan laporan absensi.
        </div>
        @endif
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" />

<script>
document.addEventListener('DOMContentLoaded', function() {
    const maps = document.querySelectorAll('[id^="map"]');
    
    maps.forEach(mapElement => {
        const id = mapElement.id.replace('map', '');
        const rows = document.querySelectorAll('tr');
        
        rows.forEach(row => {
            if (row.innerHTML.includes('modalLokasi' + id)) {
                const cells = row.querySelectorAll('td');
                if (cells.length >= 9) {
                    const lastCell = cells[cells.length - 1];
                    const coordText = lastCell.textContent;
                    
                    // Extract coordinates from the modal
                    const modalContent = document.querySelector('#modalLokasi' + id + ' .modal-body');
                    if (modalContent) {
                        const coordMatch = modalContent.textContent.match(/Lat: (-?\d+\.?\d*)\s*Lon: (-?\d+\.?\d*)/);
                        if (coordMatch) {
                            setTimeout(() => {
                                const map = L.map(mapElement).setView([coordMatch[1], coordMatch[2]], 18);
                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    attribution: '© OpenStreetMap',
                                    maxZoom: 19
                                }).addTo(map);
                                
                                L.marker([coordMatch[1], coordMatch[2]]).addTo(map)
                                    .bindPopup('Lokasi Absensi');
                            }, 100);
                        }
                    }
                }
            }
        });
    });
});
</script>
@endsection
