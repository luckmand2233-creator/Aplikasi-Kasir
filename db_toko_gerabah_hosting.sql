-- Impor lengkap untuk EthioDeploy MySQL: skema aplikasi saat ini + data lama.
-- Gunakan pada database kosong. Jika database berisi data penting, buat backup
-- terlebih dahulu; tabel lama tidak diubah oleh CREATE TABLE IF NOT EXISTS.

SET NAMES utf8mb4;
START TRANSACTION;

CREATE TABLE IF NOT EXISTS `user` (
    `id_user` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama` VARCHAR(100) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` VARCHAR(50) NOT NULL,
    `login_session_key` VARCHAR(255) DEFAULT NULL,
    `password_reset_key` VARCHAR(255) DEFAULT NULL,
    `password_expire_date` DATETIME DEFAULT NULL,
    `no_telepon` VARCHAR(30) DEFAULT NULL,
    `alamat` TEXT DEFAULT NULL,
    PRIMARY KEY (`id_user`),
    UNIQUE KEY `uq_user_nama` (`nama`),
    UNIQUE KEY `uq_user_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `kategori` (
    `id_kategori` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama_kategori` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`id_kategori`),
    UNIQUE KEY `uq_kategori_nama` (`nama_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `barang` (
    `id_barang` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_kategori` INT UNSIGNED DEFAULT NULL,
    `nama_barang` VARCHAR(150) NOT NULL,
    `harga_barang` DECIMAL(12,2) NOT NULL,
    `stok` INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`id_barang`),
    KEY `idx_barang_nama` (`nama_barang`),
    KEY `idx_barang_kategori` (`id_kategori`),
    CONSTRAINT `fk_barang_kategori`
        FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pelanggan` (
    `id_pelanggan` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama_pelanggan` VARCHAR(150) NOT NULL,
    PRIMARY KEY (`id_pelanggan`),
    KEY `idx_pelanggan_nama` (`nama_pelanggan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pelanggan_akun` (
    `id_user` INT UNSIGNED NOT NULL,
    `id_pelanggan` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id_user`),
    UNIQUE KEY `uq_pelanggan_akun_pelanggan` (`id_pelanggan`),
    CONSTRAINT `fk_pelanggan_akun_user`
        FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_pelanggan_akun_pelanggan`
        FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `transaksi` (
    `id_transaksi` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_pelanggan` INT UNSIGNED NOT NULL,
    `tanggal` DATE NOT NULL,
    `status` ENUM('diproses', 'siap_diambil', 'selesai') NOT NULL DEFAULT 'diproses',
    `sumber` ENUM('kasir', 'pelanggan') NOT NULL DEFAULT 'kasir',
    PRIMARY KEY (`id_transaksi`),
    KEY `idx_transaksi_pelanggan` (`id_pelanggan`),
    CONSTRAINT `fk_transaksi_pelanggan`
        FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `transaksi_detail` (
    `id_detail` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_transaksi` INT UNSIGNED DEFAULT NULL,
    `id_barang` INT UNSIGNED NOT NULL,
    `jumlah` INT UNSIGNED NOT NULL,
    `harga_satuan` DECIMAL(12,2) NOT NULL,
    PRIMARY KEY (`id_detail`),
    KEY `idx_detail_transaksi` (`id_transaksi`),
    KEY `idx_detail_barang` (`id_barang`),
    CONSTRAINT `fk_detail_transaksi`
        FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_detail_barang`
        FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `log_stok` (
    `id_log_stok` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_barang` INT UNSIGNED NOT NULL,
    `id_user` INT UNSIGNED DEFAULT NULL,
    `jenis` ENUM('masuk', 'keluar', 'penyesuaian') NOT NULL,
    `jumlah` INT UNSIGNED NOT NULL,
    `stok_sebelum` INT UNSIGNED NOT NULL,
    `stok_sesudah` INT UNSIGNED NOT NULL,
    `keterangan` VARCHAR(255) NOT NULL DEFAULT '',
    `tanggal` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_log_stok`),
    KEY `idx_log_stok_barang_tanggal` (`id_barang`, `tanggal`),
    CONSTRAINT `fk_log_stok_barang`
        FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `fk_log_stok_user`
        FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `notifikasi` (
    `id_notifikasi` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_user` INT UNSIGNED NOT NULL,
    `jenis` ENUM('pesanan', 'promo', 'keluhan') NOT NULL,
    `judul` VARCHAR(120) NOT NULL,
    `pesan` VARCHAR(1000) NOT NULL,
    `url` VARCHAR(255) DEFAULT NULL,
    `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `dibaca_pada` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id_notifikasi`),
    KEY `idx_notifikasi_user_date` (`id_user`, `dibuat_pada`),
    CONSTRAINT `fk_notifikasi_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `keluhan` (
    `id_keluhan` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_user` INT UNSIGNED NOT NULL,
    `id_transaksi` INT UNSIGNED DEFAULT NULL,
    `jenis` ENUM('koreksi', 'komplain') NOT NULL,
    `pesan` TEXT NOT NULL,
    `status` ENUM('baru', 'ditinjau', 'selesai') NOT NULL DEFAULT 'baru',
    `tanggapan` TEXT DEFAULT NULL,
    `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `diperbarui_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_keluhan`),
    KEY `idx_keluhan_user_date` (`id_user`, `dibuat_pada`),
    KEY `idx_keluhan_transaksi` (`id_transaksi`),
    CONSTRAINT `fk_keluhan_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_keluhan_transaksi` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dump lama tidak memiliki data kategori. Semua barang lama dimasukkan ke Umum.
INSERT IGNORE INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES (1, 'Umum');

INSERT INTO `user` (`id_user`, `nama`, `email`, `password`, `role`) VALUES
(1, 'kasir', 'kasir@gmail.com', '$2y$10$h8XK/I6m2w6jjzePdPnDyevf/lD6p7oZG1nMPQVru47Y56wmQqPN.', 'Karyawan'),
(2, 'Gudang', 'Gudang@gmail.com', '$2y$10$9GvTu4VeSnfhIWW1SJSk4Oe9TWXNzc/z/irJAR/uOBqpd56do8GK6', 'Operasional');

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`) VALUES
(1, 'sheva'),
(2, 'rasyad');

-- Stok tidak tersedia di dump lama, sehingga diinisialisasi 0.
INSERT INTO `barang` (`id_barang`, `id_kategori`, `nama_barang`, `harga_barang`, `stok`) VALUES
(1, 1, 'Sapu', 15000.00, 0),
(2, 1, 'Pel', 20000.00, 0),
(3, 1, 'Ember', 17000.00, 0),
(4, 1, 'Gayung', 10000.00, 0);

INSERT INTO `transaksi` (`id_transaksi`, `id_pelanggan`, `tanggal`) VALUES
(1, 1, '2026-11-25'),
(2, 1, '2026-11-25'),
(3, 2, '2026-11-25');

-- Seeded historical transactions are already completed.
UPDATE `transaksi` SET `status` = 'selesai';

-- Harga satuan historis diambil dari harga barang yang tersedia di dump lama.
INSERT INTO `transaksi_detail` (`id_detail`, `id_transaksi`, `id_barang`, `jumlah`, `harga_satuan`) VALUES
(1, 1, 1, 1, 15000.00),
(2, 2, 4, 10, 10000.00),
(3, 3, 1, 1, 15000.00),
(4, 3, 2, 3, 20000.00),
(5, 3, 3, 5, 17000.00),
(6, 3, 4, 2, 10000.00);

-- Sesuaikan AUTO_INCREMENT agar data baru mendapat ID berikutnya.
ALTER TABLE `user` AUTO_INCREMENT = 3;
ALTER TABLE `pelanggan` AUTO_INCREMENT = 3;
ALTER TABLE `barang` AUTO_INCREMENT = 5;
ALTER TABLE `transaksi` AUTO_INCREMENT = 4;
ALTER TABLE `transaksi_detail` AUTO_INCREMENT = 7;

COMMIT;
