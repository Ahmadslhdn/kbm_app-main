@extends('layouts.app')

@section('title', 'Edit Kelas')

<!-- Leaflet.js CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<!-- Leaflet.js JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-edit"></i> Edit Kelas: {{ $kelas->nama_kelas }}</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.kelas.update', ['kelas' => $kelas->id]) }}">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="nama_kelas" class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama_kelas') is-invalid @enderror" 
                    id="nama_kelas" name="nama_kelas" value="{{ $kelas->nama_kelas }}" 
                    placeholder="Contoh: X RPL A" required>
                @error('nama_kelas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="barcode" class="form-label">Barcode/QR Code <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="text" class="form-control @error('barcode') is-invalid @enderror" 
                        id="barcode" name="barcode" value="{{ $kelas->barcode }}" 
                        placeholder="Contoh: KELAS-001-XRPLA" required>
                    <button class="btn btn-outline-secondary" type="button" id="generateBarcode">
                        <i class="fas fa-sync-alt"></i> Generate Baru
                    </button>
                </div>
                <small class="text-muted d-block mt-1">Barcode unik untuk setiap kelas.</small>
                @error('barcode')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="barcode_type" class="form-label">Tipe Barcode 2D</label>
                <select id="barcode_type" name="barcode_type" class="form-select">
                    <option value="QR" {{ ($kelas->barcode_type ?? 'QR') == 'QR' ? 'selected' : '' }}>QR Code</option>
                    <option value="DATAMATRIX" {{ ($kelas->barcode_type ?? '') == 'DATAMATRIX' ? 'selected' : '' }}>Data Matrix</option>
                    <option value="PDF417" {{ ($kelas->barcode_type ?? '') == 'PDF417' ? 'selected' : '' }}>PDF417</option>
                    <option value="PHARMACODE" {{ ($kelas->barcode_type ?? '') == 'PHARMACODE' ? 'selected' : '' }}>Pharmacode (Laetus)</option>
                </select>
                <small class="text-muted d-block mt-1">Pilih format 2D yang diinginkan untuk kode kelas.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">📱 Barcode Preview</label>
                <div class="p-3 bg-light border rounded text-center" style="display: inline-block; width: 100%;">
                    <div id="barcodePreview" style="display: inline-block;"></div>
                </div>
                <small class="text-muted d-block mt-2">Preview akan menyesuaikan tipe yang dipilih.</small>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                    id="deskripsi" name="deskripsi" rows="3" 
                    placeholder="Deskripsi kelas (opsional)">{{ $kelas->deskripsi }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <hr class="my-4">
            <h6 class="mb-3"><i class="fas fa-map-pin"></i> Area Absensi Kelas</h6>

            <!-- Hidden coordinate inputs - set via map modal -->
            <input type="hidden" id="latitude" name="latitude" value="{{ $kelas->latitude }}" required>
            <input type="hidden" id="longitude" name="longitude" value="{{ $kelas->longitude }}" required>

            <div class="mb-3">
                <label for="radius" class="form-label">Radius Toleransi (Meter)</label>
                <div class="input-group">
                    <input type="number" class="form-control @error('radius') is-invalid @enderror"
                        id="radius" name="radius" value="{{ $kelas->radius ?? 5 }}"
                        min="1" max="5">
                    <span class="input-group-text">meter</span>
                </div>
                <small class="text-muted d-block mt-1">Nilai default 5 meter untuk geofencing absensi.</small>
                @error('radius')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <!-- Button to Open Map Modal -->
                <button type="button" class="btn btn-primary btn-lg w-100" id="btnBukaPeta" data-bs-toggle="modal" data-bs-target="#petaModal">
                    <i class="fas fa-map-marked-alt"></i> Ubah Lokasi Kelas
                </button>
                
                <!-- Status Display -->
                <div class="mt-2" id="koordinatDisplay">
                    @if($kelas->hasKoordinat())
                        <span class="badge bg-success">Lokasi sudah ditentukan</span>
                    @else
                        <span class="badge bg-secondary">Lokasi belum ditentukan</span>
                    @endif
                </div>
            </div>

            <!-- Map Modal -->
            <div class="modal fade" id="petaModal" tabindex="-1" aria-labelledby="petaModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="petaModalLabel">
                                <i class="fas fa-map-marked-alt"></i> Ubah Lokasi Kelas
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="alert alert-info mb-3">
                                <i class="fas fa-info-circle"></i> 
                                Klik pada peta untuk menentukan lokasi, atau gunakan tombol "Lokasi Saya" untuk auto-detect GPS.
                            </div>
                            
                            <!-- Map Container -->
                            <div id="map" style="height: 500px; width: 100%; border: 1px solid #ccc; border-radius: 5px;"></div>
                            
                            <!-- Current Coordinates Display in Modal -->
                            <div class="mt-3 p-3 bg-light rounded">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Latitude:</strong> <span id="modalLat">-</span>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Longitude:</strong> <span id="modalLng">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-primary" id="btnModalLokasiSaya">
                                <i class="fas fa-location-arrow"></i> Lokasi Saya (GPS)
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="btnModalReset">
                                <i class="fas fa-undo"></i> Reset ke Awal
                            </button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="button" class="btn btn-primary" id="btnSimpanKoordinat" data-bs-dismiss="modal">
                                <i class="fas fa-check"></i> Simpan Koordinat
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Perbarui Kelas
                </button>
                <a href="{{ route('admin.kelas.history', ['kelas' => $kelas->id]) }}" class="btn btn-warning">
                    <i class="fas fa-history"></i> Lihat History
                </a>
                <a href="{{ route('admin.kelas.barcode', ['kelas' => $kelas->id]) }}" class="btn btn-info" target="_blank">
                    <i class="fas fa-barcode"></i> Lihat Barcode
                </a>
                <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('generateBarcode').addEventListener('click', function() {
    const namaKelas = document.getElementById('nama_kelas').value;
    if (!namaKelas) {
        alert('Masukkan nama kelas terlebih dahulu');
        return;
    }
    
    const timestamp = Date.now().toString().slice(-3);
    const singkat = namaKelas.replace(/\s+/g, '').substring(0, 5).toUpperCase();
    const barcode = `KELAS-${timestamp}-${singkat}`;
    
    document.getElementById('barcode').value = barcode;
    updateBarcodePreview();
});

// Update preview for selected barcode type (same logic as create)
function updateBarcodePreview() {
    const barcode = document.getElementById('barcode').value || '';
    const type = document.getElementById('barcode_type').value || 'QR';
    const previewDiv = document.getElementById('barcodePreview');
    previewDiv.innerHTML = '';

    if (!barcode.trim()) return;

    if (type === 'QR') {
        if (typeof QRCode === 'undefined') {
            const s = document.createElement('script');
            s.src = 'https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js';
            s.onload = function() {
                new QRCode(previewDiv, { text: barcode, width: 150, height: 150, colorDark: '#000', colorLight: '#fff', correctLevel: QRCode.CorrectLevel.H });
            };
            document.head.appendChild(s);
        } else {
            new QRCode(previewDiv, { text: barcode, width: 150, height: 150, colorDark: '#000', colorLight: '#fff', correctLevel: QRCode.CorrectLevel.H });
        }
    } else {
        if (typeof BwipJS === 'undefined') {
            const s = document.createElement('script');
            s.src = 'https://unpkg.com/bwip-js/dist/bwip-js-min.js';
            s.onload = function() { renderWithBwip(previewDiv, type, barcode); };
            document.head.appendChild(s);
        } else {
            renderWithBwip(previewDiv, type, barcode);
        }
    }
}

function renderWithBwip(container, type, text) {
    container.innerHTML = '';
    const canvas = document.createElement('canvas');
    container.appendChild(canvas);
    let bcid = '';
    switch(type) {
        case 'DATAMATRIX': bcid = 'datamatrix'; break;
        case 'PDF417': bcid = 'pdf417'; break;
        case 'PHARMACODE': bcid = 'pharmacode'; break;
        default: bcid = 'datamatrix';
    }
    try {
        BwipJS.toCanvas(canvas, { bcid: bcid, text: text, scale: 3, padding: 10 });
    } catch(e) {
        container.innerHTML = '<div class="text-danger">Gagal generate kode: ' + e.message + '</div>';
    }
}

document.getElementById('barcode').addEventListener('change', updateBarcodePreview);
document.getElementById('barcode').addEventListener('keyup', updateBarcodePreview);
document.getElementById('barcode_type').addEventListener('change', updateBarcodePreview);

// Initialize preview on load
document.addEventListener('DOMContentLoaded', function(){
    updateBarcodePreview();
});

// Leaflet.js & OpenStreetMap Integration
let map;
let marker;
let circle;

// Get initial coordinates from kelas data
const initialLat = parseFloat('{{ $kelas->latitude ?? -6.2088 }}');
const initialLng = parseFloat('{{ $kelas->longitude ?? 106.8456 }}');
const initialLocation = [initialLat, initialLng];
const defaultZoom = {{ $kelas->hasKoordinat() ? 18 : 13 }};

function initMap() {
    // Initialize map
    map = L.map('map').setView(initialLocation, defaultZoom);

    // Add OpenStreetMap tile layer (free, no API key needed)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }).addTo(map);

    // Add marker (draggable)
    marker = L.marker(initialLocation, {
        draggable: true
    }).addTo(map);

    // Add circle to show radius
    updateRadiusCircle();

    // Event: Marker dragged
    marker.on('dragend', function(e) {
        const latLng = marker.getLatLng();
        updateModalDisplay(latLng.lat, latLng.lng);
    });

    // Event: Map clicked
    map.on('click', function(e) {
        marker.setLatLng(e.latlng);
        updateModalDisplay(e.latlng.lat, e.latlng.lng);
    });
}

function updateCoordinates(lat, lng) {
    document.getElementById('latitude').value = lat.toFixed(7);
    document.getElementById('longitude').value = lng.toFixed(7);
}

function updateRadiusCircle() {
    // Remove existing circle if any
    if (circle) {
        map.removeLayer(circle);
    }
    
    // Get radius value
    const radius = parseInt(document.getElementById('radius').value) || 5;
    
    // Add new circle
    const latLng = marker.getLatLng();
    circle = L.circle([latLng.lat, latLng.lng], {
        color: '#007bff',
        fillColor: '#007bff',
        fillOpacity: 0.2,
        radius: radius // in meters
    }).addTo(map);
}

// Update modal coordinate display
function updateModalDisplay(lat, lng) {
    document.getElementById('modalLat').textContent = lat.toFixed(7);
    document.getElementById('modalLng').textContent = lng.toFixed(7);
}

// Button: Simpan Koordinat (Save to main form)
document.getElementById('btnSimpanKoordinat').addEventListener('click', function() {
    const latLng = marker.getLatLng();
    updateCoordinates(latLng.lat, latLng.lng);
    
    // Update status badge
    const statusBadge = document.getElementById('koordinatDisplay').querySelector('.badge');
    statusBadge.className = 'badge bg-success';
    statusBadge.textContent = 'Lokasi sudah ditentukan';
    
    // Show success message
    alert(`Koordinat berhasil disimpan!\nLatitude: ${latLng.lat.toFixed(7)}\nLongitude: ${latLng.lng.toFixed(7)}`);
});

// Button: Lokasi Saya (GPS) in Modal
document.getElementById('btnModalLokasiSaya').addEventListener('click', function() {
    if (!navigator.geolocation) {
        alert('Browser Anda tidak mendukung geolokasi.');
        return;
    }
    
    const btn = this;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mendeteksi...';
    btn.disabled = true;
    
    navigator.geolocation.getCurrentPosition(
        function(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            
            marker.setLatLng([lat, lng]);
            map.setView([lat, lng], 18);
            updateModalDisplay(lat, lng);
            
            btn.innerHTML = '<i class="fas fa-location-arrow"></i> Lokasi Saya (GPS)';
            btn.disabled = false;
        },
        function(error) {
            let errorMsg = 'Gagal mendapatkan lokasi: ';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    errorMsg += 'Izin akses lokasi ditolak.';
                    break;
                case error.POSITION_UNAVAILABLE:
                    errorMsg += 'Informasi lokasi tidak tersedia.';
                    break;
                case error.TIMEOUT:
                    errorMsg += 'Waktu pengambilan lokasi habis.';
                    break;
                default:
                    errorMsg += 'Error tidak diketahui.';
            }
            alert(errorMsg);
            
            btn.innerHTML = '<i class="fas fa-location-arrow"></i> Lokasi Saya (GPS)';
            btn.disabled = false;
        },
        {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0
        }
    );
});

// Button: Reset in Modal
document.getElementById('btnModalReset').addEventListener('click', function() {
    marker.setLatLng(initialLocation);
    map.setView(initialLocation, defaultZoom);
    updateModalDisplay(initialLat, initialLng);
});

// Initialize map when modal is shown
const petaModal = document.getElementById('petaModal');
petaModal.addEventListener('shown.bs.modal', function () {
    // Refresh map size when modal opens
    if (map) {
        map.invalidateSize();
        
        // Set marker to current coordinates if they exist
        const lat = parseFloat(document.getElementById('latitude').value);
        const lng = parseFloat(document.getElementById('longitude').value);
        
        if (!isNaN(lat) && !isNaN(lng)) {
            marker.setLatLng([lat, lng]);
            map.setView([lat, lng], 18);
            updateModalDisplay(lat, lng);
        } else {
            updateModalDisplay(initialLat, initialLng);
        }
    }
});

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    initMap();
});
</script>
@endsection
