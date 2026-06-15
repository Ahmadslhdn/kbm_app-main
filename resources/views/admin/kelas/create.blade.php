@extends('layouts.app')

@section('title', 'Tambah Kelas')

<!-- Leaflet.js CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<!-- Leaflet.js JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Tambah Kelas Baru</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.kelas.store') }}">
            @csrf
            
            <div class="mb-3">
                <label for="nama_kelas" class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama_kelas') is-invalid @enderror" 
                    id="nama_kelas" name="nama_kelas" value="{{ old('nama_kelas') }}" 
                    placeholder="Contoh: X RPL A" required>
                @error('nama_kelas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="barcode" class="form-label">Barcode/QR Code <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="text" class="form-control @error('barcode') is-invalid @enderror" 
                        id="barcode" name="barcode" value="{{ old('barcode') }}" 
                        placeholder="Contoh: KELAS-001-XRPLA" required>
                    <button class="btn btn-outline-secondary" type="button" id="generateBarcode">
                        <i class="fas fa-sync-alt"></i> Generate
                    </button>
                </div>
                <small class="text-muted d-block mt-1">Masukkan kode unik untuk setiap kelas. Bisa di-generate otomatis.</small>
                @error('barcode')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="barcode_type" class="form-label">Tipe Barcode 2D</label>
                <select id="barcode_type" name="barcode_type" class="form-select">
                    <option value="QR" {{ old('barcode_type') == 'QR' ? 'selected' : '' }}>QR Code</option>
                    <option value="DATAMATRIX" {{ old('barcode_type') == 'DATAMATRIX' ? 'selected' : '' }}>Data Matrix</option>
                    <option value="PDF417" {{ old('barcode_type') == 'PDF417' ? 'selected' : '' }}>PDF417</option>
                    <option value="PHARMACODE" {{ old('barcode_type') == 'PHARMACODE' ? 'selected' : '' }}>Pharmacode (Laetus)</option>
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
                    placeholder="Deskripsi kelas (opsional)">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row mt-3">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="latitude">Latitude</label>
                        <input type="text" name="latitude" id="latitude" class="form-control" value="{{ old('latitude') }}" placeholder="Contoh: -6.123456" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="longitude">Longitude</label>
                        <input type="text" name="longitude" id="longitude" class="form-control" value="{{ old('longitude') }}" placeholder="Contoh: 106.123456" required>
                    </div>
                </div>
            </div>

            <hr class="my-4">
            <h6 class="mb-3"><i class="fas fa-map-pin"></i> Area Absensi Kelas</h6>

            <div class="mb-3">
                <label for="radius" class="form-label">Radius Toleransi (Meter)</label>
                <div class="input-group">
                    <input type="number" class="form-control @error('radius') is-invalid @enderror"
                        id="radius" name="radius" value="{{ old('radius', 5) }}"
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
                    <i class="fas fa-map-marked-alt"></i> Tentukan Lokasi Kelas
                </button>
                
                <!-- Status Display -->
                <div class="mt-2" id="koordinatDisplay">
                    <span class="badge bg-secondary" id="koordinatText">Lokasi belum ditentukan</span>
                </div>
            </div>


            <!-- Map Modal -->
            <div class="modal fade" id="petaModal" tabindex="-1" aria-labelledby="petaModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="petaModalLabel">
                                <i class="fas fa-map-marked-alt"></i> Pilih Lokasi Kelas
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
                                <i class="fas fa-undo"></i> Reset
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
                    <i class="fas fa-save"></i> Simpan Kelas
                </button>
                <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    initMap();
    updateKoordinatDisplay();
    updateBarcodePreview();
});

const barcodeInput = document.getElementById('barcode');
const barcodeTypeInput = document.getElementById('barcode_type');
const barcodePreview = document.getElementById('barcodePreview');

function updateBarcodePreview() {
    const code = barcodeInput.value.trim();
    const type = barcodeTypeInput.value || 'QR';
    barcodePreview.innerHTML = '';

    if (!code) {
        return;
    }

    if (type === 'QR') {
        if (typeof QRCode === 'undefined') {
            const script = document.createElement('script');
            script.src = 'https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js';
            script.onload = function() {
                new QRCode(barcodePreview, {
                    text: code,
                    width: 160,
                    height: 160,
                    colorDark: '#000000',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.H
                });
            };
            document.head.appendChild(script);
            return;
        }

        new QRCode(barcodePreview, {
            text: code,
            width: 160,
            height: 160,
            colorDark: '#000000',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });
        return;
    }

    renderWithBwip(barcodePreview, type, code);
}

