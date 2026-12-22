# RentCar — Sistem Rental Mobil (Laravel + MariaDB)

Aplikasi manajemen rental mobil **RentCar** untuk Tugas Akhir / Modul 7 Praktikum Basis Data. Proyek ini terhubung langsung ke database existing **`db_rental_mobil`** (4 tabel utama tanpa tabel `log_anggota`), menggunakan **User-Defined Function** `HitungBiayaSewa()` dan **Trigger** otomatis status mobil.

---

## Fitur Utama

- **Dashboard**: 4 kartu statistik utama (Total Pelanggan, Total Mobil, Total Petugas, Total Transaksi), total pendapatan (`SUM`), rata-rata transaksi (`AVG`), komposisi status armada, riwayat transaksi terbaru (`INNER JOIN` 4 tabel), dan daftar mobil yang belum pernah disewa (`LEFT JOIN`).
- **CRUD Pelanggan**: Validasi `UNIQUE` pada `nik` dengan pesan Bahasa Indonesia + pencarian + proteksi hapus jika sudah memiliki transaksi.
- **CRUD Mobil**: Validasi `UNIQUE` pada `plat_nomor`, format Rupiah, filter status (`Tersedia` / `Disewa`), pencarian + proteksi hapus jika sudah memiliki transaksi.
- **CRUD Petugas**: Pengelolaan admin/operator + pencarian + proteksi hapus jika sudah tercatat di transaksi.
- **Transaksi Sewa**:
  - Prioritas daftar mobil `Tersedia` & pencegahan *double booking* (UI + `lockForUpdate()` di dalam `DB::transaction()`).
  - Validasi `tgl_kembali >= tgl_sewa` (durasi minimal 1 hari).
  - Perhitungan total bayar melalui MariaDB Function `SELECT HitungBiayaSewa(?, ?) AS total`.
  - Trigger `update_status_mobil_disewa` mengubah status mobil menjadi `Disewa` saat transaksi baru disimpan.
  - Aksi **Selesai** (`POST /transaksi-sewa/{id}/selesai`) dan **Hapus** mengembalikan status mobil menjadi `Tersedia` dalam `DB::transaction()`.
  - Halaman **Nota / Detail Transaksi** siap cetak (`window.print()`).

---

## Struktur File Penting

- `database/db_rental_mobil_patch.sql` — SQL patch idempoten (tabel jika belum ada, Function `HitungBiayaSewa`, Trigger `update_status_mobil_disewa` & `restore_status_mobil_hapus`, serta seed minimal aman).
- `app/Models/` — `Pelanggan.php`, `Mobil.php`, `Petugas.php`, `TransaksiSewa.php`.
- `app/Http/Controllers/` — `DashboardController.php`, `PelangganController.php`, `MobilController.php`, `PetugasController.php`, `TransaksiSewaController.php`.
- `routes/web.php` — Route dashboard, resource CRUD, dan aksi `POST /transaksi-sewa/{id}/selesai`.
- `resources/views/` — Layout `layouts/app.blade.php` + halaman Dashboard, Pelanggan, Mobil, Petugas, dan Transaksi Sewa.

---

## Cara Menjalankan di Windows CMD

Pastikan **XAMPP (Apache & MySQL/MariaDB)** sudah aktif sebelum menjalankan perintah di bawah ini.

### 1. Masuk ke folder proyek & install dependency

```cmd
cd /d "d:\SEMESTER 3\Prak.Basis Data\Tugas Kelompok"
composer install
```

### 2. Siapkan file `.env` & Application Key

> Catatan: Pada repo ini `.env` sudah diarahkan ke `db_rental_mobil` dengan `SESSION_DRIVER=file` dan `CACHE_STORE=file` agar tidak memerlukan tabel tambahan (`sessions`/`cache`) di `db_rental_mobil`. Jika melakukan fresh setup dari `.env.example`:

```cmd
copy .env.example .env
php artisan key:generate
```

Pastikan isi bagian database di `.env`:

```env
APP_NAME=RentCar
APP_LOCALE=id
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_rental_mobil
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

### 3. Import Patch SQL ke MariaDB / MySQL (`db_rental_mobil`)

**Melalui Windows CMD (XAMPP):**

```cmd
C:\xampp\mysql\bin\mysql.exe -u root < database\db_rental_mobil_patch.sql
```

*(Jika MySQL memakai password, tambahkan `-p` setelah `-u root`.)*

**Alternatif via phpMyAdmin:**
1. Buka `http://localhost/phpmyadmin`.
2. Pilih database `db_rental_mobil` (atau langsung tab **Import**).
3. Pilih file `database\db_rental_mobil_patch.sql` lalu klik **Go / Import**.

### 4. Verifikasi Routes & Jalankan Server

```cmd
php artisan route:list
php artisan serve
```

Buka browser di: **http://127.0.0.1:8000**

---

## Verifikasi Function & Trigger di Database (Opsional)

```sql
USE db_rental_mobil;
SHOW FUNCTION STATUS WHERE Db = 'db_rental_mobil';
SHOW TRIGGERS FROM db_rental_mobil;
SELECT HitungBiayaSewa(1, 3) AS biaya_3_hari;
SELECT HitungBiayaSewa(999999, 3) AS uji_mobil_tidak_ada;
SELECT HitungBiayaSewa(NULL, 3) AS uji_null;
```

Hasil uji untuk `mobil_id` tidak ada atau `NULL` akan mengembalikan `0` (tidak error/NULL) berkat `COALESCE`.

---

## Daftar Route Utama

| Method | URI | Nama Route | Keterangan |
| :--- | :--- | :--- | :--- |
| GET | `/` | - | Redirect ke `/dashboard` |
| GET | `/dashboard` | `dashboard` | Ringkasan statistik, JOIN 4 tabel, LEFT JOIN mobil |
| Resource | `/pelanggan` | `pelanggan.*` | CRUD Pelanggan |
| Resource | `/mobil` | `mobil.*` | CRUD Mobil |
| Resource | `/petugas` | `petugas.*` | CRUD Petugas |
| Resource | `/transaksi-sewa` | `transaksi-sewa.*` | CRUD Transaksi Sewa + Nota (`show`) |
| POST | `/transaksi-sewa/{id}/selesai` | `transaksi-sewa.selesai` | Menandai transaksi selesai & mobil kembali `Tersedia` |
