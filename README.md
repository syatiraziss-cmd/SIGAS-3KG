# SIGAS 3 KG

Sistem Informasi Ketersediaan Gas LPG 3 Kg, dibuat dengan Laravel dan MySQL.

Projek mata kuliah Pemrograman Berorientasi Objek, Program Studi Teknik Informatika, UIN Alauddin Makassar.
Dosen pengampu: Asrarul Ikram, S.Kom., M.T.

Penyusun: Muh Syathir Musyfiq Azis (60200125031)

## Tentang proyek
Masyarakat sering kesulitan mengetahui pangkalan atau toko mana yang masih memiliki stok gas LPG 3 kg. SIGAS 3 KG menampilkan lokasi penjual, status ketersediaan gas (tersedia, terbatas, habis), dan waktu terakhir informasi diperbarui.

## Fitur
- Daftar pangkalan beserta status stok dan waktu pembaruan
- Peta lokasi pangkalan
- Pencarian dan filter status
- Login untuk penjual, pengantar gas, dan admin
- Pencatatan stok masuk dan penandaan stok habis

## Batasan sistem
- Informasi stok diperbarui manual oleh penjual atau petugas
- Belum ada transaksi pembelian, pembayaran, atau pemesanan
- Sistem tidak menjamin stok tersedia saat pembeli tiba di lokasi

## Cara menjalankan
1. `composer install`
2. Salin `.env.example` menjadi `.env`, lalu atur database MySQL `sigas3kg`
3. `php artisan key:generate`
4. `php artisan migrate:fresh --seed`
5. `php artisan serve`

Buka `http://127.0.0.1:8000`.

## Akun contoh (kata sandi: password)
- admin@sigas.test
- penjual1@sigas.test
- pengantar1@sigas.test

Data penjual pada seeder hanya contoh, bukan data hasil observasi.