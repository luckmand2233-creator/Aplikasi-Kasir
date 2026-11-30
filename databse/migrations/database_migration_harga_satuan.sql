-- Jalankan satu kali pada database yang sudah memiliki tabel transaksi_detail.
-- Harga lama tidak memiliki snapshot, jadi migrasi mengisi harga barang yang
-- tercatat saat migrasi dijalankan. Transaksi baru memakai snapshot saat transaksi.
ALTER TABLE `transaksi_detail`
    ADD COLUMN `harga_satuan` DECIMAL(12,2) NULL AFTER `jumlah`;

UPDATE `transaksi_detail` AS `detail`
JOIN `barang` ON `barang`.`id_barang` = `detail`.`id_barang`
SET `detail`.`harga_satuan` = `barang`.`harga_barang`
WHERE `detail`.`harga_satuan` IS NULL;

ALTER TABLE `transaksi_detail`
    MODIFY COLUMN `harga_satuan` DECIMAL(12,2) NOT NULL;
