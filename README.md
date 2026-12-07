# Aplikasi Kasir Toko Gerabah

Aplikasi kasir berbasis PHP dan MySQL/MariaDB untuk mengelola produk, persediaan, pelanggan, dan transaksi toko.

## Fitur

- Ringkasan/dashboard toko.
- Pengelolaan produk, kategori, dan data pelanggan.
- Pencatatan transaksi serta rincian transaksi.
- Pencatatan jam transaksi otomatis saat transaksi disimpan.
- Filter transaksi dan rincian transaksi untuk hari ini, tanggal tertentu, atau semua waktu.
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
| **Kasir** | Melihat kategori dan produk; mencatat stok masuk/keluar; melihat, menambah, dan mengubah data pelanggan melalui menu Data Pelanggan; melihat serta membuat transaksi; melihat rincian transaksi. Jam transaksi dicatat otomatis. Tidak dapat mengelola akun/role atau menghapus transaksi dan log. |

Halaman **Role** dan **Hak akses** hanya menampilkan konfigurasi yang ditetapkan aplikasi; pengaturan role tidak dilakukan dari halaman tersebut. Role lama `Admin` dipetakan ke `Owner`, sedangkan `Karyawan` dan `Operasional` dipetakan ke `Kasir`. Role `Pelanggan` tidak dapat masuk ke aplikasi kasir.

## Cara Saya Deploy melalui cPanel AnyMHost

Saya melakukan deploy langsung melalui cPanel **File Manager** atau FTP/SFTP, tanpa GitHub. Berikut langkah-langkah yang saya lakukan.

### Saat menginstal website pertama kali

1. Saya login ke akun AnyMHost, membuka layanan hosting, lalu memilih **Login cPanel**. Jika saya sudah berada di halaman Tools cPanel, saya lanjut ke langkah berikutnya.
2. Di cPanel, saya mencari **Domains**, menemukan domain website, lalu mencatat *Document Root*-nya. Foldernya sering bernama `public_html`, tetapi saya memakai lokasi yang ditampilkan untuk domain tersebut.
3. Di komputer, saya menyiapkan ZIP dari project versi terbaru. Saya memastikan `index.php`, `config.php`, `.htaccess`, folder `app/`, `assets/`, `helpers/`, `libs/`, `system/`, `vendor/`, dan file aplikasi lainnya ada di tingkat teratas ZIP. Saya tidak menyertakan `.git/`, ZIP lama, `error.log`, dump database, atau file migrasi SQL.
4. Di cPanel, saya mencari **MySQL Database Wizard** (atau **Manage My Databases**). Saya membuat database baru dan user database dengan password kuat, lalu memberikan user tersebut seluruh hak akses ke database. Saya mencatat nama database, nama user, dan password persis seperti yang ditampilkan cPanel karena cPanel sering menambahkan prefix akun.
5. Saya membuka **phpMyAdmin**, memilih database yang baru dibuat, membuka **Import**, lalu mengimpor `database_hosting.sql` dari komputer. Saya melakukan ini hanya pada database kosong, bukan database produksi yang sudah berisi data.
6. Di phpMyAdmin, saya memilih database tadi, membuka tab **SQL**, lalu menjalankan isi [`migrations/database_migration_cashier_roles.sql`](migrations/database_migration_cashier_roles.sql). Migrasi ini menyiapkan kolom status akun yang dibutuhkan pengelolaan akun. Saya juga menjalankan [`migrations/database_migration_transaction_time.sql`](migrations/database_migration_transaction_time.sql); pada database baru yang sudah memiliki kolom `waktu`, migrasi ini tidak mengubah apa pun.
7. Saya menyiapkan satu akun awal dengan role `Owner`. Karena pendaftaran mandiri di aplikasi ditutup, jika akun belum tersedia:
   - Saya membuat hash password secara lokal dengan PHP CLI, misalnya `php -r "echo password_hash('GANTI_DENGAN_PASSWORD_KUAT', PASSWORD_DEFAULT), PHP_EOL;"`. Saya mengganti placeholder dengan password kuat dan tidak menyimpan password atau hash di README/arsip deploy.
   - Di phpMyAdmin, saya membuka tab **SQL** dan menjalankan perintah berikut setelah mengganti email serta placeholder hash:

     ```sql
     INSERT INTO `user` (`nama`, `email`, `password`, `role`, `aktif`)
     VALUES ('Owner Utama', 'owner@domainanda', 'TEMPEL_HASH_PASSWORD_DI_SINI', 'Owner', 1);
     ```

     Saya tidak mengisi kolom `password` dengan password biasa dan tidak memakai layanan hash online.
