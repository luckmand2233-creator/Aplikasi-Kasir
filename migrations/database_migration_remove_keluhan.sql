-- Removes complaint and transaction-correction records from the retired customer portal.
SET @kasir_notification_table_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.TABLES
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'notifikasi'
);
SET @kasir_notification_cleanup = IF(
    @kasir_notification_table_exists > 0,
    'DELETE FROM `notifikasi` WHERE `jenis` = ''keluhan''',
    'SELECT 1'
);
PREPARE kasir_notification_cleanup_stmt FROM @kasir_notification_cleanup;
EXECUTE kasir_notification_cleanup_stmt;
DEALLOCATE PREPARE kasir_notification_cleanup_stmt;

SET @kasir_notification_type_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'notifikasi'
      AND COLUMN_NAME = 'jenis'
);
SET @kasir_notification_type_ddl = IF(
    @kasir_notification_type_exists > 0,
    'ALTER TABLE `notifikasi` MODIFY COLUMN `jenis` ENUM(''pesanan'', ''promo'') NOT NULL',
    'SELECT 1'
);
PREPARE kasir_notification_type_stmt FROM @kasir_notification_type_ddl;
EXECUTE kasir_notification_type_stmt;
DEALLOCATE PREPARE kasir_notification_type_stmt;

DROP TABLE IF EXISTS `keluhan`;