function renderWithBwip(container, type, code) {
    container.innerHTML = '';
    const canvas = document.createElement('canvas');
    container.appendChild(canvas);
    let bcid = 'code128';

    switch (type) {
        case 'DATAMATRIX': bcid = 'datamatrix'; break;
        case 'PDF417': bcid = 'pdf417'; break;
        case 'PHARMACODE': bcid = 'pharmacode'; break;
        default: bcid = 'datamatrix';
    }

    if (typeof BwipJS === 'undefined') {
        const script = document.createElement('script');
        script.src = 'https://unpkg.com/bwip-js/dist/bwip-js-min.js';
        script.onload = function() {
            try {
                BwipJS.toCanvas(canvas, { bcid, text: code, scale: 3, padding: 10 });
            } catch (error) {
                container.innerHTML = '<div class="text-danger">Gagal generate kode: ' + error.message + '</div>';
            }
        };
        document.head.appendChild(script);
        return;
    }

    try {
        BwipJS.toCanvas(canvas, { bcid, text: code, scale: 3, padding: 10 });
    } catch (error) {
        container.innerHTML = '<div class="text-danger">Gagal generate kode: ' + error.message + '</div>';
    }
}

barcodeInput.addEventListener('input', updateBarcodePreview);
barcodeTypeInput.addEventListener('change', updateBarcodePreview);

document.getElementById('generateBarcode').addEventListener('click', function() {
    const namaKelas = document.getElementById('nama_kelas').value;
    if (!namaKelas) {
        alert('Masukkan nama kelas terlebih dahulu');
        return;
    }

    const timestamp = Date.now().toString().slice(-3);
    const singkat = namaKelas.replace(/\s+/g, '').substring(0, 5).toUpperCase();
    const barcode = `KELAS-${timestamp}-${singkat}`;

    barcodeInput.value = barcode;
    updateBarcodePreview();
});

let map;
let marker;
let circle;
const defaultLocation = [-6.2088, 106.8456];
const defaultZoom = 13;

function initMap() {
    map = L.map('map').setView(defaultLocation, defaultZoom);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }).addTo(map);

    marker = L.marker(defaultLocation, { draggable: true }).addTo(map);
    updateRadiusCircle();

    marker.on('dragend', function() {
        updateModalDisplay(marker.getLatLng().lat, marker.getLatLng().lng);
    });

    map.on('click', function(e) {
        marker.setLatLng(e.latlng);
        updateModalDisplay(e.latlng.lat, e.latlng.lng);
    });

    const lat = parseFloat(document.getElementById('latitude').value);
    const lng = parseFloat(document.getElementById('longitude').value);
    if (!isNaN(lat) && !isNaN(lng)) {
        marker.setLatLng([lat, lng]);
        map.setView([lat, lng], 18);
        updateRadiusCircle();
    }
}

function updateCoordinates(lat, lng) {
    document.getElementById('latitude').value = lat.toFixed(7);
    document.getElementById('longitude').value = lng.toFixed(7);
    updateKoordinatDisplay();
    updateRadiusCircle();
}

function updateRadiusCircle() {
    if (!map || !marker) {
        return;
    }
    if (circle) {
        map.removeLayer(circle);
    }

    const radius = parseInt(document.getElementById('radius').value) || 5;
    circle = L.circle(marker.getLatLng(), {
        color: '#007bff',
        fillColor: '#007bff',
        fillOpacity: 0.2,
        radius: radius
    }).addTo(map);
}

function updateKoordinatDisplay() {
    const lat = document.getElementById('latitude').value;
    const lng = document.getElementById('longitude').value;
    const koordinatText = document.getElementById('koordinatText');
    const koordinatDisplay = document.getElementById('koordinatDisplay');

    if (lat && lng) {
        koordinatText.textContent = `${lat}, ${lng}`;
        koordinatDisplay.className = 'alert alert-success mb-3';
    } else {
        koordinatText.textContent = 'Belum dipilih';
        koordinatDisplay.className = 'alert alert-info mb-3';
    }
}

function updateModalDisplay(lat, lng) {
    document.getElementById('modalLat').textContent = lat.toFixed(7);
    document.getElementById('modalLng').textContent = lng.toFixed(7);
}

document.getElementById('btnSimpanKoordinat').addEventListener('click', function() {
    const latLng = marker.getLatLng();
    updateCoordinates(latLng.lat, latLng.lng);
    updateModalDisplay(latLng.lat, latLng.lng);
    alert(`Koordinat berhasil disimpan!\nLatitude: ${latLng.lat.toFixed(7)}\nLongitude: ${latLng.lng.toFixed(7)}`);
});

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
            switch (error.code) {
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

document.getElementById('btnModalReset').addEventListener('click', function() {
    marker.setLatLng(defaultLocation);
    map.setView(defaultLocation, defaultZoom);
    updateModalDisplay(defaultLocation[0], defaultLocation[1]);
});

document.getElementById('radius').addEventListener('change', updateRadiusCircle);

const petaModal = document.getElementById('petaModal');
petaModal.addEventListener('shown.bs.modal', function () {
    if (map) {
        map.invalidateSize();
        const lat = parseFloat(document.getElementById('latitude').value);
        const lng = parseFloat(document.getElementById('longitude').value);
        if (!isNaN(lat) && !isNaN(lng)) {
            marker.setLatLng([lat, lng]);
            map.setView([lat, lng], 18);
            updateModalDisplay(lat, lng);
        } else {
            updateModalDisplay(defaultLocation[0], defaultLocation[1]);
        }
    }
});
</script>
@endsection
