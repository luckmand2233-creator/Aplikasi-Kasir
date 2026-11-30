-- Idempotent migration: safe to run again if an earlier attempt stopped partway.
CREATE TABLE IF NOT EXISTS `kategori` (
    `id_kategori` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama_kategori` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`id_kategori`),
    UNIQUE KEY `uq_kategori_nama` (`nama_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES (1, 'Umum');

SET @kasir_id_kategori_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'barang' AND COLUMN_NAME = 'id_kategori'
);
SET @kasir_inventory_ddl = IF(
    @kasir_id_kategori_exists = 0,
    'ALTER TABLE `barang` ADD COLUMN `id_kategori` INT UNSIGNED DEFAULT NULL AFTER `id_barang`',
    'SELECT 1'
);
PREPARE kasir_inventory_stmt FROM @kasir_inventory_ddl;
EXECUTE kasir_inventory_stmt;
DEALLOCATE PREPARE kasir_inventory_stmt;

SET @kasir_stok_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'barang' AND COLUMN_NAME = 'stok'
);
SET @kasir_inventory_ddl = IF(
    @kasir_stok_exists = 0,
    'ALTER TABLE `barang` ADD COLUMN `stok` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `harga_barang`',
    'SELECT 1'
);
PREPARE kasir_inventory_stmt FROM @kasir_inventory_ddl;
EXECUTE kasir_inventory_stmt;
DEALLOCATE PREPARE kasir_inventory_stmt;

SET @kasir_barang_category_index_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'barang' AND INDEX_NAME = 'idx_barang_kategori'
);
SET @kasir_inventory_ddl = IF(
    @kasir_barang_category_index_exists = 0,
    'ALTER TABLE `barang` ADD KEY `idx_barang_kategori` (`id_kategori`)',
    'SELECT 1'
);
PREPARE kasir_inventory_stmt FROM @kasir_inventory_ddl;
EXECUTE kasir_inventory_stmt;
DEALLOCATE PREPARE kasir_inventory_stmt;

SET @kasir_barang_category_fk_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'barang'
      AND CONSTRAINT_NAME = 'fk_barang_kategori' AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);
SET @kasir_inventory_ddl = IF(
    @kasir_barang_category_fk_exists = 0,
    'ALTER TABLE `barang` ADD CONSTRAINT `fk_barang_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON UPDATE CASCADE ON DELETE SET NULL',
    'SELECT 1'
);
PREPARE kasir_inventory_stmt FROM @kasir_inventory_ddl;
EXECUTE kasir_inventory_stmt;
DEALLOCATE PREPARE kasir_inventory_stmt;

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
    PRIMARY KEY (`id_log_stok`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @kasir_log_index_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'log_stok'
      AND INDEX_NAME = 'idx_log_stok_barang_tanggal'
);
SET @kasir_inventory_ddl = IF(
    @kasir_log_index_exists = 0,
    'ALTER TABLE `log_stok` ADD KEY `idx_log_stok_barang_tanggal` (`id_barang`, `tanggal`)',
    'SELECT 1'
);
PREPARE kasir_inventory_stmt FROM @kasir_inventory_ddl;
EXECUTE kasir_inventory_stmt;
DEALLOCATE PREPARE kasir_inventory_stmt;

SET @kasir_log_barang_fk_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'log_stok'
      AND CONSTRAINT_NAME = 'fk_log_stok_barang' AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);
SET @kasir_inventory_ddl = IF(
    @kasir_log_barang_fk_exists = 0,
    'ALTER TABLE `log_stok` ADD CONSTRAINT `fk_log_stok_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON UPDATE CASCADE ON DELETE RESTRICT',
    'SELECT 1'
);
PREPARE kasir_inventory_stmt FROM @kasir_inventory_ddl;
EXECUTE kasir_inventory_stmt;
DEALLOCATE PREPARE kasir_inventory_stmt;

SET @kasir_log_user_fk_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'log_stok'
      AND CONSTRAINT_NAME = 'fk_log_stok_user' AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);
SET @kasir_inventory_ddl = IF(
    @kasir_log_user_fk_exists = 0,
    'ALTER TABLE `log_stok` ADD CONSTRAINT `fk_log_stok_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON UPDATE CASCADE ON DELETE SET NULL',
    'SELECT 1'
);
PREPARE kasir_inventory_stmt FROM @kasir_inventory_ddl;
EXECUTE kasir_inventory_stmt;
DEALLOCATE PREPARE kasir_inventory_stmt;
