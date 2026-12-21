# Tugas 2 — Program Menghitung Diskon PHP

Program PHP sederhana untuk menghitung diskon berdasarkan total belanja dan menampilkan jumlah yang harus dibayar.

## Identitas

- **Nama:** Idham Al Hamasah
- **NPM:** 2514101025
- **Program Studi:** Informatika
- **Mata Kuliah:** Pengembangan Aplikasi Berbasis Web
- **Judul:** Function PHP untuk Menghitung Diskon

## Ketentuan Diskon

| Total Belanja | Persentase Diskon |
|---|---:|
| Rp100.000 atau lebih | 10% |
| Rp50.000 sampai kurang dari Rp100.000 | 5% |
| Kurang dari Rp50.000 | 0% |

## Konsep yang Digunakan

- Function PHP
- Parameter dan nilai kembalian dengan `return`
- Percabangan `if` dan `elseif`
- Variabel
- Perhitungan aritmatika
- Format angka menggunakan `number_format()`
- Output menggunakan `echo`

## Cara Kerja

1. Menentukan nilai awal `totalBelanja`.
2. Memanggil function `hitungDiskon($totalBelanja)`.
3. Function memilih persentase diskon berdasarkan total belanja.
4. Menghitung nilai diskon dan total pembayaran.
5. Menampilkan hasil dalam format mata uang rupiah.

## Contoh Nilai

File `hitung_diskon.php` saat ini menggunakan nilai contoh:

```php
$totalBelanja = 980000;
```

Hasil eksekusi:

```text
Total belanja: Rp. 980.000
Diskon: Rp. 98.000
Total yang harus dibayar: Rp. 882.000
```

## Cara Menjalankan

### Menggunakan terminal

Pastikan PHP telah tersedia pada terminal:

```powershell
php --version
```

Masuk ke folder project dan jalankan file:

```powershell
cd "PABW/tugas 2"
php hitung_diskon.php
```

### Menggunakan XAMPP

1. Letakkan folder project di dalam `C:\xampp\htdocs\`.
2. Jalankan Apache dari XAMPP Control Panel.
3. Buka:

   ```text
   http://localhost/tugas%202/hitung_diskon.php
   ```

## Struktur Folder

```text
tugas 2/
├── hitung_diskon.php
└── README.md
```
