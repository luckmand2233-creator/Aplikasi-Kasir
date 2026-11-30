-- Bisa dijalankan ulang: kolom hanya ditambahkan bila belum ada.
SET @kasir_harga_satuan_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'transaksi_detail'
      AND COLUMN_NAME = 'harga_satuan'
);
SET @kasir_harga_satuan_ddl = IF(
    @kasir_harga_satuan_exists = 0,
    'ALTER TABLE `transaksi_detail` ADD COLUMN `harga_satuan` DECIMAL(12,2) NULL AFTER `jumlah`',
    'SELECT 1'
);
PREPARE kasir_harga_satuan_stmt FROM @kasir_harga_satuan_ddl;
EXECUTE kasir_harga_satuan_stmt;
DEALLOCATE PREPARE kasir_harga_satuan_stmt;

UPDATE `transaksi_detail` AS `detail`
JOIN `barang` ON `barang`.`id_barang` = `detail`.`id_barang`
SET `detail`.`harga_satuan` = `barang`.`harga_barang`
WHERE `detail`.`harga_satuan` IS NULL;

ALTER TABLE `transaksi_detail`
    MODIFY COLUMN `harga_satuan` DECIMAL(12,2) NOT NULL;
