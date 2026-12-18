# Website Wisata Gunung Bromo

Pengembangan project Tugas 1 menjadi aplikasi pemesanan wisata dengan PHP Native dan MariaDB. Redesign mengikuti [DESIGN.md](./DESIGN.md): palet bumi forest/sand/clay, Barlow Condensed dan DM Sans, layout editorial, serta navigasi mobile. Beranda tetap memakai foto lokal, slideshow, galeri, peta, video, dan konten wisata yang sudah ada.

## Fitur

- Informasi dan paket wisata yang dibaca dari tabel `paket_wisata`.
- Form pemesanan dengan kalkulasi harga langsung di browser dan validasi ulang di PHP.
- Daftar pesanan, edit, dan hapus dengan konfirmasi.
- Prepared statements, escaping HTML, dan perlindungan CSRF pada form perubahan data.

Tarif layanan: penginapan Rp1.000.000, transportasi Rp1.200.000, dan makanan Rp500.000. Harga paket adalah jumlah tarif layanan yang dipilih; tagihan = harga paket × hari × peserta.

## Menjalankan dengan XAMPP

1. Salin folder `tugas 1` ke `C:\xampp\htdocs\wisata-bromo` (atau gunakan folder project ini langsung di dalam `htdocs`).
2. Jalankan modul **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, pilih **Import**, lalu impor `database.sql`. SQL tersebut membuat database `wisata_bromo`, kedua tabel, relasi, dan tiga paket awal.
4. Periksa `config/database.php`. Default XAMPP adalah host `localhost`, user `root`, dan password kosong. Sesuaikan jika kredensial MySQL lokal berbeda.
5. Buka `http://localhost/wisata-bromo/` (sesuaikan segmen URL dengan nama folder di `htdocs`).

Jangan membuka halaman PHP langsung sebagai file lokal (`file://`); jalankan melalui Apache agar PHP dan database berfungsi. Peta, YouTube, dan tautan media sosial memerlukan koneksi internet.

## Halaman aplikasi

- `index.php` — beranda lama dan paket wisata.
- `pemesanan.php` — form pemesanan.
- `daftar_pesanan.php` — data pesanan dari MariaDB.
- `edit_pesanan.php` — form edit.
- `hapus_pemesanan.php` — konfirmasi dan penghapusan.

## Struktur

```text
tugas 1/
├── config/database.php
├── css/                  # Gaya project lama, komponen aplikasi, dan redesign.css
├── database.sql
├── images/               # Foto Bromo project lama
├── includes/             # Fungsi, header, footer, dan form bersama
├── js/                   # Interaksi lama dan kalkulator harga
├── index.php
├── pemesanan.php
├── simpan_pemesanan.php
├── daftar_pesanan.php
├── edit_pesanan.php
├── update_pesanan.php
└── hapus_pemesanan.php
```
