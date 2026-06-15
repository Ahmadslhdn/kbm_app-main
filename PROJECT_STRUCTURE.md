# Dokumentasi Struktur Project KBM App (School Attendance Management System)

## 1. Gambaran Umum Project

Project ini adalah sistem manajemen kehadiran guru berbasis Laravel untuk sekolah. Aplikasi ini memungkinkan admin untuk mengelola data guru, kelas, jadwal pelajaran, dan memantau kehadiran, sementara guru dapat melakukan absensi berdasarkan lokasi dan jadwal mengajar.

**Tech Stack:**
- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Blade Templates + Bootstrap/Vite
- **Database**: MySQL/SQLite
- **Features**: Barcode Generation, Location Tracking, Distance Calculation (Haversine Formula)

---

## 2. Struktur Direktori Project

```
kbm_app-main/
├── app/
│   ├── Console/
│   ├── Exceptions/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php          # Login/Logout
│   │   │   ├── Controller.php               # Base Controller
│   │   │   └── Admin/
│   │   │       ├── GuruController.php      # CRUD Guru
│   │   │       ├── JadwalPelajaranController.php  # CRUD Jadwal
│   │   │       ├── KelasController.php    # CRUD Kelas + Barcode
│   │   │       └── MonitoringController.php # Dashboard & Laporan
│   │   │   └── Guru/
│   │   │       ├── AbsensiController.php   # Absensi Guru
│   │   │       ├── DashboardController.php # Dashboard Guru
│   │   │       ├── JadwalController.php    # Jadwal Mengajar
│   │   │       └── RiwayatAbsensiController.php # Riwayat
│   │   ├── Middleware/
│   │   │   ├── IsAdmin.php     # Cek role admin
│   │   │   ├── IsGuru.php      # Cek role guru
│   │   │   └── VerifyCsrfToken.php
│   │   └── Requests/
│   ├── Models/
│   │   ├── Absensi.php         # Model Absensi
│   │   ├── BarcodeHistory.php  # Riwayat Scan Barcode
│   │   ├── Guru.php            # Model Guru
│   │   ├── JadwalPelajaran.php # Model Jadwal
│   │   ├── Kelas.php           # Model Kelas
│   │   └── User.php            # Model User (Auth)
│   ├── Providers/
│   │   └── AppServiceProvider.php
│   ├── Services/
│   │   └── HaversineService.php # Hitung jarak koordinat
│   └── View/
└── resources/

├── bootstrap/
│   ├── app.php
│   └── providers.php
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── database.php
│   └── ...
├── database/
│   ├── factories/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2026_01_26_000002_create_gurus_table.php
│   │   ├── 2026_01_26_000003_create_setting_lokasis_table.php
│   │   ├── 2026_01_26_000004_create_jadwal_pelajarans_table.php
│   │   ├── 2026_01_26_000005_create_absensis_table.php
│   │   ├── 2026_01_31_000001_create_kelas_table.php
│   │   ├── 2026_02_01_000001_create_barcode_histories_table.php
│   │   ├── 2026_02_01_000002_add_koordinat_to_kelas_table.php
│   │   ├── 2026_02_02_000001_add_barcode_type_to_kelas_table.php
│   │   └── 2026_02_17_093748_add_lat_long_to_kelas_table.php
│   └── seeders/
├── public/
│   ├── index.php
│   └── .htaccess
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   ├── app.js
│   │   └── bootstrap.js
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php    # Layout utama
│       ├── welcome.blade.php
│       ├── auth/
│       │   └── login.blade.php  # Halaman Login
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── guru/
│       │   │   ├── index.blade.php    # List Guru
│       │   │   ├── create.blade.php   # Tambah Guru
│       │   │   └── edit.blade.php     # Edit Guru
│       │   ├── kelas/
│       │   │   ├── index.blade.php    # List Kelas
│       │   │   ├── create.blade.php   # Tambah Kelas
│       │   │   ├── edit.blade.php     # Edit Kelas
│       │   │   ├── show-barcode.blade.php  # Tampilkan Barcode
│       │   │   ├── print-all-barcode.blade.php
│       │   │   └── history-barcode.blade.php
│       │   ├── jadwal/
│       │   │   ├── index.blade.php
│       │   │   ├── create.blade.php
│       │   │   └── edit.blade.php
│       │   ├── monitoring/
│       │   │   └── index.blade.php
│       │   └── laporan/
│       │       └── index.blade.php
│       └── guru/
│           ├── dashboard.blade.php
│           ├── absensi/
│           │   ├── index.blade.php
│           │   └── create.blade.php
│           ├── jadwal/
│           │   └── index.blade.php
│           └── riwayat/
│               └── index.blade.php
├── routes/
│   ├── console.php
│   └── web.php           # Semua route web
├── scripts/
│   ├── check_db.php
│   ├── check_kelas.php
│   ├── run_migrate.php
│   └── test_app.php
├── storage/
│   ├── app/
│   ├── framework/
│   └── logs/
├── tests/
├── vendor/
├── .editorconfig
├── .env.example
├── artisan
├── composer.json
├── package.json
├── phpunit.xml
├── README.md
└── vite.config.js
```

