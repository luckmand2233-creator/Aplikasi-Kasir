-- Cashier operating model: Owner manages the shop; Kasir handles daily work.
-- Customer and transaction rows remain untouched so historic sales stay linked.

SET @has_aktif_column := (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'user'
      AND COLUMN_NAME = 'aktif'
);
SET @aktif_ddl := IF(
    @has_aktif_column = 0,
    'ALTER TABLE `user` ADD COLUMN `aktif` TINYINT(1) NOT NULL DEFAULT 1 AFTER `role`',
    'SELECT 1'
);
PREPARE cashier_roles_stmt FROM @aktif_ddl;
EXECUTE cashier_roles_stmt;
DEALLOCATE PREPARE cashier_roles_stmt;

-- Promote the existing Admin account, preserving its ID, password and history.
UPDATE `user`
SET `role` = 'Owner', `aktif` = 1
WHERE LOWER(TRIM(`nama`)) = 'admin'
  AND LOWER(TRIM(`role`)) IN ('admin', 'kasir', 'karyawan', 'operasional');

-- Keep the active storefront roles to Owner and Kasir. Retire the legacy Gudang
-- account without removing its historical user row.
UPDATE `user`
SET `role` = 'Kasir'
WHERE LOWER(TRIM(`role`)) IN ('karyawan', 'operasional')
  AND LOWER(TRIM(`nama`)) <> 'gudang';

UPDATE `user`
SET `role` = 'Nonaktif', `aktif` = 0, `login_session_key` = NULL
WHERE LOWER(TRIM(`nama`)) = 'gudang'
  AND LOWER(TRIM(`role`)) NOT IN ('owner', 'admin', 'pelanggan');

UPDATE `user`
SET `aktif` = 0
WHERE LOWER(TRIM(`role`)) = 'pelanggan';

-- Normalize the remaining legacy administrator role name.
UPDATE `user`
SET `role` = 'Owner'
WHERE LOWER(TRIM(`role`)) = 'admin';
