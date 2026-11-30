CREATE DATABASE IF NOT EXISTS `db_toko_gerabah`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `db_toko_gerabah`;

-- Buat akun pertama melalui halaman registrasi (role Operasional), lalu
-- promosikan akun pemilik secara manual: UPDATE user SET role='Karyawan' WHERE email='email-pemilik';

CREATE TABLE IF NOT EXISTS `user` (
    `id_user` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama` VARCHAR(100) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` VARCHAR(50) NOT NULL,
    `login_session_key` VARCHAR(255) DEFAULT NULL,
    `password_reset_key` VARCHAR(255) DEFAULT NULL,
    `password_expire_date` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id_user`),
    UNIQUE KEY `uq_user_nama` (`nama`),
    UNIQUE KEY `uq_user_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `barang` (
    `id_barang` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama_barang` VARCHAR(150) NOT NULL,
    `harga_barang` DECIMAL(12,2) NOT NULL,
    PRIMARY KEY (`id_barang`),
    KEY `idx_barang_nama` (`nama_barang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pelanggan` (
    `id_pelanggan` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama_pelanggan` VARCHAR(150) NOT NULL,
    PRIMARY KEY (`id_pelanggan`),
    KEY `idx_pelanggan_nama` (`nama_pelanggan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `transaksi` (
    `id_transaksi` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_pelanggan` INT UNSIGNED NOT NULL,
    `tanggal` DATE NOT NULL,
    PRIMARY KEY (`id_transaksi`),
    KEY `idx_transaksi_pelanggan` (`id_pelanggan`),
    CONSTRAINT `fk_transaksi_pelanggan`
        FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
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
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT `fk_detail_barang`
        FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
