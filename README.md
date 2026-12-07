# Aplikasi Kasir Toko Gerabah

Aplikasi kasir berbasis PHP dan MySQL/MariaDB untuk mengelola produk, persediaan, pelanggan, dan transaksi toko.

## Fitur

- Ringkasan/dashboard toko.
- Pengelolaan produk, kategori, dan data pelanggan.
- Pencatatan transaksi serta rincian transaksi.
- Rekap penjualan.
- Stok masuk/keluar dan riwayat perubahan stok.
- Pengelolaan akun karyawan, role, dan tampilan hak akses.
- Notifikasi internal.

Data pelanggan tetap dipakai saat kasir mencatat transaksi. Aplikasi ini tidak menyediakan portal login pelanggan, pemesanan mandiri, atau fitur komplain/koreksi pelanggan.

## Role dan hak akses

Role aktif aplikasi adalah **Owner** dan **Kasir**.

| Role | Hak akses |
| --- | --- |
| **Owner** | Mengelola seluruh modul dan akun. Penghapusan transaksi, rincian transaksi, dan log stok tetap diblokir agar catatan audit tidak hilang. |
| **Kasir** | Melihat kategori dan produk; mencatat stok masuk/keluar; melihat, menambah, dan mengubah data pelanggan; melihat serta membuat transaksi; melihat rincian transaksi. Tidak dapat mengelola akun/role atau menghapus transaksi dan log. |

Halaman **Role** dan **Hak akses** hanya menampilkan konfigurasi yang ditetapkan aplikasi; pengaturan role tidak dilakukan dari halaman tersebut. Role lama `Admin` dipetakan ke `Owner`, sedangkan `Karyawan` dan `Operasional` dipetakan ke `Kasir`. Role `Pelanggan` tidak dapat masuk ke aplikasi kasir.

## Deploy manual melalui cPanel AnyMHost

Panduan ini untuk upload langsung melalui **File Manager** atau FTP/SFTP, tanpa GitHub.

### Update website yang sudah berjalan

1. **Backup terlebih dahulu.** Unduh salinan file website dan ekspor database melalui phpMyAdmin.
2. Dari halaman cPanel, cari dan buka **File Manager**. Buka *Document Root* domain melalui menu **Domains**. Untuk domain utama biasanya `public_html`, tetapi pastikan lokasinya di cPanel.
3. Pertahankan konfigurasi dan data di server. Jangan timpa `config.php`, folder `uploads/`, atau database produksi dengan file/dump lokal.
4. Upload dan timpa file berikut, dengan struktur folder yang sama:
   - `app/views/partials/appheader.php`
   - `helpers/Menu.php`
   - `libs/ACL.php`
5. Hapus file fitur komplain yang sudah tidak digunakan:
   - `app/controllers/KeluhanController.php`
   - `app/views/partials/keluhan/index.php`
6. Untuk menghapus tabel komplain lama dan notifikasi komplain, buka **phpMyAdmin**, pilih database produksi yang benar, lalu jalankan isi [`migrations/database_migration_remove_keluhan.sql`](migrations/database_migration_remove_keluhan.sql) pada tab **SQL**. Migrasi ini menghapus data tersebut secara permanen; pastikan backup berhasil. Jalankan satu kali saja.
7. Buka website dan uji login serta menu. Uji rekap sebagai Owner; Kasir memang tidak diberi akses ke rekap.

Jangan unggah file migrasi SQL ke folder publik website. Tidak perlu mengimpor ulang `database.sql`, `database_hosting.sql`, atau dump database ke database produksi yang sudah berisi data.

### Instalasi baru

1. Buat database MySQL/MariaDB dan user database melalui cPanel, lalu berikan hak akses user tersebut ke database.
2. Import [`database_hosting.sql`](database_hosting.sql) ke database yang masih kosong. Jangan gunakan dump berisi data toko lama kecuali memang ingin memindahkan data tersebut.
3. Pastikan sudah ada akun awal dengan role `Owner`. Pendaftaran mandiri ditutup. Jika membuat akun langsung di database, password harus disimpan sebagai hash `password_hash()` PHP, bukan teks biasa.
4. Upload source aplikasi ke *Document Root*, termasuk folder `vendor/` dan file `.htaccess`.
5. Pilih versi PHP yang kompatibel di cPanel dan pastikan ekstensi PDO MySQL aktif.
6. Atur kredensial database pada konfigurasi environment hosting: `KASIR_DB_HOST`, `KASIR_DB_USERNAME`, `KASIR_DB_PASSWORD`, `KASIR_DB_NAME`, dan bila dibutuhkan `KASIR_DB_PORT`. `KASIR_SITE_ADDR` dapat dipakai untuk menetapkan alamat situs secara eksplisit.
7. Pastikan domain memakai HTTPS dan `.htaccess` serta rewrite Apache berfungsi.
8. Buka website dan uji login serta alur transaksi.

Jangan memakai kredensial database default untuk hosting. Simpan konfigurasi rahasia di environment hosting dan jangan mengunggahnya ke repositori publik.