8. Saya kembali ke cPanel, mencari **File Manager**, lalu membuka *Document Root* domain dari langkah 2. Jika `.htaccess` tidak terlihat, saya membuka **Settings** di File Manager dan mengaktifkan **Show Hidden Files (dotfiles)**.
9. Saya mengunggah ZIP project ke *Document Root*, memilih file tersebut, lalu menekan **Extract**. Saya memastikan `index.php` berada langsung di *Document Root*, bukan di dalam folder bertingkat seperti `public_html/Aplikasi-Kasir/`. Setelah ekstraksi, saya menghapus ZIP dari folder website.
10. Saya mengatur kredensial database agar aplikasi dapat membacanya. Cara yang saya gunakan adalah environment hosting:
    - `KASIR_DB_HOST` (umumnya `localhost`)
    - `KASIR_DB_USERNAME`
    - `KASIR_DB_PASSWORD`
    - `KASIR_DB_NAME`
    - `KASIR_DB_PORT` (opsional)
    - `KASIR_SITE_ADDR` (opsional, contoh `https://domain-anda/`)

    Jika AnyMHost mengizinkan `SetEnv` di `.htaccess`, saya menambahkan nilai hosting yang sebenarnya di bagian paling atas file `.htaccess`, sebelum `RewriteEngine on`:

    ```apache
    SetEnv KASIR_DB_HOST localhost
    SetEnv KASIR_DB_USERNAME prefix_user
    SetEnv KASIR_DB_PASSWORD "GANTI_DENGAN_PASSWORD_DATABASE"
    SetEnv KASIR_DB_NAME prefix_database
    SetEnv KASIR_SITE_ADDR https://domain-anda/
    ```

    Saya mengganti semua contoh dengan nilai dari cPanel. Jika `SetEnv` tidak didukung, saya menanyakan ke dukungan hosting cara mengatur environment variable untuk PHP; saya tidak memakai kredensial default lokal (`root`). Saya tidak menaruh password database di README atau arsip publik.
11. Di cPanel **MultiPHP Manager**, saya memilih versi PHP yang kompatibel dengan project dan memastikan ekstensi PDO MySQL aktif. Saya juga memastikan SSL domain aktif dan `.htaccess` dapat digunakan oleh Apache.
12. Saya membuka domain dan masuk dengan akun Owner, lalu menguji dashboard, produk, pelanggan, stok, dan transaksi. Setelah itu saya menguji akun Kasir untuk memastikan pembatasan aksesnya sesuai.

### Saat memperbarui website yang sudah berjalan

1. Sebelum mengubah apa pun, saya mengunduh salinan file website dan mengekspor database melalui phpMyAdmin sebagai backup.
2. Dari cPanel, saya membuka **Domains**, memastikan *Document Root* domain yang benar, lalu membuka folder itu melalui **File Manager**.
3. Saya mempertahankan konfigurasi dan data yang sudah ada di server. Saya tidak menimpa `config.php`, folder `uploads/`, atau database produksi dengan file/dump lokal.
4. Saya mengunggah dan menimpa file berikut dengan struktur folder yang sama:
   - `app/controllers/TransaksiController.php`
   - `app/controllers/PesananController.php`
   - `app/controllers/Transaksi_detailController.php`
   - `app/controllers/Rekap_penjualanController.php`
   - `app/views/partials/appheader.php`
   - `app/views/partials/transaksi/add.php`
   - `app/views/partials/transaksi/list.php`
   - `app/views/partials/transaksi/view.php`
   - `app/views/partials/transaksi_detail/list.php`
   - `app/views/partials/transaksi_detail/view.php`
   - `app/views/partials/rekap_penjualan/list.php`
   - `helpers/Menu.php`
   - `libs/ACL.php`
5. Saya tidak menimpa `config.php`, karena file itu berisi pengaturan hosting. Saya memastikan `DEFAULT_TIMEZONE` di `config.php` server diatur ke `Asia/Jakarta`, agar tanggal dan jam sesuai waktu Indonesia.
6. Sebelum memakai versi aplikasi yang mencatat jam, saya membuka **phpMyAdmin**, memilih database produksi, lalu menjalankan isi [`migrations/database_migration_transaction_time.sql`](migrations/database_migration_transaction_time.sql). Migrasi ini hanya menambahkan kolom `waktu` jika belum tersedia. Transaksi lama tetap memiliki waktu kosong karena jam historisnya memang tidak tersimpan.
7. Saya menghapus file fitur komplain yang sudah tidak digunakan:
   - `app/controllers/KeluhanController.php`
   - `app/views/partials/keluhan/index.php`
8. Untuk menghapus tabel komplain lama dan notifikasi komplain, saya membuka **phpMyAdmin**, memilih database produksi yang benar, lalu menjalankan isi [`migrations/database_migration_remove_keluhan.sql`](migrations/database_migration_remove_keluhan.sql) pada tab **SQL**. Migrasi ini menghapus data secara permanen, jadi saya memastikan backup berhasil terlebih dahulu. Setelah migrasi berhasil, saya tidak perlu menjalankannya lagi.
9. Saya membuka website dan menguji login serta menu. Saya menguji pembuatan pelanggan lewat menu **Data Pelanggan** dengan akun Kasir, lalu membuat transaksi dan memastikan tanggal serta jamnya tercatat. Saya menguji rekap sebagai Owner karena Kasir memang tidak diberi akses ke rekap.

Saya tidak mengunggah file dump atau migrasi SQL ke folder publik website. Saya juga tidak mengimpor ulang `database.sql`, `database_hosting.sql`, atau dump database ke database produksi yang sudah berisi data.
