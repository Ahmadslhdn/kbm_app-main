@extends('layouts.app')

@section('title', 'Cetak Semua Barcode Kelas')

@section('content')
<div class="container-fluid">
    <div class="card mb-3">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-print"></i> Cetak Semua Barcode Kelas</h5>
            <div>
                <button class="btn btn-light btn-sm" onclick="window.print()">
                    <i class="fas fa-print"></i> Print
                </button>
                <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            <p class="text-muted mb-3">
                <i class="fas fa-info-circle"></i> 
                Halaman ini akan mencetak semua barcode kelas. Setiap barcode dalam satu kartu A4.
            </p>
        </div>
    </div>

    <div class="row" id="barcodeContainer">
        @forelse($kelasList as $kelas)
        <div class="col-md-6 mb-4">
            <div class="card barcode-card" style="break-inside: avoid;">
                <div class="card-body text-center p-4">
                    <h5 class="card-title mb-3">{{ $kelas->nama_kelas }}</h5>

                    <div class="mb-4" id="code-{{ $kelas->id }}" style="display:flex; justify-content:center; align-items:center;"></div>

                    <div class="mb-3">
                        <p class="text-muted mb-1" style="font-size: 12px;">KODE KELAS</p>
                        <code style="font-size: 11px; font-weight: bold;">{{ $kelas->barcode }}</code>
                    </div>

                    <div class="mb-3 text-start" style="font-size: 12px; color: #555;">
                        <div>Lokasi: <strong>{{ $kelas->hasKoordinat() ? number_format($kelas->latitude, 7) . ', ' . number_format($kelas->longitude, 7) : 'Belum ditentukan' }}</strong></div>
                        <div>Toleransi: <strong>{{ $kelas->radius ?? 5 }} meter</strong></div>
                        <div>Tipe: <strong>{{ $kelas->barcode_type ?? 'QR' }}</strong></div>
                    </div>

                    @if($kelas->deskripsi)
                    <p style="font-size: 11px; color: #666;">{{ $kelas->deskripsi }}</p>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Belum ada kelas untuk dicetak
            </div>
        </div>
        @endforelse
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://unpkg.com/bwip-js/dist/bwip-js-min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const kelas = @json($kelasList->map(function($k){
        return [
            'id' => $k->id,
            'barcode' => $k->barcode,
            'type' => $k->barcode_type ?? 'QR'
        ];
    }));

    kelas.forEach(function(k) {
        const container = document.getElementById('code-' + k.id);
        if (!container) return;
        container.innerHTML = '';

        if (k.type === 'QR') {
            new QRCode(container, {
                text: k.barcode,
                width: 200,
                height: 200,
                colorDark: "#000000",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });
            return;
        }

        const canvas = document.createElement('canvas');
        container.appendChild(canvas);

        let bcid = 'code128';
        switch ((k.type || '').toUpperCase()) {
            case 'DATAMATRIX': bcid = 'datamatrix'; break;
            case 'PDF417': bcid = 'pdf417'; break;
            case 'PHARMACODE': bcid = 'pharmacode'; break;
            default: bcid = 'code128';
        }

        try {
            BwipJS.toCanvas(canvas, {
                bcid: bcid,
                text: k.barcode,
                scale: 4,
                padding: 10,
                includetext: false
            });
        } catch (err) {
            container.innerHTML = '<div class="text-danger">Gagal merender barcode: ' + (err && err.message ? err.message : err) + '</div>';
        }
    });
});
</script>

<style>
    @media print {
        .card-header button,
        .card-header a {
            display: none;
        }

        body {
            background: white;
            margin: 0;
            padding: 0;
        }

        .container-fluid {
            max-width: 100%;
            padding: 0;
        }

        .card {
            page-break-inside: avoid;
            break-inside: avoid;
            border: 1px solid #ddd !important;
            margin: 10mm !important;
            padding: 0 !important;
        }

        .card-header {
            display: none;
        }

        .card-body {
            padding: 20mm !important;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }

        .col-md-6 {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .barcode-card {
            background: white;
        }
    }

    .barcode-card {
        border: 2px solid #dee2e6;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    #barcodeContainer .row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }
</style>
@endsection
