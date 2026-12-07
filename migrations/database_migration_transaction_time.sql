-- Add optional transaction time without inventing timestamps for historical rows.
SET @kasir_waktu_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'transaksi'
      AND COLUMN_NAME = 'waktu'
);
SET @kasir_waktu_ddl = IF(
    @kasir_waktu_exists = 0,
    'ALTER TABLE `transaksi` ADD COLUMN `waktu` TIME DEFAULT NULL AFTER `tanggal`',
    'SELECT 1'
);
PREPARE kasir_waktu_stmt FROM @kasir_waktu_ddl;
EXECUTE kasir_waktu_stmt;
DEALLOCATE PREPARE kasir_waktu_stmt;
