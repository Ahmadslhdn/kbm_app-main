# Sistem Monitoring KBM Berbasis Website

**Dengan Metode Geofencing dan QR Code Menggunakan Algoritma Haversine**

Studi Kasus: SMK Negeri Kasomalang

---

## 📋 Deskripsi

Sistem web untuk monitoring kehadiran guru (KBM - Kegiatan Belajar Mengajar) dengan validasi ganda menggunakan QR Code dan GPS Geofencing. Sistem ini dirancang untuk menggantikan proses pencatatan manual yang tidak efisien.

### Fitur Utama:
- ✅ Dashboard monitoring real-time kehadiran guru
- ✅ Kelola data guru, kelas, dan jadwal pelajaran
- ✅ Koordinat kelas dengan geofencing (validasi jarak)
- ✅ Absensi menggunakan QR Code + GPS
- ✅ Perhitungan jarak akurat menggunakan Algoritma Haversine
- ✅ Laporan kehadiran dan riwayat absensi
- ✅ Master KBM (Capaian Pembelajaran, Prota, Prosem)
- ✅ Input Agenda KBM & Rekap Kehadiran Siswa

---

## 🛠️ Teknologi yang Digunakan

| Aspek | Tool |
|-------|------|
| **Framework** | Laravel 12 |
| **Language** | PHP 8.2+, JavaScript |
| **Database** | MySQL 8.0+ |
| **Frontend** | Bootstrap 5, Leaflet.js, jsQR |
| **Server** | Laragon, Apache |
| **IDE** | VS Code |

---

## 🚀 Quick Start

### 1. Clone/Setup Project
```bash
cd d:\laragon\www\kbm_app
composer install
```

### 2. Konfigurasi Environment
```bash
copy .env.example .env
php artisan key:generate
```

### 3. Setup Database
Buat database di MySQL:
```sql
CREATE DATABASE kbm_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Konfigurasi di `.env`:
```env
DB_DATABASE=kbm_app
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Jalankan Migrations & Seed
```bash
php artisan migrate
php artisan db:seed
```

### 5. Jalankan Server
```bash
php artisan serve
```

Akses: `http://localhost:8000`

---

## 🔐 Login Default

### Admin
- **Username:** admin
- **Password:** admin123

### Guru (contoh)
- **Username:** budi
- **Password:** guru123

---

## 📁 Struktur Project

```
kbm_app/
├── app/
│   ├── Models/              # Database models
│   │   ├── User.php
│   │   ├── Guru.php
│   │   ├── Kelas.php
│   │   ├── JadwalPelajaran.php
│   │   ├── Absensi.php
│   │   └── BarcodeHistory.php
│   ├── Services/            # Business logic
│   │   └── HaversineService.php (Algoritma Haversine)
│   └── Http/Controllers/
│       ├── Admin/           # Admin controllers
│       │   ├── GuruController.php
│       │   ├── KelasController.php
│       │   ├── JadwalPelajaranController.php
│       │   └── MonitoringController.php
│       └── Guru/            # Guru controllers
│           ├── AbsensiController.php
│           ├── DashboardController.php
│           ├── JadwalController.php
│           └── RiwayatAbsensiController.php
├── database/
│   ├── migrations/          # Database schema
│   └── seeders/            # Sample data
├── resources/views/
│   ├── layouts/            # Layout templates
│   ├── admin/              # Admin views
│   └── guru/               # Guru views
├── routes/
│   └── web.php             # Route definitions
├── DOKUMENTASI.md          # Dokumentasi lengkap
└── SETUP.md               # Panduan setup

```

---

## 📚 Dokumentasi Lengkap

Baca file lengkap untuk detail lebih mendalam:
- **[docs/SETUP.md](docs/SETUP.md)** - Panduan instalasi step-by-step
- **[docs/DOKUMENTASI.md](docs/DOKUMENTASI.md)** - Dokumentasi fitur, API, dan Algoritma Haversine
- **[docs/README.md](docs/README.md)** - Daftar lengkap semua dokumentasi

---

## 🧮 Algoritma Haversine

Sistem ini menggunakan **Algoritma Haversine** untuk menghitung jarak akurat antara GPS guru dengan lokasi sekolah.

**Formula:**
```
d = 2R × arcsin(√(sin²(Δφ/2) + cos(φ1)×cos(φ2)×sin²(Δλ/2)))

Dimana:
- φ = latitude (lintang) dalam radian
- λ = longitude (bujur) dalam radian
- R = radius bumi = 6.371 km
- d = jarak dalam km
```

**Implementasi:** [app/Services/HaversineService.php](app/Services/HaversineService.php)

---

## 📊 Database Schema

