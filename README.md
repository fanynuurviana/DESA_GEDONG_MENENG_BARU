# Website Profil Kelurahan Gedong Meneng Baru

Website profil One-Page untuk Kelurahan Gedong Meneng Baru, Kecamatan Rajabasa, Kota Bandar Lampung. Identitas visual memakai navy, biru, krem, dan putih. Data wilayah, kontak, berita, dan dokumentasi yang belum terverifikasi ditandai sebagai placeholder.

## Teknologi

- PHP 8.1 atau lebih baru, tanpa framework dan tanpa database.
- HTML semantik dan CSS responsif.
- Inter dari Google Fonts dengan fallback system sans-serif.
- JavaScript untuk navigasi, indikator bagian aktif, dan lightbox galeri.
- SVG untuk ilustrasi dan placeholder ringan.

## Struktur folder

- `index.php`: halaman One-Page.
- `components/header.php`: metadata, stylesheet, dan judul dokumen.
- `components/navbar.php`: navigasi utama.
- `components/footer.php`: navigasi dan kontak footer.
- `data/contact.php`: alamat, kontak, dan URL Google Maps Embed.
- `data/news.php`: data berita statis.
- `pages/berita.php`: halaman detail berita.
- `assets/css/main.css`: gaya dan breakpoint responsif.
- `assets/js/main.js`: navigasi dan lightbox.
- `assets/images/`: foto dan ilustrasi.
- `README.md`: panduan proyek.

## Menjalankan di Laragon

1. Letakkan folder proyek di `C:\laragon\www\DESA_GEDONG_MENENG_BARU`.
2. Jalankan Apache dari Laragon.
3. Buka `http://localhost/DESA_GEDONG_MENENG_BARU/`.

Proyek tidak memerlukan proses instalasi dependency atau database.

## Memperbarui informasi

- **Kontak dan peta:** ubah nilai di `data/contact.php` setelah alamat, nomor resmi, email, dan titik kantor dikonfirmasi. `google_maps_embed_url` hanya menerima URL HTTPS dari `www.google.com` atau `maps.google.com`. Tombol pencarian Maps tetap mencari nama wilayah, bukan alamat kantor.
- **Berita:** tambahkan item ke array di `data/news.php` dengan `slug`, `title`, `date` (`YYYY-MM-DD` atau `null`), `summary`, `image`, `image_alt`, dan `content`. Berita bertanggal otomatis tampil dari yang terbaru. Buat slug unik untuk setiap berita.
- **Profil, pemerintahan, dan potensi:** perbarui placeholder di `index.php` hanya dengan data yang sudah dikonfirmasi pihak Kelurahan.
- **Judul dan deskripsi SEO:** nilai default ada di `components/header.php`; judul dan deskripsi halaman detail berita diatur di `pages/berita.php`.

## Mengganti foto

1. Simpan foto terverifikasi di `assets/images/`. Optimalkan sebelum ditambahkan; WebP atau JPEG dengan dimensi sesuai tampilan lebih ringan daripada foto kamera asli. Placeholder SVG bawaan berukuran kecil.
2. **Berita:** isi properti `image` di `data/news.php`, misalnya `assets/images/berita-rapat.webp`, dan isi `image_alt`.
3. **Galeri:** isi properti `image` pada item `$galleryItems` di `index.php`; gunakan path relatif dari root proyek, misalnya `assets/images/kegiatan-warga.webp`. Isi/cocokkan keterangan foto.
4. **Beranda:** ganti sumber gambar `assets/images/home-banner.svg` pada elemen hero di `index.php`, sesuaikan teks alternatif, dan perbarui keterangannya.
5. **Pemerintahan dan potensi:** ganti elemen placeholder di kartu terkait dengan elemen `<img>` yang memiliki teks alternatif sesuai isi foto.

Jangan menampilkan foto atau keterangan yang seolah mendokumentasikan Kelurahan jika sumber dan izinnya belum jelas.

## Persiapan hosting PHP

1. Pastikan hosting mendukung PHP 8.1+ dan mengarahkan document root ke folder proyek.
2. Unggah file PHP, `components/`, `data/`, dan `assets/` melalui panel hosting atau SFTP. Pertahankan struktur folder dan pastikan server memakai `index.php` sebagai halaman awal.
3. Jika dipasang dalam subfolder, uji semua tautan aset dan navigasi pada URL subfolder tersebut.
4. Aktifkan HTTPS, lalu periksa halaman utama, halaman detail berita, CSS, JavaScript, dan gambar dari domain hosting.
5. Isi data kontak/peta hanya setelah konfirmasi resmi. Periksa kembali placeholder, tautan, dan tampilan smartphone sebelum membagikan alamat situs.

Tidak ada deployment yang dilakukan sebagai bagian dari persiapan ini.
