# LaundryKita

**Aplikasi operasional laundry antar jemput untuk area sekitar Kampus PNL, Lhokseumawe.** Proyek semester 3 yang dikembangkan kembali sebagai aplikasi full-stack berbasis Laravel.

## Deskripsi singkat untuk kartu proyek

LaundryKita menghubungkan pemesanan jemput pelanggan dengan pekerjaan di loket laundry. Dari satu nomor pesanan, petugas dapat mencatat hasil timbang, memperbarui tahap pencucian, memeriksa bukti transfer, dan mencetak struk. Pemilik usaha dapat melihat penerimaan jasa dan ongkos jemput menurut bulan pembayaran.

## Studi kasus

Pada laundry kiloan, pelanggan memesan sebelum berat cucian diketahui. Ia perlu tahu berapa ongkos jemput ke rumahnya, sementara petugas baru bisa menetapkan total saat cucian tiba. LaundryKita menangani dua momen tersebut dalam catatan pesanan yang sama.

Saya mengembangkan kembali proyek semester 3 ini dengan mengikuti perjalanan satu pesanan dari rumah pelanggan hingga loket. Di halaman pelanggan, katalog menunjukkan tarif dan satuan setiap layanan. Setelah memilih area, pelanggan langsung melihat ongkos jemput. Petugas menerima alamat dan tarif yang berlaku pada pesanan tersebut, termasuk ketika pelanggan lama memakai alamat yang berbeda.

Di loket, hasil timbang menentukan tagihan akhir. Status pengerjaan membantu petugas membedakan cucian yang masih mengantre, sedang dicuci, siap diambil, dan sudah diserahkan. Pembayaran memiliki status tersendiri. Pelanggan dapat mengirim bukti transfer melalui tautan tagihan, lalu petugas memeriksa bukti sebelum mencatat pelunasan. Laporan bulanan memisahkan penerimaan jasa dari ongkos jemput dan dapat diunduh sebagai PDF.

## Kontribusi teknis

- Merancang dua antarmuka berbahasa Indonesia untuk kebutuhan pelanggan dan petugas, termasuk tampilan ponsel serta mode gelap.
- Memperbarui backend dari Laravel 12 ke Laravel 13. Menyatukan perhitungan tagihan dan menyimpan tarif per transaksi agar riwayat tetap bisa dibaca setelah katalog berubah.
- Mengaitkan pencatatan pembayaran dengan waktu pelunasan dalam laporan, serta menjaga agar satu pesanan jemput hanya dapat ditimbang sekali.
- Menyiapkan database demonstrasi terpisah, menguji alur melalui browser, dan menambahkan tes regresi untuk kondisi yang memengaruhi nilai tagihan dan riwayat pesanan.

## Bahasa, framework, dan tools

| Kelompok | Teknologi yang digunakan |
| --- | --- |
| Bahasa | PHP, JavaScript, HTML, CSS, SQL |
| Framework dan tampilan | Laravel 13, Eloquent, Blade, Tailwind CSS 3 |
| Penyimpanan | MySQL untuk data aplikasi lokal, SQLite untuk demo dan tes |
| Dokumen | Dompdf untuk ekspor laporan, fitur cetak browser untuk struk |
| Build dan pengembangan | Laragon, Composer, npm, Vite, PostCSS, Artisan |
| Pengujian | PHPUnit, Laravel Pint, Playwright dan Google Chrome |

## Galeri

Gambar berikut diambil dari aplikasi yang berjalan. Nama pelanggan, nomor kontak, jumlah transaksi, dan nilai penerimaan pada versi baru merupakan data demonstrasi. Gambar pakaian pada halaman depan adalah ilustrasi yang dibuat dengan ImageGen. Foto tersebut tidak menggambarkan lokasi usaha tertentu.

| Gambar | Caption siap pakai |
| --- | --- |
| [Beranda pelanggan](01-beranda.png) | Katalog laundry dan pemesanan jemput di sekitar Buket Rata. |
| [Formulir penjemputan](02-penjemputan.png) | Pelanggan melihat tarif layanan dan ongkos area sebelum mengirim permintaan. |
| [Ringkasan loket](03-ringkasan-loket.png) | Petugas memantau antrean jemput, cucian siap diambil, dan volume pesanan 30 hari. |
| [Daftar pesanan](04-daftar-pesanan.png) | Pencarian berdasarkan nomor pesanan atau pelanggan, dengan filter tahap pengerjaan. |
| [Detail pesanan](05-detail-pesanan.png) | Rincian layanan, tarif, ongkos, pembayaran, dan tindakan berikutnya dalam satu halaman. |
| [Laporan bulanan](06-laporan-bulanan.png) | Penerimaan jasa dan ongkos jemput dari transaksi lunas pada periode terpilih. |
| [Beranda ponsel](07-beranda-mobile.png) | Tampilan pelanggan pada lebar 390 piksel. |
| [Loket ponsel](08-loket-mobile.png) | Ringkasan operasional dengan navigasi yang dapat dibuka dari ponsel. |
| [Versi semester 3](00-versi-semester-3.png) | Halaman pemesanan asli sebelum perombakan, untuk perbandingan desain. |

Untuk portofolio dengan ruang terbatas, gunakan **beranda**, **ringkasan loket**, dan **laporan bulanan**. Ketiganya memperlihatkan sisi pelanggan, pekerjaan petugas, dan hasil pencatatan keuangan.

## Cakupan demonstrasi

Alur yang dicoba berjalan di lingkungan lokal. Konfirmasi pembayaran dilakukan manual oleh petugas. Tombol WhatsApp menyiapkan pesan dan tautan tagihan. Pengiriman pesan tetap dilakukan oleh penggunanya. Belum ada pengukuran penggunaan oleh pelanggan atau dampak bisnis di lapangan.

Saat revisi ini diperiksa, 30 tes otomatis lulus dengan 135 assertion. Alur jemput, pembelian jasa di loket, unggah bukti, perubahan tahap, cetak struk, dan unduh laporan juga diperiksa melalui Chrome. Enam screenshot versi baru merekam antarmuka desktop, dua lainnya merekam tampilan ponsel.
