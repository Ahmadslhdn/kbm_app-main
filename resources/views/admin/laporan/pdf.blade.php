<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Absensi Guru</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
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
            font-weight: bold;
        }
        .header p {
            margin: 5px 0;
            font-size: 12px;
        }
        .info {
            margin-bottom: 20px;
        }
        .info table {
            width: 100%;
        }
        .info td {
            padding: 5px;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.data th, table.data td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        table.data th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-success { background-color: #28a745; color: white; }
        .badge-warning { background-color: #ffc107; color: black; }
        .badge-danger { background-color: #dc3545; color: white; }
        .badge-info { background-color: #17a2b8; color: white; }
        .badge-secondary { background-color: #6c757d; color: white; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN ABSENSI GURU</h1>
        <p>Sistem Monitoring Kehadiran Guru</p>
    </div>

    <div class="info">
        <table>
            @if(isset($validated['mode']) && $validated['mode'] === 'hari')
                <tr>
                    <td><strong>Tanggal:</strong></td>
                    <td>{{ \Carbon\Carbon::parse($validated['dari_tanggal'])->format('d F Y') }}</td>
                </tr>
            @else
                <tr>
                    <td><strong>Periode:</strong></td>
                    <td>{{ \Carbon\Carbon::parse($validated['dari_tanggal'])->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($validated['sampai_tanggal'])->format('d F Y') }}</td>
                </tr>
            @endif
            @if(isset($guru) && $guru)
            <tr>
                <td><strong>Untuk Guru:</strong></td>
                <td>{{ $guru->nama }} ({{ $guru->nip ?? '-' }})</td>
            </tr>
            @endif
            <tr>
                <td><strong>Tanggal Cetak:</strong></td>
                <td>{{ now()->format('d F Y H:i:s') }}</td>
            </tr>
            <tr>
                <td><strong>Total Data:</strong></td>
                <td>{{ $absensis->count() }} record</td>
            </tr>
        </table>
    </div>

    <!-- Ringkasan (gaya dashboard) -->
    @if(($layout ?? 'standard') !== 'compact')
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
    @else
    <div style="margin:8px 0; font-size:11px;">
        <strong>Ringkasan:</strong>
        Hadir: {{ $ringkasan['hadir'] ?? 0 }} — Terlambat: {{ $ringkasan['terlambat'] ?? 0 }} — Tidak Hadir: {{ $ringkasan['tidak_hadir'] ?? 0 }} — Izin: {{ $ringkasan['izin'] ?? 0 }}
    </div>
    @endif

    <table class="data">

        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Guru</th>
                <th>NIP</th>
                <th>Mata Pelajaran</th>
                <th>Kelas</th>
                <th>Jam Masuk</th>
                <th>Jam Keluar</th>
                <th>Status</th>
                <th>Jarak (m)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($absensis as $index => $absensi)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $absensi->tanggal->format('d/m/Y') }}</td>
                <td>{{ $absensi->guru->nama }}</td>
                <td>{{ $absensi->guru->nip }}</td>
                <td>{{ $absensi->jadwalPelajaran->mata_pelajaran }}</td>
                <td>{{ $absensi->jadwalPelajaran->kelas->nama_kelas ?? '-' }}</td>
                <td>{{ $absensi->jam_masuk ? $absensi->jam_masuk->format('H:i:s') : '-' }}</td>
                <td>{{ $absensi->jam_keluar ? $absensi->jam_keluar->format('H:i:s') : '-' }}</td>
                <td>
                    @if($absensi->status === 'hadir')
                        <span class="badge badge-success">Hadir</span>
                    @elseif($absensi->status === 'terlambat')
                        <span class="badge badge-warning">Terlambat</span>
                    @elseif($absensi->status === 'tidak_hadir')
                        <span class="badge badge-danger">Tidak Hadir</span>
                    @elseif($absensi->status === 'izin')
                        <span class="badge badge-info">Izin</span>
                    @else
                        <span class="badge badge-secondary">Sakit</span>
                    @endif
                </td>
                <td>{{ $absensi->jarak_dari_sekolah ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="10" style="text-align: center;">Tidak ada data absensi untuk periode ini</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak oleh: {{ auth()->user()->name ?? 'Admin' }}</p>
        <p>Tanggal: {{ now()->format('d F Y H:i:s') }}</p>
    </div>
</body>
</html>
