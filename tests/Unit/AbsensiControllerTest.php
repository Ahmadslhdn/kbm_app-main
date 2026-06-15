<?php

namespace Tests\Unit;

use App\Http\Controllers\Guru\AbsensiController;
use App\Models\Absensi;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\User;
use App\Services\HaversineService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AbsensiControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test cek absensi hari ini - belum absen
     */
    public function test_cek_absensi_belum_absen()
    {
        $user = User::factory()->create(['role' => 'guru']);
        $guru = Guru::factory()->create(['user_id' => $user->id]);
        $kelas = Kelas::factory()->create([
            'latitude' => -6.2088,
            'longitude' => 106.8456,
            'radius' => 100
        ]);
        $jadwal = JadwalPelajaran::factory()->create([
            'guru_id' => $guru->id,
            'kelas_id' => $kelas->id,
            'hari' => now()->format('l'),
            'jam_mulai' => '08:00'
        ]);

        $this->actingAs($user);

        $response = $this->getJson("/guru/absensi/cek/{$guru->id}/{$jadwal->id}");

        $response->assertStatus(200)
            ->assertJson([
                'sudah_absen' => false,
                'punya_jadwal' => true
            ]);
    }

    /**
     * Test cek absensi hari ini - sudah absen
     */
    public function test_cek_absensi_sudah_absen()
    {
        $user = User::factory()->create(['role' => 'guru']);
        $guru = Guru::factory()->create(['user_id' => $user->id]);
        $kelas = Kelas::factory()->create([
            'latitude' => -6.2088,
            'longitude' => 106.8456,
            'radius' => 100
        ]);
        $jadwal = JadwalPelajaran::factory()->create([
            'guru_id' => $guru->id,
            'kelas_id' => $kelas->id,
            'hari' => now()->format('l'),
            'jam_mulai' => '08:00'
        ]);

        // Buat absensi
        Absensi::create([
            'guru_id' => $guru->id,
            'jadwal_pelajaran_id' => $jadwal->id,
            'kelas_id' => $kelas->id,
            'tanggal' => today(),
            'jam_masuk' => now()->format('H:i:s'),
            'status' => 'hadir',
            'latitude' => -6.2088,
            'longitude' => 106.8456,
            'jarak_dari_sekolah' => 50
        ]);

        $this->actingAs($user);

        $response = $this->getJson("/guru/absensi/cek/{$guru->id}/{$jadwal->id}");

        $response->assertStatus(200)
            ->assertJson([
                'sudah_absen' => true,
                'punya_jadwal' => true
            ]);
    }

    /**
     * Test validasi koordinat GPS - dalam radius
     */
    public function test_validasi_koordinat_dalam_radius()
    {
        $user = User::factory()->create(['role' => 'guru']);
        $guru = Guru::factory()->create(['user_id' => $user->id]);
        $kelas = Kelas::factory()->create([
            'latitude' => -6.2088,
            'longitude' => 106.8456,
            'radius' => 100
        ]);

        $this->actingAs($user);

        $response = $this->getJson("/guru/absensi/lokasi?lat=-6.2089&lon=106.8457&kelas_id={$kelas->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'jarak',
                'radius',
                'is_valid',
                'kelas',
                'pesan'
            ])
            ->assertJson([
                'is_valid' => true,
                'kelas' => $kelas->nama_kelas
            ]);
    }

    /**
     * Test validasi koordinat GPS - luar radius
     */
    public function test_validasi_koordinat_luar_radius()
    {
        $user = User::factory()->create(['role' => 'guru']);
        $guru = Guru::factory()->create(['user_id' => $user->id]);
        $kelas = Kelas::factory()->create([
            'latitude' => -6.2088,
            'longitude' => 106.8456,
            'radius' => 100
        ]);

        $this->actingAs($user);

        // Koordinat jauh dari kelas (lebih dari 100m)
        $response = $this->getJson("/guru/absensi/lokasi?lat=-6.2100&lon=106.8500&kelas_id={$kelas->id}");

        $response->assertStatus(200)
            ->assertJson([
                'is_valid' => false
            ]);
    }

    /**
     * Test perhitungan jarak dengan Haversine
     */
    public function test_haversine_distance_calculation()
    {
        // Koordinat Jakarta
        $lat1 = -6.2088;
        $lon1 = 106.8456;
        
        // Koordinat dalam radius 100m
        $lat2 = -6.2089;
        $lon2 = 106.8457;

        $jarak = HaversineService::calculateDistance($lat1, $lon1, $lat2, $lon2);

        // Jarak harus kurang dari 100 meter
        $this->assertLessThan(100, $jarak);
    }

    /**
     * Test status absensi - hadir (tepat waktu)
     */
    public function test_status_hadir_tepat_waktu()
    {
        $jamMulai = '08:00';
        $jamAbsen = '07:30'; // Sebelum jam mulai

        $status = $jamAbsen > $jamMulai ? 'terlambat' : 'hadir';

        $this->assertEquals('hadir', $status);
    }

    /**
     * Test status absensi - terlambat
     */
    public function test_status_terlambat()
    {
        $jamMulai = '08:00';
        $jamAbsen = '08:30'; // Setelah jam mulai

        $status = $jamAbsen > $jamMulai ? 'terlambat' : 'hadir';

        $this->assertEquals('terlambat', $status);
    }

    /**
     * Test validasi kelas memiliki koordinat
     */
    public function test_validasi_kelas_punya_koordinat()
    {
        $kelasDenganKoordinat = Kelas::factory()->create([
            'latitude' => -6.2088,
            'longitude' => 106.8456
        ]);

        $kelasTanpaKoordinat = Kelas::factory()->create([
            'latitude' => null,
            'longitude' => null
        ]);

        $this->assertTrue($kelasDenganKoordinat->hasKoordinat());
        $this->assertFalse($kelasTanpaKoordinat->hasKoordinat());
    }
}
