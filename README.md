# Sistem Informasi Manajemen (SIM) Batikraja

SIM Batikraja adalah aplikasi berbasis web yang dibangun untuk UMKM "Batikraja". Aplikasi ini memungkinkan pelanggan untuk melihat katalog produk batik secara online dan memungkinkan admin untuk mengelola (CRUD) produk batik tersebut melalui dashboard.

## Teknologi yang Digunakan
- **Frontend:** HTML5, CSS3 (Tailwind CSS via CDN), Vanilla JavaScript
- **Backend:** PHP Native (Mendukung PHP 7.4 - 8.x)
- **Database:** MySQL
- **Desain & UI:** Responsif, menggunakan Google Fonts (Playfair Display & Lato)

## Fitur Utama
1. **Halaman Publik (Tanpa Login):**
   - Beranda (Home)
   - Koleksi Batik (dengan fitur pencarian)
   - Detail Produk Batik
   - Tentang Kami
   - Hubungi Kami
2. **Halaman Admin (Wajib Login):**
   - Dashboard Statistik
   - Manajemen Produk (Tambah, Edit, Hapus, Lihat)
   - Upload Gambar Produk (disimpan di folder lokal `uploads/`)

## Cara Instalasi dan Menjalankan (XAMPP / Localhost)

1. **Persiapan:**
   - Pastikan Anda sudah menginstal **XAMPP** dan menjalankan service **Apache** serta **MySQL**.
   - Letakkan folder proyek ini (`BATIK RAJA`) di dalam folder `htdocs` (misal: `C:\xampp\htdocs\BATIK RAJA`).

2. **Setup Database:**
   - Buka browser dan akses **phpMyAdmin** di `http://localhost/phpmyadmin/`
   - Anda **tidak perlu** membuat database secara manual jika menggunakan fitur *Import*.
   - Pilih tab **Import** (Impor), lalu unggah file `batikraja.sql` yang ada di dalam folder proyek ini.
   - Klik **Go** (Kirim). Proses ini akan otomatis membuat database bernama `batik_raja`, tabel `users` dan `produk_batik`, serta memasukkan data awal (*seed data*).

3. **Konfigurasi Database (Opsional):**
   - Buka file `config/db.php`.
   - Jika MySQL Anda menggunakan password (secara default di XAMPP tidak menggunakan password), ubah variabel `$password = '';` sesuai dengan password Anda.

4. **Akses Aplikasi:**
   - Buka browser dan kunjungi: `http://localhost/BATIK RAJA/`
   - Untuk masuk ke Dashboard Admin, kunjungi: `http://localhost/BATIK RAJA/login.php`

## Kredensial Login Admin Default
- **Username:** `admin`
- **Password:** `password123`

## Catatan
- Folder `uploads/` akan digunakan untuk menyimpan gambar produk yang diunggah melalui dashboard admin. Pastikan folder ini memiliki izin tulis (*write permissions*) jika di-hosting secara online.
- Data awal (seed data) menggunakan gambar placeholder dari internet (Unsplash). Pastikan Anda terhubung ke internet untuk melihat gambar-gambar awal tersebut.
