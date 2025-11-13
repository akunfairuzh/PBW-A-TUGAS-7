Nama : Waode Fairuzh Ramadhani Somandeno
NPM  : 4523210111
Aplikasi news-app

## ⚙ Persyaratan Sistem
Sebelum menjalankan aplikasi, pastikan sistem Anda memiliki:

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL atau PostgreSQL
- Web Server (Apache/Nginx) atau bisa menggunakan Laravel built-in server

Untuk Windows, disarankan menggunakan:
- *Laragon* (sudah include PHP, MySQL, Apache)
- *XAMPP*
- *Herd*

## 📥 Instalasi

### 1. Clone atau Download Repository

bash
# Clone repository (jika menggunakan git)
git clone <repository-url>
cd news-app


### 2. Install Dependencies PHP
bash
composer install


### 3. Install Dependencies JavaScript
bash
npm install


### 4. Konfigurasi Environment
bash
# Copy file .env.example menjadi .env
copy .env.example .env

# Generate application key
php artisan key:generate


### 5. Konfigurasi Database
Edit file .env dan sesuaikan dengan konfigurasi database Anda:

env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=news_app
DB_USERNAME=root
DB_PASSWORD=


### 6. Jalankan Migration & Seeder
bash
# Membuat tabel-tabel di database
php artisan migrate

# (Optional) Generate data dummy untuk testing
php artisan db:seed


### 7. Build Assets Frontend
bash
# Untuk development (dengan hot reload)
npm run dev

# Untuk production
npm run build


### 8. Jalankan Aplikasi
bash
# Menggunakan Laravel built-in server
php artisan serve


Akses aplikasi di browser: http://localhost:8000
Akses page admin untuk melihat semua komentar : http://localhost:8000/admin

![alt text](image-2.png)
📰 Tampilan Portal Berita (Gambar 1)
Halaman ini merupakan halaman utama portal berita yang menampilkan daftar berita terbaru.
Setiap berita menampilkan informasi berikut:
- Nama penulis dan tanggal publikasi.
- Cuplikan isi berita (ringkasan singkat dari konten berita).
- Tombol “Baca Selengkapnya” yang mengarahkan pengguna ke halaman detail berita.

Tampilan ini dirancang agar pengguna dapat dengan mudah melihat berita terbaru secara ringkas, dengan antarmuka sederhana dan bersih.

![alt text](image.png)
🗨️ Halaman Admin – Daftar Komentar (Gambar 2)
Halaman ini merupakan panel admin yang berfungsi untuk mengelola komentar dari pengguna.
Admin dapat melihat:
- Judul berita tempat komentar ditulis.
- Nama komentator dan isi komentar.
- Tombol “Hapus” untuk menghapus komentar yang tidak sesuai.

Tersedia juga fitur pengurutan (Urutkan: Terbaru/Terlama) untuk memudahkan admin meninjau komentar sesuai waktu publikasinya.

![alt text](image-1.png)
📄 Pagination (Gambar 3)
Pada bagian bawah tabel komentar, terdapat fitur pagination (penomoran halaman).
Fungsi ini digunakan untuk menavigasi antar halaman ketika jumlah komentar cukup banyak.
Informasi tambahan juga ditampilkan:
- Jumlah data yang sedang ditampilkan (misalnya “Showing 1 to 10 of 63 results”).
- Tombol navigasi Previous / Next serta nomor halaman untuk berpindah antar halaman.