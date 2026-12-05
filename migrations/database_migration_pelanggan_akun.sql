-- Link each customer login to a customer record without exposing transactions by name.
CREATE TABLE IF NOT EXISTS `pelanggan_akun` (
    `id_user` INT UNSIGNED NOT NULL,
    `id_pelanggan` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id_user`),
    UNIQUE KEY `uq_pelanggan_akun_pelanggan` (`id_pelanggan`),
    CONSTRAINT `fk_pelanggan_akun_user`
        FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_pelanggan_akun_pelanggan`
        FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
