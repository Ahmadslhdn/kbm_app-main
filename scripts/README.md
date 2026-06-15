# Scripts Helper

Folder ini berisi script-script helper untuk development dan debugging.

## 📋 Daftar Script

### PHP Scripts

#### 1. `check_db.php`
Script untuk mengecek koneksi database tanpa bootstrap Laravel penuh.

**Usage:**
```bash
php scripts/check_db.php
```

**Fungsi:**
- Cek koneksi database MySQL
- Verifikasi apakah tabel `kelas` sudah ada
- Menampilkan struktur kolom tabel `kelas`

---

#### 2. `check_kelas.php`
Script untuk mengecek data kelas menggunakan Laravel models.

**Usage:**
```bash
php scripts/check_kelas.php
```

**Fungsi:**
- Menampilkan semua data kelas
- Menampilkan barcode setiap kelas

---

#### 3. `run_migrate.php`
Script untuk menjalankan Laravel migrations via PHP (tanpa artisan).

**Usage:**
```bash
php scripts/run_migrate.php
```

**Fungsi:**
- Menjalankan semua pending migrations
- Berguna jika `php artisan migrate` tidak bisa dijalankan

---

#### 4. `test_app.php`
Script untuk test bootstrap aplikasi Laravel dan koneksi database.

**Usage:**
```bash
php scripts/test_app.php
```

**Fungsi:**
- Test bootstrap Laravel application
- Test koneksi database
- Cek struktur tabel `kelas`
- Menjalankan migrations jika diperlukan

---

### Windows Batch Scripts (.bat)

#### 5. `check_migration.bat`
Windows batch script untuk cek status migration.

**Usage:**
```bash
scripts\check_migration.bat
```

atau double-click file di Windows Explorer.

**Fungsi:**
- Menampilkan status semua migrations
- Cek apakah ada pending migrations

---

#### 6. `run_migration.bat`
Windows batch script untuk menjalankan migrations.

**Usage:**
```bash
scripts\run_migration.bat
```

atau double-click file di Windows Explorer.

**Fungsi:**
- Menjalankan semua pending migrations
- Pause setelah selesai (untuk melihat hasil)

---

#### 7. `test_app.bat`
Windows batch script untuk test aplikasi.

**Usage:**
```bash
scripts\test_app.bat
```

atau double-click file di Windows Explorer.

**Fungsi:**
- Menjalankan `test_app.php`
- Pause setelah selesai

---

## ⚠️ Catatan

- Script-script ini hanya untuk **development/debugging**
- Jangan gunakan di production
- Pastikan file `.env` sudah dikonfigurasi dengan benar
- Script ini menggunakan path relatif dari folder `scripts/`
- Batch scripts (.bat) hanya untuk Windows

---

## 📁 File Lain di Folder Scripts

- `dump_edit_page.php` - Helper untuk dump halaman edit
- `fetch_with_login.php` - Helper untuk fetch dengan login
- `test_edit_delete.php` - Helper untuk test edit/delete
- `disabled/` - Folder untuk script yang sudah tidak digunakan

---

**Last Updated:** 2026-02-02
