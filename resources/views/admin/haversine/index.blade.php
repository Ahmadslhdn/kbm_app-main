@extends('layouts.app')

@section('title', 'Perhitungan Haversine')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-calculator"></i> Perhitungan Jarak Haversine</h5>
            </div>
            <div class="card-body">
                <form id="formHaversine">
                    @csrf
                    
                    <h6 class="mb-3">Titik 1 (Lokasi Awal)</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Latitude</label>
                            <input type="number" step="any" class="form-control" id="lat1" name="lat1" placeholder="-6.902800" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Longitude</label>
                            <input type="number" step="any" class="form-control" id="lon1" name="lon1" placeholder="107.686500" required>
                        </div>
                    </div>
                    
                    <h6 class="mb-3">Titik 2 (Lokasi Tujuan)</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Latitude</label>
                            <input type="number" step="any" class="form-control" id="lat2" name="lat2" placeholder="-6.902800" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Longitude</label>
                            <input type="number" step="any" class="form-control" id="lon2" name="lon2" placeholder="107.686500" required>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-calculator"></i> Hitung Jarak
                        </button>
                        <button type="button" class="btn btn-info" id="getLocationBtn">
                            <i class="fas fa-location-dot"></i> Ambil Lokasi Saat Ini
                        </button>
                    </div>
                </form>
                
                <div id="result" class="mt-4" style="display: none;">
                    <div class="alert alert-success">
                        <h6 class="alert-heading">Hasil Perhitungan:</h6>
                        <hr>
                        <p class="mb-1"><strong>Jarak:</strong> <span id="jarakMeter">-</span> meter</p>
                        <p class="mb-0"><strong>Jarak:</strong> <span id="jarakKilometer">-</span> kilometer</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Validasi Geofence -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-map-marker-alt"></i> Validasi Geofence Kelas</h5>
            </div>
            <div class="card-body">
                <form id="formValidasi">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Pilih Kelas</label>
                        <select class="form-control" id="kelasId" name="kelas_id" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelas as $k)
                            <option value="{{ $k->id }}" data-lat="{{ $k->latitude }}" data-lon="{{ $k->longitude }}" data-radius="{{ $k->radius }}">
                                {{ $k->nama_kelas }} (Radius: {{ $k->radius ?? 50 }}m)
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Lokasi Anda (Latitude)</label>
                        <input type="number" step="any" class="form-control" id="userLat" name="user_lat" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Lokasi Anda (Longitude)</label>
                        <input type="number" step="any" class="form-control" id="userLon" name="user_lon" required>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-check-circle"></i> Validasi
                        </button>
                        <button type="button" class="btn btn-info" id="getLocationBtn2">
                            <i class="fas fa-location-dot"></i> Ambil Lokasi Saat Ini
                        </button>
                    </div>
                </form>
                
                <div id="validasiResult" class="mt-4" style="display: none;">
                    <div class="alert" id="validasiAlert">
                        <h6 class="alert-heading">Hasil Validasi:</h6>
                        <hr>
                        <p class="mb-1"><strong>Kelas:</strong> <span id="kelasNama">-</span></p>
                        <p class="mb-1"><strong>Radius:</strong> <span id="kelasRadius">-</span> meter</p>
                        <p class="mb-1"><strong>Jarak Anda:</strong> <span id="userJarak">-</span> meter</p>
                        <p class="mb-0"><strong>Status:</strong> <span id="validasiStatus">-</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-map"></i> Peta Visualisasi</h5>
            </div>
            <div class="card-body p-0">
                <div id="map" style="width: 100%; height: 500px;"></div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Info Algoritma Haversine</h5>
            </div>
            <div class="card-body">
                <p>Algoritma Haversine digunakan untuk menghitung jarak antara dua titik di permukaan bumi berdasarkan koordinat latitude dan longitude.</p>
                <p><strong>Rumus:</strong></p>
                <code class="d-block p-2 bg-light rounded">
a = sin²(Δlat/2) + cos(lat1) × cos(lat2) × sin²(Δlon/2)<br>
c = 2 × atan2(√a, √(1−a))<br>
d = R × c
                </code>
                <p class="mt-2 mb-0"><strong>Radius Bumi:</strong> 6.371 km (atau 6.371.000 meter)</p>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
let map, marker1, marker2, polyline, circle;

