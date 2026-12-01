-- Jalankan SATU KALI pada database EthioDeploy yang masih memakai skema lama
-- dari db_toko_gerabah (2).sql. Migrasi ini mempertahankan baris data yang ada.

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `kategori` (
    `id_kategori` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama_kategori` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`id_kategori`),
    UNIQUE KEY `uq_kategori_nama` (`nama_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES (1, 'Umum');

-- Struktur lama tidak memiliki kategori dan stok. Stok lama tidak tersedia,
-- jadi produk lama dimulai dari 0; semua produk lama masuk kategori Umum.
ALTER TABLE `barang`
    MODIFY `id_barang` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    MODIFY `harga_barang` DECIMAL(12,2) NOT NULL,
    ADD COLUMN `id_kategori` INT UNSIGNED DEFAULT NULL AFTER `id_barang`,
    ADD COLUMN `stok` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `harga_barang`,
    ADD KEY `idx_barang_nama` (`nama_barang`),
    ADD KEY `idx_barang_kategori` (`id_kategori`),
    ADD CONSTRAINT `fk_barang_kategori`
        FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`)
        ON UPDATE CASCADE ON DELETE SET NULL;

UPDATE `barang` SET `id_kategori` = 1 WHERE `id_kategori` IS NULL;

ALTER TABLE `pelanggan`
    MODIFY `id_pelanggan` INT UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `user`
    MODIFY `id_user` INT UNSIGNED NOT NULL AUTO_INCREMENT;

-- Transaksi lama menyimpan ID pelanggan sebagai teks; ubah ke tipe ID numerik.
ALTER TABLE `transaksi`
    MODIFY `id_transaksi` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    MODIFY `id_pelanggan` INT UNSIGNED NOT NULL,
    ADD KEY `idx_transaksi_pelanggan` (`id_pelanggan`),
    ADD CONSTRAINT `fk_transaksi_pelanggan`
        FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`)
        ON UPDATE CASCADE ON DELETE RESTRICT;

-- Tambahkan harga snapshot untuk detail lama, isi dengan harga barang saat ini.
ALTER TABLE `transaksi_detail`
    MODIFY `id_transaksi` INT UNSIGNED DEFAULT NULL,
    MODIFY `id_barang` INT UNSIGNED NOT NULL,
    MODIFY `jumlah` INT UNSIGNED NOT NULL,
    ADD COLUMN `harga_satuan` DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER `jumlah`,
    ADD KEY `idx_detail_transaksi` (`id_transaksi`),
    ADD KEY `idx_detail_barang` (`id_barang`),
    ADD CONSTRAINT `fk_detail_transaksi`
        FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`)
        ON UPDATE CASCADE ON DELETE CASCADE,
    ADD CONSTRAINT `fk_detail_barang`
        FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`)
        ON UPDATE CASCADE ON DELETE RESTRICT;

UPDATE `transaksi_detail` AS d
INNER JOIN `barang` AS b ON b.`id_barang` = d.`id_barang`
SET d.`harga_satuan` = b.`harga_barang`
WHERE d.`harga_satuan` = 0;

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
