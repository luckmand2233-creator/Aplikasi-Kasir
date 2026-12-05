-- Extends an existing database with customer profile, order status,
-- notifications, and customer complaint/correction support.
SET @kasir_phone_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'user' AND COLUMN_NAME = 'no_telepon'
);
SET @kasir_ddl = IF(
    @kasir_phone_exists = 0,
    'ALTER TABLE `user` ADD COLUMN `no_telepon` VARCHAR(30) DEFAULT NULL',
    'SELECT 1'
);
PREPARE kasir_stmt FROM @kasir_ddl;
EXECUTE kasir_stmt;
DEALLOCATE PREPARE kasir_stmt;

SET @kasir_address_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'user' AND COLUMN_NAME = 'alamat'
);
SET @kasir_ddl = IF(
    @kasir_address_exists = 0,
    'ALTER TABLE `user` ADD COLUMN `alamat` TEXT DEFAULT NULL',
    'SELECT 1'
);
PREPARE kasir_stmt FROM @kasir_ddl;
EXECUTE kasir_stmt;
DEALLOCATE PREPARE kasir_stmt;

SET @kasir_status_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'transaksi' AND COLUMN_NAME = 'status'
);
SET @kasir_ddl = IF(
    @kasir_status_exists = 0,
    'ALTER TABLE `transaksi` ADD COLUMN `status` ENUM(''diproses'', ''siap_diambil'', ''selesai'') NOT NULL DEFAULT ''selesai'' AFTER `tanggal`',
    'SELECT 1'
);
PREPARE kasir_stmt FROM @kasir_ddl;
EXECUTE kasir_stmt;
DEALLOCATE PREPARE kasir_stmt;
ALTER TABLE `transaksi` ALTER COLUMN `status` SET DEFAULT 'diproses';

SET @kasir_source_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'transaksi' AND COLUMN_NAME = 'sumber'
);
SET @kasir_ddl = IF(
    @kasir_source_exists = 0,
    'ALTER TABLE `transaksi` ADD COLUMN `sumber` ENUM(''kasir'', ''pelanggan'') NOT NULL DEFAULT ''kasir'' AFTER `status`',
    'SELECT 1'
);
PREPARE kasir_stmt FROM @kasir_ddl;
EXECUTE kasir_stmt;
DEALLOCATE PREPARE kasir_stmt;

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