---

## 3. Struktur Database (ERD)

### Tabel-tabel Utama:

#### 1. **users** (Authentication)
```php
- id
- name
- email
- password
- role (admin/guru)
- remember_token
- timestamps
```

#### 2. **gurus** (Data Guru)
```
php
- id
- user_id           # Foreign key ke users
- nip
- nama
-alamat
- no_telp
-timestamps
```

#### 3. **kelas** (Data Kelas)
```
php
- id
- nama_kelas
- tingkat
- tahun_ajaran
- barcode_type      # qrcode/barcode
- latitude          # Koordinat lokasi kelas
- longitude
-timestamps
```

#### 4. **jadwal_pelajarans** (Jadwal Mengajar)
```
php
- id
- guru_id           # Foreign key ke gurus
- kelas_id          # Foreign key ke kelas
- mata_pelajaran
- hari              # senin/selasa/rabu/kamis/jumat/sabtu
- jam_mulai         # Format: HH:MM
- jam_selesai
- timestamps
```

#### 5. **absensis** (Riwayat Absensi)
```
php
- id
- guru_id           # Foreign key ke gurus
- jadwal_pelajaran_id
- kelas_id
- tanggal
- jam_masuk
- jam_keluar
- latitude          # Lokasi saat absen
- longitude
- jarak_dari_sekolah
- status            # hadir/terlambat/izin/alpa
- barcode_scan      # Apakah scan barcode
- keterangan
- timestamps
```

#### 6. **setting_lokasis** (Konfigurasi Lokasi Sekolah)
```
php
- id
- nama_sekolah
- latitude
- longitude
- radius_terizinkan  # Radius kehadiran (meter)
- timestamps
```

#### 7. **barcode_histories** (Riwayat Scan Barcode)
```
php
- id
- kelas_id
- kode_barcode
- waktu_scan
- timestamps
```

---

## 4. Fitur-fitur Utama

### A. Fitur Admin

| Fitur | Deskripsi | Route |
|-------|-----------|-------|
| Dashboard Monitoring | Lihat statistik kehadiran guru | `/admin/dashboard` |
| Kelola Guru | CRUD data guru | `/admin/guru` |
| Kelola Kelas | CRUD data kelas + generate barcode | `/admin/kelas` |
| Tampilkan Barcode | QR Code/Barcode per kelas | `/admin/kelas/{kelas}/barcode` |
| Print Semua Barcode | Cetak semua barcode kelas | `/admin/kelas-print-all` |
| Riwayat Barcode | Lihat riwayat scan barcode | `/admin/kelas/{kelas}/history` |
| Kelola Jadwal | CRUD jadwal pelajaran | `/admin/jadwal` |
| Monitoring | Pantau kehadiran real-time | `/admin/monitoring` |
| Laporan | Generate laporan kehadiran | `/admin/laporan` |

### B. Fitur Guru

| Fitur | Deskripsi | Route |
|-------|-----------|-------|
| Dashboard | Ringkasan kehadiran | `/guru/dashboard` |
| Absensi | Lakukan absensi harian | `/guru/absensi` |
| Lokasi Saat Ini | Get koordinat GPS guru | `/guru/absensi/lokasi` |
| Jadwal Mengajar | Lihat jadwal hari ini | `/guru/jadwal` |
| Riwayat Absensi | Lihat history absensi | `/guru/riwayat` |

---

## 5. Alur Kerja (Workflow)

