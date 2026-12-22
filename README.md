SIGAS 3 KG

Sistem Informasi Ketersediaan Gas LPG 3 Kg

SIGAS 3 KG merupakan aplikasi berbasis web yang dikembangkan menggunakan Laravel dan MySQL untuk membantu masyarakat memperoleh informasi mengenai ketersediaan gas LPG 3 kg pada pangkalan atau toko penjual.

Proyek ini dibuat untuk memenuhi tugas mata kuliah Pemrograman Berorientasi Objek, Program Studi Teknik Informatika, UIN Alauddin Makassar.

Dosen Pengampu: Asrarul Ikram, S.Kom., M.T.

Penyusun: Muh Syathir Musyfiq Azis (60200125031)

⸻

1. Tentang Proyek

Masyarakat sering mengalami kesulitan dalam mengetahui pangkalan atau toko mana yang masih memiliki stok gas LPG 3 kg. Kondisi ini dapat menyebabkan masyarakat harus mendatangi beberapa lokasi untuk mencari gas yang tersedia.

SIGAS 3 KG dikembangkan sebagai sistem informasi yang menampilkan lokasi pangkalan, status ketersediaan stok gas LPG 3 kg, serta waktu terakhir informasi stok diperbarui.

Dengan adanya aplikasi ini, masyarakat diharapkan dapat memperoleh informasi lokasi dan ketersediaan gas dengan lebih mudah.

2. Fitur Aplikasi

* Menampilkan daftar pangkalan beserta informasi stok dan waktu pembaruan terakhir.
* Menampilkan lokasi pangkalan melalui peta digital.
* Menyediakan fitur pencarian pangkalan berdasarkan nama, wilayah, atau alamat.
* Menyediakan filter berdasarkan status ketersediaan gas.
* Menyediakan autentikasi login untuk Admin, Penjual, dan Pengantar Gas.
* Memungkinkan penjual atau admin memperbarui stok pangkalan.
* Menyediakan fitur penandaan stok habis.
* Menyediakan pencatatan pengiriman gas LPG oleh petugas pengantar.

3. Teknologi yang Digunakan

* Backend: Laravel (PHP)
* Database: MySQL
* Frontend: HTML, CSS, dan JavaScript
* Peta Digital: Leaflet dan OpenStreetMap
* Server Lokal: XAMPP
* Version Control: Git dan GitHub

4. Batasan Sistem

* Informasi stok diperbarui secara manual oleh pengguna yang memiliki hak akses.
* Sistem belum menyediakan transaksi pembelian, pembayaran, maupun pemesanan gas LPG.
* Informasi ketersediaan stok dapat berubah sewaktu-waktu.
* Sistem tidak menjamin stok masih tersedia ketika masyarakat tiba di lokasi pangkalan.
* Data pangkalan pada seeder merupakan data contoh dan bukan hasil observasi lapangan.

5. Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

* PHP sesuai versi yang didukung Laravel.
* Composer.
* MySQL.
* XAMPP atau lingkungan server PHP lainnya.
* Git (opsional, untuk mengambil proyek dari GitHub).

6. Cara Instalasi dan Menjalankan Aplikasi

A. Mengambil proyek

Clone repository SIGAS 3 KG dari GitHub:

git clone https://github.com/syatiraziss-cmd/SIGAS-3KG.git

Masuk ke direktori proyek:

cd SIGAS-3KG

B. Instalasi dependensi

Jalankan perintah:

composer install

C. Konfigurasi environment

Salin file .env.example menjadi .env.

Atur konfigurasi database MySQL:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sigas3kg
DB_USERNAME=root
DB_PASSWORD=

Pastikan database sigas3kg sudah dibuat melalui phpMyAdmin.

D. Membuat application key

Jalankan:

php artisan key:generate

E. Migrasi database

Untuk instalasi database baru dengan data contoh, jalankan:

php artisan migrate:fresh --seed

Perhatian: Perintah migrate:fresh akan menghapus seluruh tabel beserta data yang ada sebelum membuat ulang tabel. Jangan jalankan pada database yang berisi data penting.

F. Menjalankan server

Jalankan:

php artisan serve

Buka aplikasi melalui browser:

http://127.0.0.1:8000

7. Membuka Aplikasi dari HP

Untuk mengakses aplikasi dari HP yang berada pada jaringan Wi-Fi yang sama dengan laptop:

1. Jalankan server Laravel pada laptop.
2. Periksa alamat IPv4 laptop melalui Command Prompt dengan perintah:

ipconfig

3. Cari alamat IPv4 pada koneksi jaringan yang sedang digunakan.
4. Buka browser di HP.
5. Masukkan alamat:

http://IP-LAPTOP:8000

Ganti IP-LAPTOP dengan alamat IPv4 laptop yang aktif.

Pastikan HP dan laptop terhubung ke jaringan yang sama serta firewall mengizinkan koneksi ke port 8000.

Untuk akses dari jaringan berbeda dan kapan saja, aplikasi perlu dipublikasikan melalui layanan hosting.

8. Akun Contoh

Akun berikut merupakan akun demonstrasi yang disediakan melalui seeder.

Peran	Email
Admin	admin@sigas.test
Penjual	penjual1@sigas.test
Pengantar	pengantar1@sigas.test

Kata sandi akun contoh: password

Catatan: Kredensial tersebut hanya untuk demonstrasi dan pengujian lokal. Jangan gunakan kata sandi contoh untuk lingkungan produksi.

9. REST API

Metode	Endpoint	Keterangan	Autentikasi
GET	/sellers	Mengambil daftar pangkalan	Tidak
GET	/me	Memeriksa pengguna yang sedang login	Tidak
POST	/login	Login pengguna	Tidak
POST	/logout	Logout pengguna	Ya
PATCH	/sellers/{seller}	Memperbarui stok pangkalan	Ya
POST	/sellers/{seller}/deliveries	Mencatat pengiriman gas LPG	Ya

Autentikasi menggunakan session Laravel.

10. Repository GitHub

Kode sumber SIGAS 3 KG dapat diakses melalui repository berikut:

https://github.com/syatiraziss-cmd/SIGAS-3KG

⸻

SIGAS 3 KG — Sistem Informasi Ketersediaan Gas LPG 3 Kg
Program Studi Teknik Informatika
UIN Alauddin Makassar
