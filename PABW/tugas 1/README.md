# Tugas 1 — Website Wisata Gunung Bromo

Website informatif untuk memperkenalkan keindahan Gunung Bromo, destinasi wisata di sekitarnya, serta informasi yang membantu pengunjung merencanakan perjalanan.

## Identitas

- **Nama:** Idham Al Hamasah
- **NPM:** 2514101025
- **Program Studi:** Informatika
- **Mata Kuliah:** Pengembangan Aplikasi Berbasis Web
- **Judul:** Website Wisata Gunung Bromo

## Isi Website

- **Beranda** — Pengenalan Bromo dengan slideshow lima foto.
- **Tentang** — Informasi mengenai alam dan budaya kawasan Bromo.
- **Destinasi** — Penanjakan, lautan pasir, dan kawah.
- **Informasi** — Fakta lokasi, fenomena alam, budaya, dan persiapan perjalanan.
- **Peta** — Peta sematan lokasi Gunung Bromo dan tautan ke Google Maps.
- **Paket Wisata** — Pengingat untuk memeriksa tarif dan ketentuan terbaru melalui situs resmi TNBTS.
- **Galeri** — Lima foto lokal yang dapat dibuka dalam tampilan lebih besar.
- **Video** — Video wisata Gunung Bromo melalui YouTube.
- **Media Sosial** — Tautan pencarian konten Bromo di Instagram, Facebook, dan YouTube.

Tautan media sosial pada proyek mengarah ke hasil pencarian publik, bukan akun resmi Gunung Bromo.

## Fitur

- Navigasi antarbagian dan penanda bagian yang sedang aktif.
- Slideshow beranda dengan pergantian otomatis setiap 7,5 detik.
- Tombol jeda dan lanjutkan slideshow.
- Slideshow otomatis berhenti saat tab tidak aktif.
- Slideshow menghormati preferensi `prefers-reduced-motion`.
- Animasi elemen saat digulir.
- Tombol kembali ke atas.
- Galeri dengan dukungan keyboard dan tampilan lightbox.
- Layout responsif untuk desktop, tablet, dan ponsel.

## Teknologi

| Teknologi | Peran |
|---|---|
| HTML5 | Struktur dan konten halaman |
| CSS3 | Tema, layout, animasi, dan responsivitas |
| JavaScript | Slideshow, navigasi aktif, animasi, dan lightbox |

## Cara Menjalankan

1. Buka folder `PABW/tugas 1/`.
2. Buka file `index.html` menggunakan browser.
3. Pastikan perangkat terhubung ke internet untuk memuat Google Maps dan video YouTube.

Opsional, jalankan dengan server lokal agar URL dan fitur browser dapat diuji secara konsisten:

```powershell
cd "PABW/tugas 1"
python -m http.server 8000
```

Kemudian buka `http://localhost:8000/`.

## Struktur Folder

```text
tugas 1/
├── index.html
├── css/
│   ├── style.css
│   ├── sections.css
│   ├── interactions.css
│   └── responsive.css
├── js/
│   └── script.js
├── images/
│   ├── bromo-1.jpg
│   ├── bromo-2.jpg
│   ├── bromo-3.jpg
│   ├── bromo-4.jpg
│   └── bromo-5.jpg
└── README.md
```

## Catatan

- Kondisi cuaca, akses, tarif, dan aturan kunjungan dapat berubah.
- Periksa pengumuman resmi Taman Nasional Bromo Tengger Semeru sebelum melakukan perjalanan.
