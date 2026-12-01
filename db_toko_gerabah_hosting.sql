-- Import data db_toko_gerabah (2).sql ke database yang sudah dibuat
-- menggunakan databse/database_hosting.sql.
-- Pilih database hosting yang benar di phpMyAdmin sebelum mengimpor file ini.
-- Targetkan database kosong (selain kategori default "Umum") agar ID tidak bentrok.

SET NAMES utf8mb4;
START TRANSACTION;

-- Dump lama tidak memiliki data kategori. Semua barang lama dimasukkan ke Umum.
INSERT IGNORE INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES (1, 'Umum');

INSERT INTO `user` (`id_user`, `nama`, `email`, `password`, `role`) VALUES
(1, 'kasir', 'kasir@gmail.com', '$2y$10$h8XK/I6m2w6jjzePdPnDyevf/lD6p7oZG1nMPQVru47Y56wmQqPN.', 'Karyawan'),
(2, 'Gudang', 'Gudang@gmail.com', '$2y$10$9GvTu4VeSnfhIWW1SJSk4Oe9TWXNzc/z/irJAR/uOBqpd56do8GK6', 'Operasional');

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`) VALUES
(1, 'sheva'),
(2, 'rasyad');

-- Stok tidak tersedia di dump lama, sehingga diinisialisasi 0.
INSERT INTO `barang` (`id_barang`, `id_kategori`, `nama_barang`, `harga_barang`, `stok`) VALUES
(1, 1, 'Sapu', 15000.00, 0),
(2, 1, 'Pel', 20000.00, 0),
(3, 1, 'Ember', 17000.00, 0),
(4, 1, 'Gayung', 10000.00, 0);

INSERT INTO `transaksi` (`id_transaksi`, `id_pelanggan`, `tanggal`) VALUES
(1, 1, '2026-11-25'),
(2, 1, '2026-11-25'),
(3, 2, '2026-11-25');

-- Harga satuan historis diambil dari harga barang yang tersedia di dump lama.
INSERT INTO `transaksi_detail` (`id_detail`, `id_transaksi`, `id_barang`, `jumlah`, `harga_satuan`) VALUES
(1, 1, 1, 1, 15000.00),
(2, 2, 4, 10, 10000.00),
(3, 3, 1, 1, 15000.00),
(4, 3, 2, 3, 20000.00),
(5, 3, 3, 5, 17000.00),
(6, 3, 4, 2, 10000.00);

-- Sesuaikan AUTO_INCREMENT agar data baru mendapat ID berikutnya.
ALTER TABLE `user` AUTO_INCREMENT = 3;
ALTER TABLE `pelanggan` AUTO_INCREMENT = 3;
ALTER TABLE `barang` AUTO_INCREMENT = 5;
ALTER TABLE `transaksi` AUTO_INCREMENT = 4;
ALTER TABLE `transaksi_detail` AUTO_INCREMENT = 7;

COMMIT;
