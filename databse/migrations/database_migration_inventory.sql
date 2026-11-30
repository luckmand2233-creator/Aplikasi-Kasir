-- Jalankan satu kali pada database lama setelah backup.
CREATE TABLE `kategori` (
    `id_kategori` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama_kategori` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`id_kategori`),
    UNIQUE KEY `uq_kategori_nama` (`nama_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES (1, 'Umum');

ALTER TABLE `barang`
    ADD COLUMN `id_kategori` INT UNSIGNED DEFAULT NULL AFTER `id_barang`,
    ADD COLUMN `stok` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `harga_barang`,
    ADD KEY `idx_barang_kategori` (`id_kategori`),
    ADD CONSTRAINT `fk_barang_kategori`
        FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`)
        ON UPDATE CASCADE
        ON DELETE SET NULL;

CREATE TABLE `log_stok` (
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
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT `fk_log_stok_user`
        FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
