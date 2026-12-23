# RentCar — Sistem Rental Mobil (Laravel + MariaDB)

Aplikasi manajemen rental mobil **RentCar** untuk Tugas Akhir / Praktikum Basis Data. Proyek ini terhubung langsung ke database existing **`db_rental_mobil`** (4 tabel utama tanpa tabel `log_anggota`, ditambah tabel `users` untuk autentikasi multi-role), menggunakan **User-Defined Function** `HitungBiayaSewa()` dan **Trigger** otomatis status mobil.

---

## Fitur Utama

- **Katalog Publik (`/`)**: Landing page berisi daftar armada lengkap dengan pencarian, filter status (`Tersedia`/`Disewa`), ringkasan jumlah unit, dan tombol aksi langsung.
- **Autentikasi & Multi-Role (`admin` & `customer`)**:
  - **Registrasi Customer (`/register`)**: Membuat baris `pelanggan` baru dan akun `users` sekaligus di dalam `DB::transaction()`.
  - **Login (`/login`)**: Validasi kredensial bcrypt + tombol **Akun Demo 1-klik** (`Customer` & `Admin`).
  - **Logout (`POST /logout`)**: Menghapus sesi dan mengembalikan ke katalog publik.
  - **Middleware `EnsureUserIsAdmin`**: Memastikan halaman manajemen (`/dashboard`, `/pelanggan`, `/mobil`, `/petugas`, `/transaksi-sewa`) hanya dapat diakses oleh role `admin`.
- **Portal Customer (`Sewa Saya`)**:
  - Melihat ringkasan & riwayat sewa milik sendiri (`/sewa-saya`).
  - Memesan mobil yang tersedia (`/sewa-saya/create`) dengan estimasi biaya live dan perhitungan resmi via `HitungBiayaSewa()`.
  - Melihat & mencetak nota transaksi (`/sewa-saya/{id}`).
- **Dashboard Admin (`/dashboard`)**: 4 kartu statistik utama, total pendapatan (`SUM`), rata-rata transaksi (`AVG`), komposisi status armada, riwayat transaksi terbaru (`INNER JOIN` 4 tabel), dan daftar mobil yang belum pernah disewa (`LEFT JOIN`).
- **CRUD Master & Transaksi Sewa (Admin)**:
  - CRUD Pelanggan (`UNIQUE` `nik`), Mobil (`UNIQUE` `plat_nomor`), dan Petugas dengan validasi Bahasa Indonesia.
  - Pencegahan *double booking* (`lockForUpdate()` di dalam `DB::transaction()`).
  - Trigger `update_status_mobil_disewa` mengubah status mobil menjadi `Disewa` saat transaksi disimpan.
  - Aksi **Selesai** (`POST /transaksi-sewa/{id}/selesai`) & **Hapus** mengembalikan status mobil menjadi `Tersedia`.

---

## Akun Demo

Setelah mengimpor `database/db_rental_mobil_patch.sql`, tersedia 2 akun demo siap pakai:

| Role | Email | Password | Arah Login |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@rentcar.test` | `password` | `/dashboard` |
| **Customer** | `customer@rentcar.test` | `password` | `/sewa-saya` |

*(Di halaman `/login` tersedia tombol 1-klik untuk kedua akun demo tersebut.)*

---

## Struktur File Penting

- `database/db_rental_mobil_patch.sql` — SQL patch idempoten (4 tabel utama, Function `HitungBiayaSewa`, Trigger status mobil, seed minimal, tabel `users`, dan 2 akun demo).
- `app/Models/` — `User.php` (role & relasi `pelanggan`), `Pelanggan.php`, `Mobil.php`, `Petugas.php`, `TransaksiSewa.php`.
- `app/Http/Middleware/EnsureUserIsAdmin.php` — Middleware pembatasan akses admin.
- `app/Http/Controllers/` — `AuthController.php`, `CustomerPortalController.php`, `DashboardController.php`, `PelangganController.php`, `MobilController.php`, `PetugasController.php`, `TransaksiSewaController.php`.
- `routes/web.php` — Pembagian route publik, `guest`, `auth`, dan `auth,admin`.
- `resources/views/` — Layout `layouts/guest.blade.php` & `layouts/app.blade.php` beserta view `katalog`, `auth`, `customer`, `dashboard`, `pelanggan`, `mobil`, `petugas`, dan `transaksi_sewa`.

---

## Cara Menjalankan di Windows

Pastikan **MySQL/MariaDB di XAMPP** sudah aktif.

### 1. Import Patch SQL ke `db_rental_mobil`

Di PowerShell VS Code:
```powershell
Get-Content database\db_rental_mobil_patch.sql | & "C:\xampp\mysql\bin\mysql.exe" -u root
```

Di Command Prompt (CMD):
```cmd
C:\xampp\mysql\bin\mysql.exe -u root < database\db_rental_mobil_patch.sql
```

*(Atau lewat **phpMyAdmin → Import** pilih file `database\db_rental_mobil_patch.sql`.)*

### 2. Setup Fresh (Khusus Laptop Baru / Clone dari GitHub)

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Pastikan konfigurasi database di `.env`:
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

### 3. Verifikasi Routes & Jalankan Server

```powershell
php artisan route:list --except-vendor
php artisan serve
```

Buka browser di: **http://127.0.0.1:8000**

---

## Daftar Route Utama

| Method | URI | Middleware | Keterangan |
| :--- | :--- | :--- | :--- |
| GET | `/` | publik | Katalog mobil (Landing Page) |
| GET / POST | `/login` | `guest` | Halaman & proses login |
| GET / POST | `/register` | `guest` | Halaman & proses registrasi customer |
| POST | `/logout` | `auth` | Keluar dari akun |
| GET | `/sewa-saya` | `auth` | Riwayat sewa milik customer |
| GET / POST | `/sewa-saya/create`, `/sewa-saya` | `auth` | Form & simpan pemesanan sewa customer |
| GET | `/sewa-saya/{id}` | `auth` | Nota / detail sewa customer |
| GET | `/dashboard` | `auth`, `admin` | Dashboard ringkasan & rekap JOIN/agregasi |
| Resource | `/pelanggan` | `auth`, `admin` | CRUD Pelanggan |
| Resource | `/mobil` | `auth`, `admin` | CRUD Mobil |
| Resource | `/petugas` | `auth`, `admin` | CRUD Petugas |
| Resource | `/transaksi-sewa` | `auth`, `admin` | CRUD Transaksi Sewa + Nota |
| POST | `/transaksi-sewa/{id}/selesai` | `auth`, `admin` | Tandai selesai & mobil kembali `Tersedia` |