### Tabel Utama & Relasinya:
- **users**: Menyimpan data login (username, password, role 'admin'/'guru').
- **gurus**: Profil guru (NIP, nama), terhubung ke `users` (One-to-One).
- **kelas**: Data ruang kelas, lengkap dengan `latitude`, `longitude`, `radius`, dan `barcode` untuk Geofencing & QR Code.
- **jadwal_pelajarans**: Menghubungkan `gurus` dan `kelas` untuk membentuk jadwal KBM.
- **master_kbms**: Menyimpan standar kurikulum (Prota, Prosem, Capaian Pembelajaran).
- **absensis**: Mencatat setiap transaksi kehadiran guru (jam masuk/keluar, status, koordinat saat absen), terhubung ke `jadwal_pelajarans`.
- **agenda_kbms**: Mencatat laporan KBM setelah guru berhasil absen (materi, catatan, rekap jumlah siswa hadir/sakit/izin/alfa), terhubung ke `absensis` (One-to-One).

*Untuk detail lengkap setiap kolom, lihat file di folder: `database/migrations/`*

---

## 🔄 Alur Sistem

### Proses Absensi Guru:

```
1. Guru Login
   ↓
2. Pilih Jadwal Pelajaran
   ↓
3. Ambil Lokasi GPS
   ↓
4. Scan QR Code
   ↓
5. Validasi (Haversine + QR)
   ├─ ✅ Jarak ≤ radius + QR valid → HADIR/TERLAMBAT
   └─ ❌ Jarak > radius atau QR invalid → DITOLAK
   ↓
6. Simpan ke Database
```

---

## 🎯 Fitur Unggulan

### Untuk Admin:
1. **Dashboard** - Monitoring real-time kehadiran
2. **Kelola Guru** - CRUD data guru
3. **Kelola Kelas** - CRUD data kelas dengan koordinat GPS dan barcode
4. **Kelola Jadwal** - Atur jadwal pelajaran
5. **Kelola Master KBM** - Atur capaian pembelajaran
6. **Monitoring & Laporan** - Pantau KBM dan cetak PDF rekapitulasi kehadiran + materi

### Untuk Guru:
1. **Absensi** - Scan QR Code + GPS validation
2. **Jadwal** - Lihat jadwal mengajar
3. **Riwayat** - Tracking absensi pribadi
4. **Agenda & Rekap Siswa** - Laporan harian pelaksanaan materi dan jumlah kehadiran siswa

---

## 🧪 Testing

### Test Scenario 1: Absensi Sukses
1. Login sebagai guru
2. Ambil lokasi GPS (dalam radius sekolah)
3. Scan QR Code
4. Status: **HADIR**

### Test Scenario 2: Absensi Gagal (Lokasi Jauh)
1. Login sebagai guru
2. Ubah GPS ke lokasi jauh (outside radius)
3. Scan QR Code
4. Status: **DITOLAK** dengan pesan "Lokasi di luar area sekolah"

---

## 🐛 Troubleshooting

| Masalah | Solusi |
|---------|--------|
| Connection refused | Pastikan MySQL running |
| Class not found | `composer dump-autoload` |
| Port 8000 sudah dipakai | `php artisan serve --port=8080` |
| Database error | Cek `.env` DB_DATABASE, DB_USERNAME, DB_PASSWORD |
| GPS tidak terdeteksi | Pastikan HTTPS atau localhost, beri izin di browser |

Lihat [SETUP.md - Troubleshooting](SETUP.md#-troubleshooting) untuk detail lebih.

---

## 📝 Catatan Pengembangan

### Sudah Selesai ✅
- Database models & migrations
- CRUD controllers
- Authentication & authorization
- Views templates
- Haversine algorithm service
- Routes & API endpoints

### TODO 🔄
- [ ] Laravel Breeze/Jetstream untuk auth UI
- [ ] QR Code generator
- [ ] Export PDF/Excel report
- [ ] WebSocket real-time dashboard
- [ ] Mobile app / PWA
- [ ] Email notifications
- [ ] Unit tests

---

## 📞 Informasi Kontak

**Penulis Proposal:**
- Nama: Ahmad Solehudin
- NIM: 22552011326
- Program: Sarjana Teknik Informatika
- Institusi: Universitas Teknologi Bandung

**Studi Kasus:** SMK Negeri Kasomalang

---

## 📄 License

Proyek ini dibuat untuk keperluan akademik (Skripsi).

---

## 📖 Referensi

1. Proposal Skripsi: [Lihat proposal di sini]
2. Dokumentasi Laravel: https://laravel.com/docs
3. Haversine Formula: https://en.wikipedia.org/wiki/Haversine_formula
4. Leaflet.js: https://leafletjs.com/
5. Bootstrap 5: https://getbootstrap.com/

---

**Last Updated:** 26 Januari 2026

**Status:** Development Ready ✅
