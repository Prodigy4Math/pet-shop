# Pet Shop MIONG

Website e-commerce Laravel 13 untuk katalog produk hewan, akun pelanggan, keranjang, checkout, pelacakan pesanan, dan panel administrasi. Database memakai MySQL/MariaDB dan dapat dikelola melalui phpMyAdmin.

Panduan penggunaan untuk pelanggan dan admin tersedia di [PANDUAN-PENGGUNA.md](PANDUAN-PENGGUNA.md).

## Kebutuhan

- PHP 8.3 atau lebih baru dengan ekstensi `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pcre`, `PDO`, `pdo_mysql`, `session`, `tokenizer`, dan `xml`.
- Composer 2.
- MySQL 8+ atau MariaDB 10.6+ (XAMPP/Laragon).

## Menyiapkan database dengan phpMyAdmin

1. Jalankan MySQL dari XAMPP/Laragon dan buka `http://localhost/phpmyadmin`.
2. Pilih **Import**, lalu pilih `database/miong_petshop.sql`. File ini membuat database `miong_petshop`, semua tabel dan relasinya, serta menandai migration agar cocok dengan Laravel.
3. Alternatif: buat database bernama `miong_petshop` dengan collation `utf8mb4_unicode_ci`; Laravel akan membuat tabel saat langkah migrasi di bawah.
4. Salin `.env.example` menjadi `.env`, lalu sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` dengan konfigurasi MySQL lokal.

> File SQL menghapus dan membuat ulang tabel pada database `miong_petshop`. Jangan impor ke database yang berisi data penting.

## Instalasi dan menjalankan aplikasi

Dari folder proyek:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Di PowerShell, perintah salin file juga dapat ditulis `Copy-Item .env.example .env`. Bila memakai langkah impor SQL, `php artisan migrate` aman dijalankan karena tabel migration sudah disertakan; `--seed` membuat akun contoh, kategori, serta produk katalog.

Buka `http://127.0.0.1:8000`. Jangan arahkan Apache ke folder root proyek; untuk hosting, document root harus menunjuk ke folder `public`.

### Asisten AI open-source lokal (Ollama)

Asisten chat menggunakan API lokal [Ollama](https://ollama.com/download/windows) dengan model instruksi Qwen2.5 3B. Tidak perlu API key atau mengirim chat ke penyedia AI eksternal. Pasang Ollama pada komputer/server yang menjalankan Laravel, lalu unduh model sekali:

```powershell
ollama pull qwen2.5:3b
```

Pastikan Ollama sedang berjalan. Tambahkan pengaturan berikut ke `.env` (nilai bawaan aplikasi sudah sesuai untuk Ollama lokal), lalu bersihkan cache konfigurasi Laravel:

```dotenv
AI_DRIVER=ollama
OLLAMA_BASE_URL=http://127.0.0.1:11434
OLLAMA_MODEL=qwen2.5:3b
AI_TIMEOUT=90
```

```bash
php artisan config:clear
```

Laravel mengirim percakapan ke endpoint lokal `http://127.0.0.1:11434/api/chat`; endpoint aplikasi untuk widget adalah `POST /asisten/chat`. Jika Laravel dan Ollama berada di mesin berbeda, isi `OLLAMA_BASE_URL` dengan alamat server Ollama yang hanya dapat diakses jaringan tepercaya. Asisten menggunakan katalog produk aktif dari database, tetapi tidak melakukan pencarian web atau memberikan sitasi sumber.

### Menjalankan lokal tanpa MySQL (Windows)

Jika PHP CLI dan Composer sudah tersedia, siapkan `.env` dan `APP_KEY` seperti langkah instalasi, lalu jalankan dari PowerShell:

```powershell
powershell -ExecutionPolicy Bypass -File .\run-local.ps1
```

Script ini mengaktifkan ekstensi SQLite yang tersedia di folder `ext` milik PHP, menyiapkan `database/miong-local.sqlite`, menjalankan migrasi dan seeder, lalu membuka server lokal. Pengaturan `.env` MySQL tidak diubah. Database SQLite lokal diabaikan Git. Tekan `Ctrl+C` untuk menghentikan server.

### Database melalui migrasi Laravel

Untuk pilihan ini, buat database kosong melalui phpMyAdmin terlebih dahulu, atur `.env`, lalu jalankan:

```bash
php artisan migrate --seed
```

Gunakan `php artisan migrate:fresh --seed` hanya untuk menghapus dan membangun ulang seluruh tabel beserta data lokal.

### Akun demo

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Admin | `admin1909@gmail.com` | `12345678` |
| Pelanggan | `pelanggan@miong.test` | `password` |

Akun demo hanya untuk pengembangan lokal. Ganti/hapus akun dan kata sandi contoh sebelum aplikasi dipublikasikan.

## Fitur yang tersedia

- Beranda, daftar produk, pencarian dan filter kategori, detail produk.
- Daftar akun pelanggan, login, logout, serta pembatasan akses admin.
- Keranjang pelanggan dan checkout dengan validasi ketersediaan serta penguncian stok dalam transaksi database.
- Daftar/detail pesanan dan unggah bukti transfer.
- Panel admin untuk mengelola kategori, produk, status pesanan, dan laporan/cetak penjualan.
- Unggah gambar disimpan di disk publik; foto bawaan tersedia ketika produk belum mempunyai gambar.
- Katalog hanya menampilkan kebutuhan kucing, termasuk makanan, snack, aksesoris, mainan, perawatan, kebersihan, serta kandang dan tempat tidur. Ongkir checkout adalah Rp1.000 untuk setiap rentang jarak hingga 10 km, dihitung dari jarak garis lurus pet shop ke titik tujuan.

### Pengaturan lokasi dan ongkir

Isi titik koordinat toko pada `.env` sebelum pelanggan checkout. Koordinat dapat diambil dari Google Maps (klik kanan titik toko, lalu salin angka latitude dan longitude).

```dotenv
MIONG_SHOP_LATITUDE=5.2163703
MIONG_SHOP_LONGITUDE=97.06061035
MIONG_SHIPPING_FEE_PER_10KM=1000
MIONG_SHIPPING_MAX_DISTANCE_KM=100
```

Koordinat bawaan menunjuk MIONG CAT GALLERY di Batuphat Timur, Lhokseumawe. Ongkir dihitung server dan disimpan bersama pesanan. Jarak sampai 10 km dikenai Rp1.000, 10,01–20 km Rp2.000, dan seterusnya; jarak yang dipakai adalah jarak garis lurus, bukan jarak rute jalan. Peta checkout menggunakan Leaflet dan tile OpenStreetMap sehingga memerlukan koneksi internet.

## Perintah pemeriksaan

```bash
php artisan route:list
php artisan test
```

Pastikan server MySQL aktif saat menjalankan migrasi, seeder, atau memakai halaman katalog yang membaca database.
