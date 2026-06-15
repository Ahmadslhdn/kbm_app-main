@extends('layouts.app')

@section('title', 'Lihat Barcode Kelas')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Barcode Kelas: {{ $kelas->nama_kelas }}</h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-4">
                        <h3 class="mb-3">{{ $kelas->nama_kelas }}</h3>
                        <p class="text-muted">Barcode untuk absensi</p>
                    </div>

                    <!-- Barcode Display (2D) -->
                    <div class="border p-4 bg-light rounded mb-4">
                        <p class="text-muted small mb-3">📱 Kode untuk Absensi Kelas</p>
                        <div id="barcodeDisplay" style="display:flex; justify-content:center; align-items:center;"></div>
                    </div>

                    <div class="mb-4">
                        <p class="text-muted small">Kode Kelas: <code>{{ $kelas->barcode }}</code></p>
                        @if($kelas->deskripsi)
                        <p class="text-muted small">{{ $kelas->deskripsi }}</p>
                        @endif
                    </div>

                    <div class="mb-4 text-start">
                        <p class="text-muted small mb-1">Lokasi Kelas:</p>
                        @if($kelas->hasKoordinat())
                            <p class="mb-1"><strong>{{ number_format($kelas->latitude, 7) }}, {{ number_format($kelas->longitude, 7) }}</strong></p>
                            <p class="mb-0"><strong>Toleransi:</strong> {{ $kelas->radius ?? 5 }} meter</p>
                        @else
                            <p class="mb-0 text-warning">Koordinat kelas belum ditentukan.</p>
                        @endif
                    </div>

                    <!-- Print Button -->
                    <div class="d-flex gap-2 justify-content-center">
                        <button class="btn btn-success" onclick="window.print()">
                            <i class="fas fa-print"></i> Cetak Kode
                        </button>
                        <a href="{{ route('admin.kelas.edit', ['kelas' => $kelas->id]) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Kelas
                        </a>
                        <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://unpkg.com/bwip-js/dist/bwip-js-min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('barcodeDisplay');
    const type = '{{ $kelas->barcode_type ?? 'QR' }}';
    const code = '{{ $kelas->barcode }}';

    container.innerHTML = '';

    if (type === 'QR') {
        new QRCode(container, { text: code, width: 300, height: 300, colorDark: '#000', colorLight: '#fff', correctLevel: QRCode.CorrectLevel.H });
    } else {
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
            BwipJS.toCanvas(canvas, { bcid: bcid, text: code, scale: 4, padding: 10 });
        } catch(e) {
            container.innerHTML = '<div class="text-danger">Gagal generate kode: ' + e.message + '</div>';
        }
    }
});
</script>

<style>
@media print {
    .card-header button,
    .btn { display: none; }
    body { padding: 0; }
    .container { max-width: 100%; }
    .card { border: none; box-shadow: none; }
}
</style>
@endsection
