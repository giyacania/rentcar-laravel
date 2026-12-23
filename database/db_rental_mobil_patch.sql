-- =============================================================================
-- RentCar (Sistem Rental Mobil) - SQL Patch & Minimal Seed (Idempoten)
-- Database: db_rental_mobil (MariaDB / MySQL)
-- Catatan: Tidak membuat tabel `log_anggota` (sisa typo dokumen lama).
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `db_rental_mobil`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `db_rental_mobil`;

-- -----------------------------------------------------------------------------
-- 1. Pastikan 4 Tabel Utama Ada (tanpa mengubah tabel yang sudah ada)
-- -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `pelanggan` (
    `pelanggan_id` INT(10) NOT NULL AUTO_INCREMENT,
    `nama_pelanggan` VARCHAR(100) NOT NULL,
    `nik` VARCHAR(20) NOT NULL,
    `no_hp` VARCHAR(15) NOT NULL,
    `alamat` VARCHAR(150) NOT NULL,
    PRIMARY KEY (`pelanggan_id`),
    UNIQUE KEY `uq_pelanggan_nik` (`nik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `mobil` (
    `mobil_id` INT(10) NOT NULL AUTO_INCREMENT,
    `plat_nomor` VARCHAR(15) NOT NULL,
    `merk` VARCHAR(50) NOT NULL,
    `model` VARCHAR(50) NOT NULL,
    `tahun` INT(4) NOT NULL,
    `harga_sewa` INT(11) NOT NULL,
    `status` VARCHAR(20) NOT NULL DEFAULT 'Tersedia',
    PRIMARY KEY (`mobil_id`),
    UNIQUE KEY `uq_mobil_plat_nomor` (`plat_nomor`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `petugas` (
    `petugas_id` INT(10) NOT NULL AUTO_INCREMENT,
    `nama_petugas` VARCHAR(100) NOT NULL,
    `jabatan` VARCHAR(50) NOT NULL,
    `no_hp` VARCHAR(15) NOT NULL,
    PRIMARY KEY (`petugas_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `transaksi_sewa` (
    `sewa_id` INT(10) NOT NULL AUTO_INCREMENT,
    `pelanggan_id` INT(10) NOT NULL,
    `mobil_id` INT(10) NOT NULL,
    `petugas_id` INT(10) NOT NULL,
    `tgl_sewa` DATE NOT NULL,
    `tgl_kembali` DATE NOT NULL,
    `lama_sewa` INT(5) NOT NULL,
    `total_bayar` INT(11) NOT NULL,
    PRIMARY KEY (`sewa_id`),
    KEY `idx_transaksi_pelanggan` (`pelanggan_id`),
    KEY `idx_transaksi_mobil` (`mobil_id`),
    KEY `idx_transaksi_petugas` (`petugas_id`),
    CONSTRAINT `fk_transaksi_pelanggan`
        FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`pelanggan_id`)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `fk_transaksi_mobil`
        FOREIGN KEY (`mobil_id`) REFERENCES `mobil` (`mobil_id`)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `fk_transaksi_petugas`
        FOREIGN KEY (`petugas_id`) REFERENCES `petugas` (`petugas_id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 2. User-Defined Function: HitungBiayaSewa(p_mobil_id, p_lama_sewa)
-- Menggunakan COALESCE(MAX(...), 0) agar aman jika mobil_id tidak ada / NULL.
-- -----------------------------------------------------------------------------

DROP FUNCTION IF EXISTS `HitungBiayaSewa`;

DELIMITER //
CREATE FUNCTION `HitungBiayaSewa`(p_mobil_id INT, p_lama_sewa INT)
RETURNS INT
READS SQL DATA
BEGIN
    DECLARE v_tarif_harian INT DEFAULT 0;
    DECLARE v_lama_sewa INT DEFAULT 0;

    SELECT COALESCE(MAX(`harga_sewa`), 0)
    INTO v_tarif_harian
    FROM `mobil`
    WHERE `mobil_id` = p_mobil_id;

    SET v_tarif_harian = COALESCE(v_tarif_harian, 0);
    SET v_lama_sewa = GREATEST(COALESCE(p_lama_sewa, 0), 0);

    RETURN v_tarif_harian * v_lama_sewa;
END //
DELIMITER ;

-- -----------------------------------------------------------------------------
-- 3. Trigger Otomatis Status Mobil
-- -----------------------------------------------------------------------------

DROP TRIGGER IF EXISTS `update_status_mobil_disewa`;

DELIMITER //
CREATE TRIGGER `update_status_mobil_disewa`
AFTER INSERT ON `transaksi_sewa`
FOR EACH ROW
BEGIN
    UPDATE `mobil`
    SET `status` = 'Disewa'
    WHERE `mobil_id` = NEW.`mobil_id`;
END //
DELIMITER ;

DROP TRIGGER IF EXISTS `restore_status_mobil_hapus`;

DELIMITER //
CREATE TRIGGER `restore_status_mobil_hapus`
AFTER DELETE ON `transaksi_sewa`
FOR EACH ROW
BEGIN
    UPDATE `mobil`
    SET `status` = 'Tersedia'
    WHERE `mobil_id` = OLD.`mobil_id`;
END //
DELIMITER ;

-- -----------------------------------------------------------------------------
-- 4. Contoh Data Minimal (HANYA diisi jika tabel masih kosong)
-- Aman dijalankan ulang; tidak menimpa atau merusak data existing.
-- -----------------------------------------------------------------------------

INSERT INTO `pelanggan` (`nama_pelanggan`, `nik`, `no_hp`, `alamat`)
SELECT 'Budi Santoso', '3277010101990001', '081234567890', 'Jl. Sudirman No. 12, Cimahi'
WHERE NOT EXISTS (SELECT 1 FROM `pelanggan`);

INSERT INTO `pelanggan` (`nama_pelanggan`, `nik`, `no_hp`, `alamat`)
SELECT 'Siti Rahmawati', '3277010202980002', '081298765432', 'Jl. Braga No. 45, Bandung'
WHERE (SELECT COUNT(*) FROM `pelanggan`) = 1
  AND NOT EXISTS (SELECT 1 FROM `pelanggan` WHERE `nik` = '3277010202980002');

INSERT INTO `pelanggan` (`nama_pelanggan`, `nik`, `no_hp`, `alamat`)
SELECT 'Andi Pratama', '3277010303970003', '081355551234', 'Jl. Gatot Subroto No. 88, Bandung'
WHERE (SELECT COUNT(*) FROM `pelanggan`) = 2
  AND NOT EXISTS (SELECT 1 FROM `pelanggan` WHERE `nik` = '3277010303970003');

INSERT INTO `mobil` (`plat_nomor`, `merk`, `model`, `tahun`, `harga_sewa`, `status`)
SELECT 'D 1234 ABC', 'Toyota', 'Avanza', 2022, 350000, 'Tersedia'
WHERE NOT EXISTS (SELECT 1 FROM `mobil`);

INSERT INTO `mobil` (`plat_nomor`, `merk`, `model`, `tahun`, `harga_sewa`, `status`)
SELECT 'D 5678 DEF', 'Honda', 'Brio', 2023, 300000, 'Tersedia'
WHERE (SELECT COUNT(*) FROM `mobil`) = 1
  AND NOT EXISTS (SELECT 1 FROM `mobil` WHERE `plat_nomor` = 'D 5678 DEF');

INSERT INTO `mobil` (`plat_nomor`, `merk`, `model`, `tahun`, `harga_sewa`, `status`)
SELECT 'D 9012 GHI', 'Mitsubishi', 'Xpander', 2023, 450000, 'Tersedia'
WHERE (SELECT COUNT(*) FROM `mobil`) = 2
  AND NOT EXISTS (SELECT 1 FROM `mobil` WHERE `plat_nomor` = 'D 9012 GHI');

INSERT INTO `mobil` (`plat_nomor`, `merk`, `model`, `tahun`, `harga_sewa`, `status`)
SELECT 'D 3456 JKL', 'Daihatsu', 'Terios', 2021, 400000, 'Tersedia'
WHERE (SELECT COUNT(*) FROM `mobil`) = 3
  AND NOT EXISTS (SELECT 1 FROM `mobil` WHERE `plat_nomor` = 'D 3456 JKL');

INSERT INTO `petugas` (`nama_petugas`, `jabatan`, `no_hp`)
SELECT 'Rina Wijaya', 'Admin', '085711112222'
WHERE NOT EXISTS (SELECT 1 FROM `petugas`);

INSERT INTO `petugas` (`nama_petugas`, `jabatan`, `no_hp`)
SELECT 'Dedi Kurniawan', 'Operator', '085733334444'
WHERE (SELECT COUNT(*) FROM `petugas`) = 1
  AND NOT EXISTS (SELECT 1 FROM `petugas` WHERE `nama_petugas` = 'Dedi Kurniawan');

-- Seed 1 transaksi hanya jika transaksi_sewa kosong DAN data sample baru di atas tersedia
-- (Trigger update_status_mobil_disewa akan otomatis mengubah status mobil tersebut menjadi 'Disewa')
INSERT INTO `transaksi_sewa` (`pelanggan_id`, `mobil_id`, `petugas_id`, `tgl_sewa`, `tgl_kembali`, `lama_sewa`, `total_bayar`)
SELECT
    p.`pelanggan_id`,
    m.`mobil_id`,
    pt.`petugas_id`,
    '2026-12-20',
    '2026-12-22',
    2,
    HitungBiayaSewa(m.`mobil_id`, 2)
FROM `pelanggan` p
JOIN `mobil` m ON m.`plat_nomor` = 'D 9012 GHI'
JOIN `petugas` pt ON pt.`nama_petugas` = 'Rina Wijaya'
WHERE p.`nik` = '3277010101990001'
  AND NOT EXISTS (SELECT 1 FROM `transaksi_sewa`)
LIMIT 1;

-- -----------------------------------------------------------------------------
-- 5. Tabel Autentikasi (`users`) & Akun Demo (Admin & Customer)
-- Aman dijalankan ulang; tidak mengubah 4 tabel utama yang sudah ada.
-- Password akun demo: password (bcrypt)
-- -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` VARCHAR(20) NOT NULL DEFAULT 'customer',
    `pelanggan_id` INT(10) NULL,
    `remember_token` VARCHAR(100) NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`),
    KEY `idx_users_pelanggan` (`pelanggan_id`),
    CONSTRAINT `fk_users_pelanggan`
        FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`pelanggan_id`)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`name`, `email`, `password`, `role`, `pelanggan_id`)
SELECT
    'Administrator RentCar',
    'admin@rentcar.test',
    '$2y$10$zn.r2EE5em8P.PPporFVOey.pzH1cdiqAyE8TaOOg6.FapNUjPqse',
    'admin',
    NULL
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `email` = 'admin@rentcar.test');

INSERT INTO `users` (`name`, `email`, `password`, `role`, `pelanggan_id`)
SELECT
    'Budi Santoso',
    'customer@rentcar.test',
    '$2y$10$zn.r2EE5em8P.PPporFVOey.pzH1cdiqAyE8TaOOg6.FapNUjPqse',
    'customer',
    (SELECT MIN(`pelanggan_id`) FROM `pelanggan`)
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `email` = 'customer@rentcar.test');

-- -----------------------------------------------------------------------------
-- 6. Query Pengujian Manual (Opsional - jalankan di phpMyAdmin / MySQL CLI)
-- -----------------------------------------------------------------------------
-- SHOW FUNCTION STATUS WHERE Db = 'db_rental_mobil';
-- SHOW TRIGGERS FROM `db_rental_mobil`;
-- SELECT HitungBiayaSewa(1, 3) AS biaya_3_hari;
-- SELECT HitungBiayaSewa(999999, 3) AS uji_mobil_tidak_ada;
-- SELECT HitungBiayaSewa(NULL, 3) AS uji_null;
-- SELECT id, name, email, role, pelanggan_id FROM `users`;
