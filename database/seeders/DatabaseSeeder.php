<?php

namespace Database\Seeders;

use App\Models\BarcodeHistory;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MasterKbm;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate([
            'username' => 'admin',
        ], [
            'email' => 'admin@kbm.local',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'name' => 'Administrator',
        ]);

        $guruData = [
            ['nip' => '19870315 201001 1 001', 'nama' => 'Budi Santoso', 'email' => 'budi@kbm.local', 'mata_pelajaran' => 'Matematika'],
            ['nip' => '19800420 201001 2 003', 'nama' => 'Siti Nurhaliza', 'email' => 'siti@kbm.local', 'mata_pelajaran' => 'Bahasa Indonesia'],
            ['nip' => '19850630 201001 2 005', 'nama' => 'Ahmad Wijaya', 'email' => 'ahmad@kbm.local', 'mata_pelajaran' => 'Bahasa Inggris'],
            ['nip' => '19900812 201001 1 007', 'nama' => 'Rini Kusuma', 'email' => 'rini@kbm.local', 'mata_pelajaran' => 'IPA'],
            ['nip' => '19880525 201001 2 009', 'nama' => 'Dodi Haryanto', 'email' => 'dodi@kbm.local', 'mata_pelajaran' => 'IPS'],
        ];

        $gurus = [];
        foreach ($guruData as $data) {
            $guruUser = User::create([
                'username' => strtolower(explode(' ', $data['nama'])[0]),
                'email' => $data['email'],
                'password' => Hash::make('guru123'),
                'role' => 'guru',
                'name' => $data['nama'],
            ]);

            $gurus[] = Guru::create([
                'nip' => $data['nip'],
                'nama' => $data['nama'],
                'email' => $data['email'],
                'mata_pelajaran' => $data['mata_pelajaran'],
                'user_id' => $guruUser->id,
            ]);
        }

        // Koordinat SMK Negeri Kasomalang (Subang) untuk testing geofencing
        $baseLat = -6.569400;
        $baseLng = 107.752800;

        $kelasData = [
            ['nama_kelas' => 'X RPL A', 'barcode' => 'KELAS-001-XRPLA', 'deskripsi' => 'Kelas X Rekayasa Perangkat Lunak A', 'latitude' => $baseLat, 'longitude' => $baseLng, 'radius' => 100],
            ['nama_kelas' => 'X RPL B', 'barcode' => 'KELAS-002-XRPLB', 'deskripsi' => 'Kelas X Rekayasa Perangkat Lunak B', 'latitude' => $baseLat + 0.0001, 'longitude' => $baseLng + 0.0001, 'radius' => 100],
            ['nama_kelas' => 'XI TKJ', 'barcode' => 'KELAS-003-XITKJ', 'deskripsi' => 'Kelas XI Teknik Komputer Jaringan', 'latitude' => $baseLat + 0.0002, 'longitude' => $baseLng, 'radius' => 100],
            ['nama_kelas' => 'XII RPL A', 'barcode' => 'KELAS-004-XIIRPLA', 'deskripsi' => 'Kelas XII Rekayasa Perangkat Lunak A', 'latitude' => $baseLat, 'longitude' => $baseLng + 0.0002, 'radius' => 100],
            ['nama_kelas' => 'XII RPL B', 'barcode' => 'KELAS-005-XIIRPLB', 'deskripsi' => 'Kelas XII Rekayasa Perangkat Lunak B', 'latitude' => $baseLat + 0.0003, 'longitude' => $baseLng + 0.0002, 'radius' => 100],
        ];

        $kelasList = [];
        foreach ($kelasData as $data) {
            $kelas = Kelas::create($data);
            BarcodeHistory::create([
                'kelas_id' => $kelas->id,
                'barcode' => $kelas->barcode,
                'status' => 'active',
                'started_at' => now(),
            ]);
            $kelasList[] = $kelas;
        }

        $jadwalData = [
            ['guru_id' => $gurus[0]->id, 'kelas_id' => $kelasList[0]->id, 'mata_pelajaran' => 'Matematika', 'hari' => 'Senin', 'jam_mulai' => '07:00', 'jam_selesai' => '08:30'],
            ['guru_id' => $gurus[0]->id, 'kelas_id' => $kelasList[1]->id, 'mata_pelajaran' => 'Matematika', 'hari' => 'Selasa', 'jam_mulai' => '07:00', 'jam_selesai' => '08:30'],
            ['guru_id' => $gurus[1]->id, 'kelas_id' => $kelasList[0]->id, 'mata_pelajaran' => 'Bahasa Indonesia', 'hari' => 'Rabu', 'jam_mulai' => '09:00', 'jam_selesai' => '10:30'],
            ['guru_id' => $gurus[2]->id, 'kelas_id' => $kelasList[2]->id, 'mata_pelajaran' => 'Bahasa Inggris', 'hari' => 'Kamis', 'jam_mulai' => '10:45', 'jam_selesai' => '12:15'],
            ['guru_id' => $gurus[3]->id, 'kelas_id' => $kelasList[3]->id, 'mata_pelajaran' => 'IPA', 'hari' => 'Jumat', 'jam_mulai' => '07:30', 'jam_selesai' => '09:00'],
            ['guru_id' => $gurus[0]->id, 'kelas_id' => $kelasList[0]->id, 'mata_pelajaran' => 'Matematika', 'hari' => 'Sabtu', 'jam_mulai' => '07:00', 'jam_selesai' => '08:30'],
        ];

        foreach ($jadwalData as $data) {
            JadwalPelajaran::create($data);
        }

        $masterKbmData = [
            ['mata_pelajaran' => 'Matematika', 'capaian_pembelajaran' => 'Siswa mampu menyelesaikan persamaan linear satu variabel'],
            ['mata_pelajaran' => 'Bahasa Indonesia', 'capaian_pembelajaran' => 'Siswa mampu menulis teks prosedur dengan struktur yang benar'],
            ['mata_pelajaran' => 'Bahasa Inggris', 'capaian_pembelajaran' => 'Siswa mampu memahami teks recount sederhana'],
            ['mata_pelajaran' => 'IPA', 'capaian_pembelajaran' => 'Siswa mampu menjelaskan sistem pencernaan manusia'],
            ['mata_pelajaran' => 'IPS', 'capaian_pembelajaran' => 'Siswa mampu mengidentifikasi potensi ekonomi daerah'],
        ];

        foreach ($masterKbmData as $data) {
            MasterKbm::create($data);
        }
    }
}