// Initialize Map
document.addEventListener('DOMContentLoaded', function() {
    map = L.map('map').setView([-6.9028, 107.6865], 15);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);
    
    // Haversine Calculation Form
    document.getElementById('formHaversine').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const lat1 = document.getElementById('lat1').value;
        const lon1 = document.getElementById('lon1').value;
        const lat2 = document.getElementById('lat2').value;
        const lon2 = document.getElementById('lon2').value;
        
        fetch('/admin/haversine/hitung', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                lat1: lat1,
                lon1: lon1,
                lat2: lat2,
                lon2: lon2
            })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('jarakMeter').textContent = data.jarak_meter;
            document.getElementById('jarakKilometer').textContent = data.jarak_kilometer;
            document.getElementById('result').style.display = 'block';
            
            // Update map
            updateMap(parseFloat(lat1), parseFloat(lon1), parseFloat(lat2), parseFloat(lon2));
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menghitung jarak');
        });
    });
    
    // Validasi Geofence Form
    document.getElementById('formValidasi').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const kelasId = document.getElementById('kelasId').value;
        const userLat = document.getElementById('userLat').value;
        const userLon = document.getElementById('userLon').value;
        
        fetch('/admin/haversine/validasi', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                kelas_id: kelasId,
                user_lat: userLat,
                user_lon: userLon
            })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('kelasNama').textContent = data.kelas;
            document.getElementById('kelasRadius').textContent = data.radius;
            document.getElementById('userJarak').textContent = data.jarak_meter;
            document.getElementById('validasiStatus').innerHTML = data.is_valid 
                ? '<span class="text-success">✓ VALID - Dalam Radius</span>' 
                : '<span class="text-danger">✗ TIDAK VALID - Di luar Radius</span>';
            
            const alertDiv = document.getElementById('validasiAlert');
            alertDiv.className = 'alert ' + (data.is_valid ? 'alert-success' : 'alert-danger');
            document.getElementById('validasiResult').style.display = 'block';
            
            // Update map with geofence
            updateMapWithGeofence(
                parseFloat(userLat), 
                parseFloat(userLon), 
                data.kelas_koordinat.latitude, 
                data.kelas_koordinat.longitude, 
                data.radius
            );
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat validasi');
        });
    });
    
    // Get Location Buttons
    document.getElementById('getLocationBtn').addEventListener('click', function() {
        getLocation('lat1', 'lon1');
    });
    
    document.getElementById('getLocationBtn2').addEventListener('click', function() {
        getLocation('userLat', 'userLon');
    });
});

function getLocation(latId, lonId) {
    if (!navigator.geolocation) {
        alert('Browser tidak mendukung Geolocation');
        return;
    }
    
    navigator.geolocation.getCurrentPosition(
        function(position) {
            document.getElementById(latId).value = position.coords.latitude.toFixed(6);
            document.getElementById(lonId).value = position.coords.longitude.toFixed(6);
        },
        function(error) {
            alert('Gagal mendapatkan lokasi: ' + error.message);
        }
    );
}

function updateMap(lat1, lon1, lat2, lon2) {
    // Remove existing layers
    if (marker1) map.removeLayer(marker1);
    if (marker2) map.removeLayer(marker2);
    if (polyline) map.removeLayer(polyline);
    if (circle) map.removeLayer(circle);
    
    // Add markers
    marker1 = L.marker([lat1, lon1]).addTo(map)
        .bindPopup('Titik 1').openPopup();
    
    marker2 = L.marker([lat2, lon2]).addTo(map)
        .bindPopup('Titik 2');
    
    // Add polyline
    polyline = L.polyline([[lat1, lon1], [lat2, lon2]], {color: 'blue'}).addTo(map);
    
    // Fit bounds
    map.fitBounds(polyline.getBounds());
}

function updateMapWithGeofence(userLat, userLon, kelasLat, kelasLon, radius) {
    // Remove existing layers
    if (marker1) map.removeLayer(marker1);
    if (marker2) map.removeLayer(marker2);
    if (polyline) map.removeLayer(polyline);
    if (circle) map.removeLayer(circle);
    
    // Add markers
    marker1 = L.marker([userLat, userLon], {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41]
        })
    }).addTo(map).bindPopup('Lokasi Anda');
    
    marker2 = L.marker([kelasLat, kelasLon], {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41]
        })
    }).addTo(map).bindPopup('Lokasi Kelas');
    
    // Add circle (geofence)
    circle = L.circle([kelasLat, kelasLon], {
        color: 'blue',
        fillColor: '#1f77d2',
        fillOpacity: 0.2,
        radius: radius
    }).addTo(map);
    
    // Add polyline
    polyline = L.polyline([[userLat, userLon], [kelasLat, kelasLon]], {color: 'red', dashArray: '5, 10'}).addTo(map);
    
    // Fit bounds
    const bounds = L.latLngBounds([[userLat, userLon], [kelasLat, kelasLon]]);
    map.fitBounds(bounds);
}
</script>
@endsection
