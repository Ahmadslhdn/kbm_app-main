@extends('layouts.app')

@section('title', 'Absensi')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-qrcode"></i> Form Absensi</h5>
            </div>
            <div class="card-body">
                @if($jadwalHariIni->isEmpty())
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Anda tidak memiliki jadwal mengajar hari ini.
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

                <form id="formAbsensi" method="POST" action="/guru/absensi">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Pilih Jadwal <span class="text-danger">*</span></label>
                        <select id="jadwalSelect" name="jadwal_pelajaran_id" class="form-control @error('jadwal_pelajaran_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Jadwal --</option>
                            @foreach($jadwalHariIni as $jadwal)
                            <option value="{{ $jadwal->id }}" 
                                data-kelas-barcode="{{ $jadwal->kelas->barcode }}"
                                data-kelas-lat="{{ $jadwal->kelas->latitude }}"
                                data-kelas-lon="{{ $jadwal->kelas->longitude }}"
                                data-kelas-radius="{{ $jadwal->kelas->radius ?? 50 }}"
                                data-kelas-nama="{{ $jadwal->kelas->nama_kelas }}">
                                {{ $jadwal->mata_pelajaran }} - {{ $jadwal->kelas->nama_kelas }} ({{ $jadwal->jam_mulai }}-{{ $jadwal->jam_selesai }})
                            </option>
                            @endforeach
                        </select>
                        @error('jadwal_pelajaran_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-map-marker-alt"></i> <strong>Penting:</strong> Lokasi GPS dan Barcode Kelas harus valid untuk absensi diterima!
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Scan Barcode Kelas <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" id="barcodeInput" name="barcode_kelas" class="form-control @error('barcode_kelas') is-invalid @enderror" 
                                placeholder="Barcode akan terdeteksi otomatis" autocomplete="off" readonly>
                            <button type="button" class="btn btn-outline-secondary" id="btnClearBarcode">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <small class="text-muted">Arahkan kamera ke barcode kelas yang Anda ajar</small>
                        <div id="barcodeStatus" style="margin-top: 8px;"></div>
                        <div id="barcodeMatch" style="margin-top: 8px;"></div>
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
                            <strong id="lokasi-title">📍 Validasi Lokasi Kelas:</strong>
                        </div>
                        <div style="font-size: 13px;">
                            <div id="lokasi-info">
                                Jarak dari kelas: <span id="jarakInfo" style="font-weight: bold;">-</span> meter<br>
                                Status: <span id="statusInfo" style="font-weight: bold;">-</span>
                            </div>


                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg" id="submitBtn" disabled>
                            <i class="fas fa-check-circle"></i> Konfirmasi Absensi
                        </button>
                        <a href="/guru/absensi" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <!-- Map Section -->
        <div class="card mb-3">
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

            <!-- QR Camera Section -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-barcode"></i> Barcode Scanner Kelas</h5>
            </div>
            <div class="card-body p-2">
                <video id="qrVideo" style="width: 100%; border-radius: 5px; background: #000;"></video>
                <canvas id="qrCanvas" style="display: none;"></canvas>
                <small class="text-muted d-block mt-2">Kamera akan otomatis mendeteksi barcode kelas Anda</small>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentLat = null, currentLon = null;
    let map, userMarker, classMarker, geoCircle;
    let lastBarcode = null;
    let currentKelasLat = null, currentKelasLon = null, currentKelasRadius = 50;
    
    // Initialize Map (will be updated when class is selected)
    map = L.map('map').setView([-6.9028, 107.6865], 17);

    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);
    
    // Class Marker (Blue) - will be updated when class is selected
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
    
    // Geofence Circle - will be updated when class is selected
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

    // Validate Location using class coordinates with Haversine algorithm
    function validateLocation(lat, lon) {
        const jadwalSelect = document.getElementById('jadwalSelect');
        const selectedOption = jadwalSelect.options[jadwalSelect.selectedIndex];
        const kelasId = selectedOption.value;
        const kelasLat = selectedOption.getAttribute('data-kelas-lat');
        const kelasLon = selectedOption.getAttribute('data-kelas-lon');
        const kelasRadius = selectedOption.getAttribute('data-kelas-radius');
        const kelasNama = selectedOption.getAttribute('data-kelas-nama');
        
        if (!kelasId) {
            alert('Pilih jadwal terlebih dahulu');
            return;
        }
        
        // Update map with class location
        if (kelasLat && kelasLon) {
            currentKelasLat = parseFloat(kelasLat);
            currentKelasLon = parseFloat(kelasLon);
            currentKelasRadius = parseInt(kelasRadius) || 50;
            
            // Update class marker
            classMarker.setLatLng([currentKelasLat, currentKelasLon]);
            classMarker.setPopupContent('📍 ' + kelasNama);
            
            // Update geofence circle
            geoCircle.setLatLng([currentKelasLat, currentKelasLon]);
            geoCircle.setRadius(currentKelasRadius);
            
            // Center map on class location
            map.setView([currentKelasLat, currentKelasLon], 17);
        }
        
        // Validate against class location using API
        fetch('/guru/absensi/lokasi?lat=' + lat + '&lon=' + lon + '&kelas_id=' + kelasId)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    document.getElementById('jarakInfo').textContent = '-';
                    document.getElementById('statusInfo').innerHTML = '<span style="color: #dc3545;">✗ ' + data.error + '</span>';
                    document.getElementById('validasiLokasi').style.display = 'block';
                    document.getElementById('validasiLokasi').className = 'alert mb-3 alert-danger';
                    checkFormValidity();
                    return;
                }
                
                document.getElementById('jarakInfo').textContent = data.jarak.toFixed(2);
                document.getElementById('statusInfo').innerHTML = data.is_valid 
                    ? '<span style="color: #28a745;">✓ Dalam radius ' + data.kelas + ' (VALID)</span>' 
                    : '<span style="color: #dc3545;">✗ Di luar radius ' + data.kelas + ' (TIDAK VALID)</span>';
                
                document.getElementById('validasiLokasi').style.display = 'block';
                document.getElementById('validasiLokasi').className = 'alert mb-3 ' + 
                    (data.is_valid ? 'alert-success' : 'alert-danger');
                
                checkFormValidity();
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('jarakInfo').textContent = '-';
                document.getElementById('statusInfo').innerHTML = '<span style="color: #dc3545;">✗ Gagal validasi lokasi</span>';
                document.getElementById('validasiLokasi').style.display = 'block';
                document.getElementById('validasiLokasi').className = 'alert mb-3 alert-danger';
                checkFormValidity();
            });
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

    // Barcode Scanner
    const video = document.getElementById('qrVideo');
    const canvas = document.getElementById('qrCanvas');
    const barcodeInput = document.getElementById('barcodeInput');
    const barcodeStatus = document.getElementById('barcodeStatus');
    const barcodeMatch = document.getElementById('barcodeMatch');
    const btnClearBarcode = document.getElementById('btnClearBarcode');

    async function startBarcodeScanner() {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'environment' }
            });
            video.srcObject = stream;
            scanBarcode();
        } catch (error) {
            console.error('Camera error:', error);
            barcodeStatus.innerHTML = '<div class="alert alert-danger mb-0">Akses kamera ditolak</div>';
        }
    }

    function scanBarcode() {
        const ctx = canvas.getContext('2d');
        
        function scan() {
            if (video.readyState === video.HAVE_ENOUGH_DATA) {
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                
                const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                const code = jsQR(imageData.data, imageData.width, imageData.height);
                
                if (code && code.data !== lastBarcode) {
                    lastBarcode = code.data;
                    barcodeInput.value = code.data;
                    barcodeStatus.innerHTML = '<div class="alert alert-success mb-0"><i class="fas fa-check-circle"></i> Barcode terdeteksi!</div>';
                    checkBarcodeMatch();
                    checkFormValidity();
                }
            }
            requestAnimationFrame(scan);
        }
        scan();
    }

    // Check if barcode matches selected jadwal
    function checkBarcodeMatch() {
        const jadwalSelect = document.getElementById('jadwalSelect');
        const selectedOption = jadwalSelect.options[jadwalSelect.selectedIndex];
        const expectedBarcode = selectedOption.getAttribute('data-kelas-barcode');
        const scannedBarcode = barcodeInput.value.trim();
        
        if (!expectedBarcode || !scannedBarcode) {
            barcodeMatch.innerHTML = '';
            return;
        }
        
        if (scannedBarcode === expectedBarcode) {
            barcodeMatch.innerHTML = '<div class="alert alert-success mb-0"><i class="fas fa-check-circle"></i> Barcode kelas sesuai dengan jadwal!</div>';
            checkFormValidity();
        } else {
            barcodeMatch.innerHTML = '<div class="alert alert-danger mb-0"><i class="fas fa-times-circle"></i> Barcode tidak sesuai dengan kelas yang dipilih!</div>';
            document.getElementById('submitBtn').disabled = true;
        }
    }

    btnClearBarcode.addEventListener('click', function() {
        barcodeInput.value = '';
        lastBarcode = null;
        barcodeStatus.innerHTML = '';
        barcodeMatch.innerHTML = '';
        checkFormValidity();
    });

    // Check form validity
    function checkFormValidity() {
        const jadwal = document.getElementById('jadwalSelect').value;
        const barcode = barcodeInput.value.trim();
        const lat = currentLat;
        const lon = currentLon;
        
        // Check class location validity
        const locationValid = document.getElementById('validasiLokasi').style.display !== 'none' && 
                            document.getElementById('statusInfo').innerHTML.includes('VALID');
        
        const hasBarcodeMatch = !barcodeMatch.innerHTML.includes('tidak sesuai');
        
        const isValid = jadwal && barcode && lat && lon && locationValid && hasBarcodeMatch;
        document.getElementById('submitBtn').disabled = !isValid;
    }


    document.getElementById('jadwalSelect').addEventListener('change', function() {
        checkBarcodeMatch();
        checkFormValidity();
    });
    barcodeInput.addEventListener('change', checkFormValidity);

    // Start Barcode Scanner
    startBarcodeScanner();
});
</script>

<style>
    #qrVideo {
        object-fit: cover;
    }
</style>
@endsection
