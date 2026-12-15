# Alfa Train Information

**Aplikasi Informasi Jadwal Kereta Api Berbasis Web**

Alfa Train Information merupakan aplikasi berbasis web yang dibuat menggunakan Laravel untuk menampilkan informasi jadwal perjalanan kereta api. Aplikasi ini memiliki halaman publik yang dapat diakses pengguna dan halaman admin untuk mengelola data jadwal kereta.

## Teknologi yang Digunakan

- Laravel 13
- PHP
- MySQL
- Bootstrap 5
- HTML, CSS, dan JavaScript
- DataTables
- DomPDF

## Fitur Aplikasi

### Halaman Pengguna
- Menampilkan informasi jadwal kereta api.
- Menampilkan nama kereta, stasiun keberangkatan, dan stasiun tujuan.
- Menampilkan waktu keberangkatan dan kedatangan.
- Tampilan responsif untuk berbagai ukuran perangkat.

### Halaman Admin
- Login dan logout admin.
- Dashboard admin.
- Menambahkan data jadwal kereta.
- Melihat dan mencari data jadwal.
- Mengedit data jadwal.
- Menghapus data jadwal.
- Mengunggah gambar kereta.
- Validasi input data.
- Export data jadwal ke PDF.

## Persyaratan Sistem

Pastikan perangkat sudah memiliki:

- PHP yang sesuai dengan kebutuhan Laravel 13.
- Composer.
- MySQL atau MariaDB.
- Node.js dan NPM.
- Laragon atau XAMPP.

## Cara Menjalankan Aplikasi

1. Clone repository:
   git clone https://github.com/kurniaalfaalbimas/crud_uas_251011700955.git

2. Masuk ke folder project:
   cd crud_uas_251011700955

3. Install dependency:
   composer install
   npm install

4. Salin file konfigurasi:
   copy .env.example .env

5. Buat application key:
   php artisan key:generate

6. Buat database MySQL dengan nama:
   db_uas_251011700955

7. Sesuaikan konfigurasi database pada file `.env`.

8. Jalankan migration dan seeder:
   php artisan migrate --seed

9. Buat symbolic link untuk penyimpanan gambar:
   php artisan storage:link

10. Jalankan aplikasi:
   npm run build
   php artisan serve

11. Buka aplikasi melalui browser:
   http://127.0.0.1:8000


## Halaman Admin
Halaman login admin dapat diakses melalui:
http://127.0.0.1:8000/admin/login

Gunakan akun admin yang telah disediakan melalui seeder aplikasi.

## Tujuan Pembuatan

Project ini dibuat sebagai bagian dari tugas Ujian Akhir Semester (UAS) mata kuliah Rekayasa Web dengan menerapkan konsep pengembangan aplikasi web menggunakan framework Laravel, pengelolaan database, autentikasi, dan operasi CRUD.

---

Project: Alfa Train Information  
Framework: Laravel 13  
Repository: [GitHub - Alfa Train Information](https://github.com/kurniaalfaalbimas/crud_uas_251011700955)
