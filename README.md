# BelajarCrud

Proyek latihan aplikasi web **CRUD (Create, Read, Update, Delete)** menggunakan **PHP**, **CSS**, dan **MySQL** untuk mengelola data formulir.

## Struktur & Fitur Utama
- `index.php` & `readdata.php` — Menampilkan data dari database
- `submit.php` — Menyimpan data baru ke database
- `edit.php` — Mengubah/memperbarui data yang sudah ada
- `hapus.php` — Menghapus data dari database
- `koneksi.php` — Pengaturan koneksi ke database MySQL
- `navbar.php` — Komponen navigasi halaman
- `style.css` — Pengaturan tampilan (styling) halaman web
- `formulir.sql` — Skrip struktur/data awal database MySQL

## Cara Menjalankan di Lokal (XAMPP)
1. Letakkan folder proyek ini di dalam direktori `C:\xampp\htdocs\BelajarCrud`.
2. Buka **XAMPP Control Panel**, lalu klik **Start** pada **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`, buat database baru sesuai nama database yang diatur di `koneksi.php`, lalu masuk ke tab **Import** dan pilih file `formulir.sql`.
4. Akses `http://localhost/BelajarCrud/` melalui browser.
