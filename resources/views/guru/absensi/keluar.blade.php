@extends('layouts.app')

@section('title', 'Absen Keluar')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-sign-out-alt"></i> Form Absen Keluar</h5>
            </div>
            <div class="card-body">
                @if($absensiHariIni->isEmpty())
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Anda belum absen masuk hari ini atau sudah absen keluar.
                </div>
                @else
                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong><i class="fas fa-exclamation-circle"></i> Error:</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <form id="formAbsensiKeluar" method="POST" action="/guru/absensi/keluar">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Pilih Jadwal <span class="text-danger">*</span></label>
                        <select id="absensiSelect" name="absensi_id" class="form-control @error('absensi_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Absensi --</option>
                            @foreach($absensiHariIni as $absensi)
                            <option value="{{ $absensi->id }}" 
                                data-kelas-lat="{{ $absensi->kelas->latitude ?? '' }}"
                                data-kelas-lon="{{ $absensi->kelas->longitude ?? '' }}"
                                data-kelas-radius="{{ $absensi->kelas->radius ?? 50 }}"
                                data-kelas-nama="{{ $absensi->kelas->nama_kelas ?? '-' }}">
                                {{ $absensi->jadwalPelajaran->mata_pelajaran ?? '-' }} - {{ $absensi->kelas->nama_kelas ?? '-' }} (Masuk: {{ $absensi->jam_masuk }})
                            </option>
                            @endforeach
                        </select>
                        @error('absensi_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-map-marker-alt"></i> <strong>Penting:</strong> Lokasi GPS harus valid untuk absen keluar diterima!
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lokasi GPS <span class="text-danger">*</span></label>
                        <button type="button" class="btn btn-primary w-100 mb-2" id="getLokasiBtn">
                            <i class="fas fa-location-dot"></i> Ambil Lokasi GPS Saat Ini
                        </button>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="hidden" id="latitude" name="latitude">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">Lat</span>
                                    <input type="text" id="latitudeDisplay" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <input type="hidden" id="longitude" name="longitude">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">Lon</span>
                                    <input type="text" id="longitudeDisplay" class="form-control" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="validasiLokasi" style="display: none;" class="alert mb-3">
                        <div style="margin-bottom: 8px;">
                            <strong id="lokasi-title">📍 Validasi Lokasi:</strong>
                        </div>
                        <div style="font-size: 13px;">
                            <div id="lokasi-info">
                                Jarak dari kelas: <span id="jarakInfo" style="font-weight: bold;">-</span> meter<br>
                                Status: <span id="statusInfo" style="font-weight: bold;">-</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-danger btn-lg" id="submitBtn" disabled>
                            <i class="fas fa-sign-out-alt"></i> Konfirmasi Absen Keluar
                        </button>
                        <a href="/guru/absensi" class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <!-- Map Section -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-map"></i> Lokasi Kelas & GPS Anda</h5>
            </div>
            <div class="card-body p-0">
                <div id="map" style="width: 100%; height: 400px; border-radius: 5px;"></div>
                <div style="padding: 15px; border-top: 1px solid #dee2e6; font-size: 13px;">
                    🔵 <strong>Biru:</strong> Lokasi Kelas | 🔴 <strong>Merah:</strong> Lokasi Anda
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentLat = null, currentLon = null;
    let map, userMarker, classMarker, geoCircle;
    let currentKelasLat = null, currentKelasLon = null, currentKelasRadius = 50;

    // Initialize Map
    map = L.map('map').setView([-6.9028, 107.6865], 17);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);
    
    // Class Marker (Blue)
    classMarker = L.marker([-6.9028, 107.6865], {
        title: 'Lokasi Kelas',
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(map).bindPopup('📍 Lokasi Kelas');
    
    // Geofence Circle
    geoCircle = L.circle([-6.9028, 107.6865], {
        color: '#1f77d2',
        fillColor: '#1f77d2',
        fillOpacity: 0.1,
        radius: 50,
        weight: 2
    }).addTo(map);

    // Get GPS Location
    document.getElementById('getLokasiBtn').addEventListener('click', function() {
        const btn = this;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengambil Lokasi...';

        if (!navigator.geolocation) {
            alert('Browser Anda tidak mendukung Geolocation');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-location-dot"></i> Ambil Lokasi GPS Saat Ini';
            return;
        }

        navigator.geolocation.getCurrentPosition(
            function(position) {
                currentLat = position.coords.latitude;
                currentLon = position.coords.longitude;
                
                document.getElementById('latitude').value = currentLat;
                document.getElementById('longitude').value = currentLon;
                document.getElementById('latitudeDisplay').value = currentLat.toFixed(6);
                document.getElementById('longitudeDisplay').value = currentLon.toFixed(6);

                // Update map dengan user marker
                if (userMarker) {
                    map.removeLayer(userMarker);
                }
                
                userMarker = L.marker([currentLat, currentLon], {
                    title: 'Lokasi Anda',
                    icon: L.icon({
                        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                        iconSize: [25, 41],
                        iconAnchor: [12, 41],
                        popupAnchor: [1, -34],
                        shadowSize: [41, 41]
                    })
                }).addTo(map).bindPopup('📍 Lokasi Anda');

                map.setView([currentLat, currentLon], 17);
                
                // Validasi jarak
                validateLocation(currentLat, currentLon);
                
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-location-dot"></i> Ambil Lokasi GPS Saat Ini';
            },
            function(error) {
                console.error('Error:', error);
                let errorMsg = 'Gagal mendapatkan lokasi. ';
                
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMsg += 'Izin akses lokasi ditolak. Aktifkan GPS di pengaturan browser.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMsg += 'Informasi lokasi tidak tersedia.';
                        break;
                    case error.TIMEOUT:
                        errorMsg += 'Pengambilan lokasi timeout. Coba lagi.';
                        break;
                }
                
                alert(errorMsg);
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-location-dot"></i> Ambil Lokasi GPS Saat Ini';
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );
    });

    // Validate Location
    function validateLocation(lat, lon) {
        const absensiSelect = document.getElementById('absensiSelect');
        const selectedOption = absensiSelect.options[absensiSelect.selectedIndex];
        
        if (!selectedOption.value) {
            alert('Pilih absensi terlebih dahulu');
            return;
        }
        
        const kelasLat = selectedOption.getAttribute('data-kelas-lat');
        const kelasLon = selectedOption.getAttribute('data-kelas-lon');
        const kelasRadius = selectedOption.getAttribute('data-kelas-radius');
        const kelasNama = selectedOption.getAttribute('data-kelas-nama');
        
        if (!kelasLat || !kelasLon) {
            document.getElementById('jarakInfo').textContent = '-';
            document.getElementById('statusInfo').innerHTML = '<span style="color: #dc3545;">✗ Koordinat kelas tidak tersedia</span>';
            document.getElementById('validasiLokasi').style.display = 'block';
            document.getElementById('validasiLokasi').className = 'alert mb-3 alert-warning';
            checkFormValidity();
            return;
        }
        
        // Update map with class location
        currentKelasLat = parseFloat(kelasLat);
        currentKelasLon = parseFloat(kelasLon);
        currentKelasRadius = parseInt(kelasRadius) || 50;
        
        // Update class marker
        classMarker.setLatLng([currentKelasLat, currentKelasLon]);
        classMarker.setPopupContent('📍 ' + kelasNama);
        
        // Update geofence circle
        geoCircle.setLatLng([currentKelasLat, currentKelasLon]);
        geoCircle.setRadius(currentKelasRadius);
        
        // Calculate distance using Haversine
        const distance = haversineDistance(lat, lon, currentKelasLat, currentKelasLon);
        const isValid = distance <= currentKelasRadius;
        
        document.getElementById('jarakInfo').textContent = distance.toFixed(2);
        document.getElementById('statusInfo').innerHTML = isValid 
            ? '<span style="color: #28a745;">✓ Dalam radius ' + kelasNama + ' (VALID)</span>' 
            : '<span style="color: #dc3545;">✗ Di luar radius ' + kelasNama + ' (TIDAK VALID)</span>';
        
        document.getElementById('validasiLokasi').style.display = 'block';
        document.getElementById('validasiLokasi').className = 'alert mb-3 ' + 
            (isValid ? 'alert-success' : 'alert-danger');
        
        checkFormValidity();
    }

    // Haversine distance calculation (in meters)
    function haversineDistance(lat1, lon1, lat2, lon2) {
        const R = 6371000; // Earth radius in meters
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = 
            Math.sin(dLat/2) * Math.sin(dLat/2) +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
            Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }

    // Check form validity
    function checkFormValidity() {
        const absensi = document.getElementById('absensiSelect').value;
        const lat = currentLat;
        const lon = currentLon;
        
        // Check location validity
        const locationValid = document.getElementById('validasiLokasi').style.display !== 'none' && 
                            document.getElementById('statusInfo').innerHTML.includes('VALID');
        
        const isValid = absensi && lat && lon && locationValid;
        document.getElementById('submitBtn').disabled = !isValid;
    }

    document.getElementById('absensiSelect').addEventListener('change', function() {
        if (currentLat && currentLon) {
            validateLocation(currentLat, currentLon);
        }
        checkFormValidity();
    });
});
</script>
@endsection
