# Panduan Pengguna MIONG Pet Shop

Panduan ini menjelaskan cara berbelanja dan mengelola toko MIONG Pet Shop. Tampilan menu dapat sedikit berbeda pada layar ponsel dan komputer.

## Daftar isi

1. [Mulai menggunakan situs](#mulai-menggunakan-situs)
2. [Panduan pelanggan](#panduan-pelanggan)
3. [Panduan admin](#panduan-admin)
4. [Status pesanan](#status-pesanan)
5. [Bantuan dan pemecahan masalah](#bantuan-dan-pemecahan-masalah)
6. [Catatan penting](#catatan-penting)

## Mulai menggunakan situs

1. Buka alamat situs MIONG Pet Shop yang diberikan oleh admin.
2. Pilih **Produk** untuk melihat katalog, atau gunakan **Beranda** untuk kembali ke halaman utama.
3. Pengunjung dapat melihat produk tanpa masuk. Untuk menyimpan keranjang, checkout, melihat pesanan, dan menulis ulasan, buat akun atau masuk terlebih dahulu.

### Membuat akun

1. Pilih **Daftar**.
2. Isi nama lengkap dan email. Nomor telepon boleh dikosongkan saat pendaftaran; nomor penerima tetap diminta saat checkout.
3. Buat kata sandi sekurang-kurangnya 8 karakter, lalu masukkan ulang pada kolom konfirmasi.
4. Pilih **Buat akun**. Setelah akun dibuat, situs akan masuk ke akun tersebut.

### Masuk dan keluar

- Pilih **Masuk**, lalu isi email dan kata sandi.
- Pilih **Keluar** pada menu untuk mengakhiri sesi, terutama saat menggunakan perangkat bersama.
- Jika kata sandi admin perlu diganti, admin dapat mengubahnya melalui menu **Admin → Profil**.

## Panduan pelanggan

### Mencari dan memilih produk

1. Buka **Produk**.
2. Ketik nama produk pada kotak pencarian, pilih kategori, lalu tekan **Cari produk**. Gunakan **Reset** untuk menghapus filter.
3. Buka kartu produk untuk melihat harga, stok, berat, kategori, dan ulasan.
4. Pilih jumlah yang diinginkan, lalu tekan **Tambah ke Keranjang**. Produk yang stoknya habis tidak dapat ditambahkan.

### Mengelola keranjang

1. Buka **Keranjang** dari menu.
2. Periksa nama produk, jumlah, harga, dan subtotal.
3. Ubah jumlah untuk memperbarui pesanan atau hapus produk yang tidak jadi dibeli.
4. Lanjutkan ke checkout setelah isi keranjang sudah benar.

Stok dapat berubah ketika pelanggan lain membuat pesanan. Jika checkout memberi tahu bahwa stok berubah, kembali ke keranjang dan sesuaikan jumlahnya.

### Checkout dan menghitung ongkir

1. Isi nama penerima, nomor telepon aktif, dan alamat lengkap.
2. Tentukan titik tujuan pada peta. Tekan **Gunakan lokasi saya sekarang** dan izinkan akses lokasi, atau klik lokasi secara manual pada peta.
3. Pastikan estimasi jarak dan ongkir tampil. Peta memerlukan koneksi internet; browser biasanya meminta izin lokasi hanya jika tombol lokasi digunakan.
4. Isi kota, kode pos, dan catatan pesanan jika diperlukan. Kota, kode pos, dan catatan bersifat opsional.
5. Pilih metode pembayaran, periksa rincian total, lalu tekan tombol untuk membuat pesanan.

Ongkir dihitung berdasarkan jarak garis lurus dari lokasi toko ke titik yang dipilih. Tarif dan batas jarak mengikuti pengaturan toko. Nilai bawaan project adalah Rp1.000 per kelipatan 10 km dengan jangkauan maksimum 100 km; periksa angka yang ditampilkan sebelum mengonfirmasi pesanan.

### Memilih pembayaran

| Metode | Langkah pelanggan |
| --- | --- |
| **Midtrans** | Setelah pesanan dibuat, ikuti tautan pembayaran dan pilih kanal yang tersedia. Status pembayaran diperbarui setelah konfirmasi dari Midtrans. Metode ini hanya tersedia jika admin sudah mengatur kredensial Midtrans. |
| **Transfer bank** | Hubungi toko melalui WhatsApp untuk meminta nomor rekening resmi. Setelah transfer, buka detail pesanan dan unggah bukti pembayaran JPG, PNG, atau WebP (maksimal 4 MB). Bukti menunggu pemeriksaan admin. |
| **COD (bayar di tempat)** | Siapkan uang sebesar total pesanan untuk dibayarkan kepada kurir saat pesanan diterima. |

Jangan mentransfer ke rekening yang tidak diberikan atau dikonfirmasi oleh toko. Simpan nomor pesanan untuk memudahkan komunikasi dengan admin.

### Melihat dan mengelola pesanan

1. Buka **Pesanan** untuk melihat nomor pesanan, tanggal, total, metode pembayaran, dan status.
2. Pilih **Detail** untuk melihat produk, alamat, rincian biaya, serta langkah pembayaran yang masih diperlukan.
3. Untuk pesanan transfer yang masih menunggu, unggah atau ganti bukti pembayaran dari halaman detail.
4. Pilih **Beli Lagi** untuk memasukkan kembali produk yang masih aktif dan tersedia ke keranjang. Produk yang tidak tersedia akan dilewati.

### Memberi ulasan

Pelanggan dapat memberi atau memperbarui nilai 1–5 bintang dan komentar pada halaman produk setelah pesanan yang berisi produk tersebut berstatus **Selesai**.

### Asisten MIONG

Gunakan tombol **Chat MIONG** untuk bertanya tentang produk, stok, harga, atau ongkir apabila layanan asisten sudah dikonfigurasi. Jawaban otomatis dapat keliru. Untuk informasi kesehatan hewan, konsultasikan dengan dokter hewan.

## Panduan admin

Masuk menggunakan akun admin yang disiapkan untuk toko. Akun admin berbeda dari akun pelanggan biasa. Setelah masuk, pilih **Admin** untuk membuka dashboard.

### Dashboard dan menu admin

Dashboard menampilkan ringkasan produk, pelanggan, pesanan, dan penjualan. Menu admin meliputi **Dashboard**, **Kategori**, **Produk**, **Pesanan**, **Laporan**, dan **Profil**.

### Mengelola kategori

1. Buka **Kategori**, lalu pilih **Tambah kategori**.
2. Isi nama kategori. Slug boleh dikosongkan agar dibuat otomatis. Deskripsi bersifat opsional.
3. Simpan kategori. Gunakan tombol edit untuk memperbarui kategori.
4. Hapus kategori hanya jika memang tidak diperlukan. Periksa hubungan kategori dengan produk sebelum menghapus.

### Mengelola produk

1. Buka **Produk**, lalu pilih **Tambah produk**.
2. Pilih kategori dan isi nama, harga, stok, berat dalam gram, serta deskripsi.
3. Slug boleh dikosongkan agar dibuat otomatis dari nama produk.
4. Unggah foto JPG, PNG, atau WebP maksimal 4 MB bila diperlukan.
5. Pastikan **Produk aktif dan terlihat di toko** dicentang, lalu simpan.
6. Edit produk untuk mengubah harga, stok, kategori, deskripsi, foto, atau status aktif. Produk nonaktif tidak tampil sebagai barang yang dapat dibeli.

Perbarui stok setelah menerima atau mengirim barang. Stok berkurang ketika pesanan dibuat dan dikembalikan jika admin membatalkan pesanan melalui alur status yang tersedia.

### Mengelola pesanan

1. Buka **Pesanan** dan gunakan filter status bila diperlukan.
2. Buka detail untuk memeriksa data penerima, alamat, item, total, metode pembayaran, dan bukti transfer.
3. Verifikasi pembayaran terlebih dahulu sebelum mengubah status menjadi **Dibayar**. Untuk transfer manual, periksa bukti dan konfirmasi penerimaan dana.
4. Perbarui status sesuai keadaan pesanan. Aplikasi hanya mengizinkan perpindahan status tertentu.

Perpindahan status yang tersedia:

| Status saat ini | Status berikutnya yang diizinkan |
| --- | --- |
| Menunggu (`pending`) | Dibayar, Diproses, atau Dibatalkan |
| Dibayar (`paid`) | Diproses atau Dibatalkan |
| Diproses (`processing`) | Dikirim atau Dibatalkan |
| Dikirim (`shipped`) | Selesai |
| Selesai atau Dibatalkan | Tidak dapat diubah lagi |

Jangan menandai pesanan sebagai dibayar sebelum dana benar-benar diterima atau konfirmasi Midtrans tersedia.

### Membuka laporan

1. Buka **Laporan**.
2. Tentukan tanggal awal dan akhir, lalu pilih **Tampilkan**.
3. Gunakan **Cetak** untuk membuka tampilan laporan yang siap dicetak.

Laporan penjualan menghitung pesanan berstatus Dibayar, Diproses, Dikirim, atau Selesai.

### Mengubah profil admin

Buka **Profil** untuk memperbarui nama, email, nomor telepon, alamat, atau kata sandi. Kosongkan kedua kolom kata sandi jika tidak ingin menggantinya. Kata sandi baru harus sekurang-kurangnya 8 karakter dan perlu dikonfirmasi.

## Status pesanan

| Status | Arti |
| --- | --- |
| **Menunggu** | Pesanan baru dibuat; pembayaran atau verifikasi masih diperlukan sesuai metode yang dipilih. |
| **Dibayar** | Pembayaran telah dikonfirmasi. |
| **Diproses** | Toko sedang menyiapkan pesanan. |
| **Dikirim** | Pesanan telah diserahkan untuk pengiriman. |
| **Selesai** | Pesanan telah ditandai selesai oleh admin. |
| **Dibatalkan** | Pesanan dibatalkan. Stok produk dikembalikan oleh sistem. |

## Bantuan dan pemecahan masalah

| Kendala | Yang dapat dilakukan |
| --- | --- |
| Tidak bisa menambahkan barang | Masuk ke akun dan periksa apakah produk aktif serta stoknya tersedia. |
| Checkout menolak stok | Kembali ke keranjang, kurangi jumlah atau hapus produk yang habis, lalu coba lagi. |
| Ongkir belum muncul | Pilih titik pada peta. Jika peta tidak tampil, periksa koneksi internet. Izin GPS hanya diperlukan untuk tombol lokasi otomatis. |
| Tautan Midtrans tidak tersedia | Hubungi admin; kredensial Midtrans mungkin belum diatur atau layanan pembayaran sedang bermasalah. Transfer bank atau COD dapat dipilih jika tersedia. |
| Bukti transfer gagal diunggah | Pastikan file berupa JPG, PNG, atau WebP dan ukurannya tidak lebih dari 4 MB. |
| Status pembayaran belum berubah | Periksa detail pesanan dan hubungi admin dengan nomor pesanan serta bukti pembayaran. |

Untuk bantuan toko, gunakan tautan WhatsApp pada situs. Sertakan nomor pesanan dan jangan mengirim kata sandi akun.

## Catatan penting

- Pastikan alamat, nomor telepon, titik peta, dan total sudah benar sebelum membuat pesanan.
- Jangan membagikan kata sandi akun, tautan pembayaran pribadi, atau informasi sensitif kepada orang lain.
- Kredensial Midtrans dan akun admin hanya boleh dikelola oleh pemilik/admin toko.
- Akun contoh untuk pengembangan lokal tidak ditujukan untuk penggunaan di situs publik.
- Simpan nomor pesanan sampai barang diterima dan transaksi selesai.
