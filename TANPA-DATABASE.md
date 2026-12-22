# Menjalankan Sprylo tanpa database

Versi ini tidak menggunakan MySQL, MariaDB, SQLite, atau phpMyAdmin.

Data halaman dokumentasi disimpan di `storage/app/documentations.json`.

## Menjalankan aplikasi

1. Pastikan PHP 8.2+ dan Composer tersedia.
2. Buka terminal di folder project.
3. Jalankan `composer install` jika folder `vendor` belum tersedia.
4. Pastikan file `.env` tersedia. Jika belum, salin `.env.example` menjadi `.env` lalu jalankan `php artisan key:generate`.
5. Jalankan `php artisan serve`.
6. Buka alamat lokal yang ditampilkan oleh Laravel.

Tidak perlu menjalankan `php artisan migrate`, menyalakan MySQL, atau membuat database.

## Mengubah isi dokumentasi

Edit `storage/app/documentations.json`. Pertahankan format JSON dan nama field yang sudah ada (`code`, `title`, `category`, `description`, `content`, `file_path`, `status`).