### A. Alur Login
```
1. User akses /login
2. Masukkan email & password
3. Sistem cek role user:
   - Jika admin → redirect ke /admin/dashboard
   - Jika guru → redirect ke /guru/dashboard
```

### B. Alur Absensi Guru
```
1. Guru login ke sistem
2. Pilih menu Absensi
3. Sistem ambil lokasi GPS saat ini
4. Guru pilih jadwal pelajaran hari ini
5. Sistem hitung jarak dari sekolah (Haversine)
6. Jika dalam radius & waktu jadwal → Absensi berhasil
7. Data disimpan ke tabel absensis
```

### C. Alur Generate Barcode
```
1. Admin buat/edit kelas
2. Sistem generate kode unik (QR/Barcode)
3. Admin bisa print/tampilkan barcode
4. Guru scan barcode untuk konfirmasi kehadiran
```

---

## 6. Service & Logic Penting

### A. HaversineService (`app/Services/HaversineService.php`)
Menghitung jarak antara dua titik koordinat menggunakan formula Haversine.

```
php
namespace App\Services;

class HaversineService
{
    public function calculateDistance($lat1, $lon1, $lat2, $lon2);
}
```

### B. Middleware
- **IsAdmin**: Cek apakah user memiliki role 'admin'
- **IsGuru**: Cek apakah user memiliki role 'guru'

---

## 7. Cara Menjalankan Project

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL/SQLite

### Installation
```
bash
# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate

# Install NPM packages
npm install

# Build assets
npm run build

# Run server
php artisan serve
```

### Script Utility
```
bash
# Run migrations via script
php scripts/run_migrate.php

# Check database
php scripts/check_db.php

# Test application
php scripts/test_app.php
```

---

## 8. Route Structure (Summary)

```
GET  /login          -> AuthController@showLogin
POST /login          -> AuthController@login
POST /logout         -> AuthController@logout
GET  /               -> Redirect based on role

// Admin Routes (prefix: /admin)
GET  /admin/dashboard           -> MonitoringController@dashboard
GET/POST /admin/guru            -> GuruController@index/store
GET/POST /admin/guru/{guru}      -> GuruController@edit/update
DELETE /admin/guru/{guru}       -> GuruController@destroy
GET/POST /admin/kelas           -> KelasController@index/store
GET/POST /admin/kelas/{kelas}   -> KelasController@edit/update
DELETE /admin/kelas/{kelas}      -> KelasController@destroy
GET  /admin/kelas/{kelas}/barcode    -> KelasController@showBarcode
GET  /admin/kelas/{kelas}/history    -> KelasController@showHistory
GET  /admin/kelas-print-all     -> KelasController@printAll
GET/POST /admin/jadwal          -> JadwalPelajaranController@index/store
GET/POST /admin/jadwal/{jadwal} -> JadwalPelajaranController@edit/update
DELETE /admin/jadwal/{jadwal}   -> JadwalPelajaranController@destroy
GET  /admin/monitoring          -> MonitoringController@monitoring
GET  /admin/laporan             -> MonitoringController@laporan

// Guru Routes (prefix: /guru)
GET  /guru/dashboard            -> DashboardController@index
GET  /guru/absensi              -> AbsensiController@index
GET  /guru/absensi/create       -> AbsensiController@create
POST /guru/absensi              -> AbsensiController@store
GET  /guru/absensi/lokasi       -> AbsensiController@getLokasiSaat
GET  /guru/jadwal               -> JadwalController@index
GET  /guru/riwayat              -> RiwayatAbsensiController@index
```

---

## 9. Stack Teknologi

| Komponen | Teknologi |
|----------|-----------|
| Framework | Laravel 12 |
| PHP | 8.2+ |
| Database | MySQL/SQLite |
| Frontend | Blade + Bootstrap 5 |
| Build Tool | Vite |
| Barcode | Picqer/php-barcode-generator |
| Location | HTML5 Geolocation API |

---

## 10. Catatan Pengembangan

1. **Barcode Generation**: Menggunakan library `picqer/php-barcode-generator`
2. **Location Tracking**: Menggunakan HTML5 Geolocation API di sisi client
3. **Distance Calculation**: Haversine formula di server-side
4. **Authentication**: Laravel built-in auth dengan custom role
5. **Views**: Menggunakan Blade template engine

---

*Dokumentasi ini dibuat untuk membantu developer memahami struktur project KBM App.*
