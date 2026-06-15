<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Absensi - {{ $validated['dari_tanggal'] }} s/d {{ $validated['sampai_tanggal'] }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0;
            font-size: 11px;
        }
        .info {
            margin-bottom: 15px;
        }
        .info table {
            width: 100%;
        }
        .info td {
            padding: 3px 0;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.data th,
        table.data td {
            border: 1px solid #333;
            padding: 6px 8px;
            text-align: left;
            font-size: 10px;
        }
        table.data th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        table.data tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
        }
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-hadir { background-color: #d4edda; color: #155724; }
        .badge-terlambat { background-color: #fff3cd; color: #856404; }
        .badge-tidak-hadir { background-color: #f8d7da; color: #721c24; }
        .badge-izin { background-color: #d1ecf1; color: #0c5460; }
        .badge-sakit { background-color: #e2e3e5; color: #383d41; }
        @media print {
            .no-print { display: none; }
            body { margin: 0; padding: 10px; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN ABSENSI GURU</h1>
        <p>Sistem Absensi KBM - SMK</p>
    </div>

    <div class="info">
        <table>
            <tr>
                <td width="15%"><strong>Periode</strong></td>
                <td>: {{ $validated['dari_tanggal'] }} s/d {{ $validated['sampai_tanggal'] }}</td>
            </tr>
            <tr>
                <td><strong>Total Data</strong></td>
                <td>: {{ $absensis->count() }} absensi</td>
            </tr>
            <tr>
                <td><strong>Dicetak</strong></td>
                <td>: {{ now()->format('d-m-Y H:i:s') }}</td>
            </tr>
        </table>
    </div>

    <!-- Ringkasan (gaya dashboard) -->
    <div style="display:flex; gap:10px; flex-wrap:wrap; margin: 10px 0 15px 0;">
        <div style="flex:1; min-width:180px; padding:12px; border-radius:8px; background:#3B82F6; color:#fff; box-shadow:0 8px 25px rgba(59,130,246,0.35);">
            <div style="font-weight:700; font-size:12px;">Hadir</div>
            <div style="font-weight:800; font-size:18px;">{{ $ringkasan['hadir'] ?? 0 }}</div>
        </div>
        <div style="flex:1; min-width:180px; padding:12px; border-radius:8px; background:#F97316; color:#fff; box-shadow:0 8px 25px rgba(249,115,22,0.35);">
            <div style="font-weight:700; font-size:12px;">Terlambat</div>
            <div style="font-weight:800; font-size:18px;">{{ $ringkasan['terlambat'] ?? 0 }}</div>
        </div>
        <div style="flex:1; min-width:180px; padding:12px; border-radius:8px; background:#EF4444; color:#fff; box-shadow:0 8px 25px rgba(239,68,68,0.35);">
            <div style="font-weight:700; font-size:12px;">Tidak Hadir</div>
            <div style="font-weight:800; font-size:18px;">{{ $ringkasan['tidak_hadir'] ?? 0 }}</div>
        </div>
        <div style="flex:1; min-width:180px; padding:12px; border-radius:8px; background:#10B981; color:#fff; box-shadow:0 8px 25px rgba(16,185,129,0.35);">
            <div style="font-weight:700; font-size:12px;">Izin</div>
            <div style="font-weight:800; font-size:18px;">{{ $ringkasan['izin'] ?? 0 }}</div>
        </div>
    </div>

    <table class="data">

        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">Tanggal</th>
                <th width="15%">Guru</th>
                <th width="15%">Mata Pelajaran</th>
                <th width="10%">Kelas</th>
                <th width="8%">Jam Masuk</th>
                <th width="8%">Jam Keluar</th>
                <th width="8%">Status</th>
                <th width="8%">Jarak (m)</th>
                <th width="13%">Koordinat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($absensis as $index => $absensi)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $absensi->tanggal->format('d-m-Y') }}</td>
                <td>{{ $absensi->guru->nama }}</td>
                <td>{{ $absensi->jadwalPelajaran->mata_pelajaran }}</td>
                <td>{{ $absensi->jadwalPelajaran->kelas->nama_kelas ?? '-' }}</td>
                <td>{{ $absensi->jam_masuk->format('H:i') }}</td>
                <td>{{ $absensi->jam_keluar ? $absensi->jam_keluar->format('H:i') : '-' }}</td>
                <td>
                    @php
                        $badgeClass = match($absensi->status) {
                            'hadir' => 'badge-hadir',
                            'terlambat' => 'badge-terlambat',
                            'tidak_hadir' => 'badge-tidak-hadir',
                            'izin' => 'badge-izin',
                            default => 'badge-sakit'
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">
                        {{ ucfirst(str_replace('_', ' ', $absensi->status)) }}
                    </span>
                </td>
                <td>{{ $absensi->jarak_dari_sekolah }}</td>
                <td>
                    {{ $absensi->latitude ? number_format($absensi->latitude, 6) : '-' }},<br>
                    {{ $absensi->longitude ? number_format($absensi->longitude, 6) : '-' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" style="text-align: center; padding: 20px;">
                    Tidak ada data absensi untuk periode yang dipilih.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak oleh: {{ auth()->user()->name ?? 'Admin' }} | {{ now()->format('d-m-Y H:i:s') }}</p>
    </div>

    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">
            🖨️ Cetak Halaman Ini
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer; margin-left: 10px;">
            ❌ Tutup
        </button>
    </div>

    <script>
        // Auto print when page loads (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
