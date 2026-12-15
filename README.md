# LaundryKita

Aplikasi web untuk layanan laundry antar jemput di sekitar Kampus Politeknik Negeri Lhokseumawe (PNL), Buket Rata. Pelanggan dapat memilih layanan dan mengetahui ongkos jemput sebelum memesan. Di loket, petugas menggunakan pesanan yang sama untuk mencatat hasil timbang, mengikuti tahap pencucian, menerima pembayaran, dan mencetak struk.

Proyek ini berawal dari tugas semester 3. Versi ini memperbarui antarmuka pelanggan dan petugas, menaikkan backend dari Laravel 12 ke Laravel 13, serta memperbaiki pencatatan tarif, alamat jemput, dan tanggal pelunasan.

[**Coba LaundryKita langsung**](https://laundrykita-ibra-demo.vercel.app/) · [Dashboard petugas](https://laundrykita-ibra-demo.vercel.app/dashboard)

## Coba tanpa instalasi

1. Pilih **Pesan penjemputan**, lalu pilih layanan dan area untuk melihat ongkos jemput.
2. Isi data fiktif, misalnya Bima, 080000002111 dan Jalan Contoh 12. Kirim permintaan dan catat nomor pesanan.
3. Buka [daftar penjemputan](https://laundrykita-ibra-demo.vercel.app/pickups) di browser yang sama. Cari pesanan tadi dan coba catat hasil timbang.

Demo memberi akses petugas tanpa login. Data contoh bersifat sementara dan dapat kembali ke kondisi awal saat server berganti. Jangan masukkan data pribadi atau melakukan transfer. Unggahan bukti bayar dinonaktifkan dan pesanan tidak diteruskan ke kurir.

![Halaman pelanggan LaundryKita](docs/portfolio/01-beranda.png)



## Alur aplikasi

1. **Pesanan jemput.** Pelanggan memilih layanan dan desa, mengisi nomor WhatsApp dan alamat, lalu menerima nomor pesanan. Ongkos mengikuti area yang dipilih. Berat dan total tagihan baru ditetapkan saat cucian diterima.
2. **Pesanan loket.** Petugas juga bisa mencatat cucian yang dibawa langsung. Tarif mengikuti layanan, dengan satuan kilogram, potong, atau meter. Layanan per potong memerlukan jumlah bulat.
3. **Pengerjaan.** Pesanan yang sudah ditimbang masuk antrean. Petugas memulai pencucian, menandai cucian siap diambil, kemudian mencatat penyerahan.
4. **Pembayaran.** Petugas dapat memberikan tautan tagihan melalui WhatsApp. Tautan berlaku tiga hari. Pelanggan dapat mengunggah bukti transfer, lalu petugas mengecek dan mencatat pelunasan. Struk tersedia dalam tampilan khusus cetak.
5. **Pengelolaan.** Ruang petugas menyediakan pencarian pesanan, filter tahap, data pelanggan, pengaturan tarif, grafik volume pesanan 30 hari, dan laporan penerimaan bulanan dengan ekspor PDF.

## Bahasa dan teknologi

| Bagian | Implementasi |
| --- | --- |
| Bahasa | PHP, JavaScript, HTML, CSS, dan SQL |
| Backend | Laravel 13, Eloquent ORM, validasi request, autentikasi sesi dari Laravel Breeze |
| Frontend | Blade untuk HTML dari server, CSS responsif, Tailwind CSS 3 dan JavaScript untuk pemilihan layanan, estimasi biaya, navigasi ponsel, dan tema |
| Data | MySQL di Laragon. Demo berjalan di SQLite. Pengujian fitur menggunakan SQLite dalam memori |
| Aset | Vite 7, PostCSS, font lokal DM Sans dan Playfair Display, foto ilustrasi lokal dalam format WebP |
| Dokumen | Dompdf untuk laporan bulanan, dialog cetak browser untuk struk |
| Alat pengembangan | Composer, npm, Artisan, Laravel Pint, PHPUnit 12, Chrome dan Playwright untuk pengujian alur serta screenshot |

## Menjalankan proyek

Gunakan PHP 8.3 atau lebih baru dalam seri 8, Composer 2, serta Node.js 22.12+ atau Node.js 24. Aktifkan ekstensi PHP yang diminta Composer, termasuk PDO untuk database pilihan. Pengujian gambar dan suite lokal juga menggunakan GD dan PDO SQLite.

Di PowerShell, jalankan dari direktori proyek.

```powershell
cd C:\laragon\www\laundry-app
composer install
npm ci
npm run build
```

**Untuk instalasi baru**, siapkan konfigurasi dan kunci aplikasi sekali saja. Pada proyek lama yang sudah mempunyai `.env` dan `APP_KEY`, lanjutkan langsung ke pilihan demo atau database utama.

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

### Demo portofolio

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\demo.ps1
```

Buka **http://127.0.0.1:8095**. Pada penggunaan pertama, terminal meminta nama, email, dan kata sandi petugas demo. Skrip menyiapkan `database/laundry-portfolio.sqlite` dengan katalog, area, pelanggan fiktif, dan aktivitas 30 hari. Penggunaan berikutnya mempertahankan perubahan pada database demo. Tekan Ctrl+C untuk menghentikan server.

### Database utama di Laragon

Atur koneksi MySQL pada `.env` dan pastikan database tujuan sudah tersedia. Untuk instalasi SQLite baru, pilih `DB_CONNECTION=sqlite` dan buat file `database/database.sqlite` jika belum ada.

```powershell
php artisan migrate
php artisan serve --host=127.0.0.1 --port=8000
```

Buka **http://127.0.0.1:8000**. Pada instalasi kosong, jalankan `php artisan db:seed` untuk katalog awal dan area jemput, kemudian `php artisan laundry:operator` untuk membuat akun petugas. Akun yang sudah ada tetap bisa masuk. Untuk memakai Apache Laragon, arahkan document root ke direktori `public`.

Konfigurasi `LAUNDRY_BANK_NAME`, `LAUNDRY_BANK_ACCOUNT`, dan `LAUNDRY_BANK_HOLDER` menentukan informasi rekening pada tagihan. Jika belum diisi, halaman mengarahkan pelanggan untuk menghubungi petugas. Pemulihan kata sandi melalui email memerlukan mailer yang dikonfigurasi.

## Keputusan teknis

- **Satu transaksi untuk satu layanan.** Sistem menyimpan nama pemesan, area, alamat jemput, nama layanan, satuan, tarif, dan ongkos pada saat pemesanan. Pembaruan katalog berlaku untuk pesanan berikutnya.
- **Pelunasan terpisah dari pengerjaan.** Mengunggah bukti transfer tidak mengubah status pembayaran. Petugas yang mengonfirmasi pelunasan. Perubahan tahap dan hasil timbang menggunakan transaksi database dengan pemeriksaan status saat penyimpanan.
- **Laporan memakai waktu pembayaran dalam WIB.** Tagihan senilai Rp23.000 untuk 4 kg dengan tarif Rp5.000 dan ongkos Rp3.000 dicatat sebagai Rp20.000 jasa dan Rp3.000 ongkos. Untuk transaksi lunas lama yang tidak menyimpan tanggal bayar, laporan memakai tanggal pesanan sebagai pendekatan. Migrasi mengambil label layanan dan pelanggan lama dari data yang tersedia saat migrasi.
- **Akses petugas.** Akun petugas dibuat dari terminal. Bukti baru disimpan pada disk privat. Rute petugas dapat membaca bukti lama. Apache dan router bawaan proyek untuk Artisan membatasi akses langsung ke `/storage/payment_proofs/`. Jika memakai server web lain, terapkan pembatasan direktori yang setara.

## Verifikasi

```powershell
php artisan test
npm run build
composer audit --locked
npm audit
```

Suite mencakup autentikasi, profil, pesanan ulang dengan alamat berbeda, snapshot tarif, validasi jumlah per potong, penimbangan ulang, urutan tahap, unggah privat, kedaluwarsa tautan tagihan, penghapusan data yang masih dipakai, serta pergantian bulan dalam WIB. Galeri berasal dari aplikasi yang berjalan di Chrome dengan data demonstrasi.

## Struktur yang relevan

| Lokasi | Isi |
| --- | --- |
| `routes/web.php`, `routes/auth.php` | Halaman publik, tautan tagihan, dan rute petugas |
| `app/Http/Controllers`, `app/Models` | Proses pesanan, pembayaran, laporan, pelanggan, dan katalog |
| `resources/views`, `resources/css`, `resources/js` | Antarmuka pelanggan, loket, serta tata letak dokumen |
| `database/migrations`, `database/seeders` | Skema, migrasi data lama, katalog, dan fixture untuk demo |
| `tests/Feature/LaundryWorkflowTest.php` | Pengujian regresi alur laundry |
| `docs/portfolio` | Screenshot asli aplikasi dan naskah untuk portofolio |
