# Penjelasan Error — Aplikasi Pendaftaran Siswa

Dokumen ini mencatat masalah pada kode awal tugas, perbaikan yang diterapkan, dan hasil pemeriksaan yang benar-benar dilakukan. Pesan terkait database di bawah merupakan kemungkinan error jika konfigurasi lokal belum benar, bukan klaim bahwa semuanya sudah terjadi pada komputer ini.

## 1. Kesalahan penulisan variabel sekolah

**Kode awal:**

```php
sekolah = $_POST['sekolah_asal'];
```

**Penyebab:** Variabel PHP harus diawali tanda `$`. Tanpa tanda tersebut, baris ini menyebabkan error sintaks saat file diproses.

**Hasil pemeriksaan:** Pada PHP 8.5.12, contoh kode tersebut menghasilkan `Parse error: syntax error, unexpected token "="`. Pesan dan nomor baris dapat berbeda tergantung versi PHP dan letak kode.

**Perbaikan pada aplikasi:** Gunakan nama variabel yang diawali `$`, misalnya:

```php
$sekolahAsal = $_POST['sekolah_asal'] ?? '';
```

## 2. Data formulir mungkin tidak terkirim atau kosong

**Penyebab:** Pada kode awal, data langsung dibaca dari `$_POST`. Jika kolom tidak diisi atau pilihan jenis kelamin tidak dipilih, PHP dapat menampilkan peringatan seperti `Undefined array key`.

**Perbaikan:** Form menggunakan atribut `required`, dan proses PHP memeriksa kembali setiap nilai sebelum menyimpan data. Operator `??` mencegah peringatan ketika suatu key tidak tersedia.

## 3. Database atau tabel belum tersedia

**Pesan yang mungkin muncul:** `Unknown database 'pendaftaran_siswa'` atau `Table 'pendaftaran_siswa.calon_siswa' doesn't exist`.

**Penyebab:** Database dan tabel belum dibuat sebelum formulir dikirim.

**Perbaikan:** Jalankan atau impor `calon_siswa.sql` melalui phpMyAdmin. Script tersebut membuat database `pendaftaran_siswa` dan tabel `calon_siswa`.

## 4. Username atau password database tidak sesuai

**Pesan yang mungkin muncul:** `Access denied for user 'root'@'localhost'`.

**Penyebab:** Nilai server, username, atau password pada `koneksi.php` tidak cocok dengan konfigurasi MySQL setempat.

**Perbaikan:** Sesuaikan pengaturan koneksi di `koneksi.php`. Pada banyak instalasi XAMPP lokal, user default adalah `root` dengan password kosong, tetapi konfigurasi setiap komputer bisa berbeda.

## 5. MySQL belum berjalan atau koneksi gagal

**Gejala:** Aplikasi menampilkan pesan bahwa koneksi database gagal.

**Penyebab:** Service MySQL belum berjalan, atau alamat dan port server tidak sesuai.

**Perbaikan:** Jalankan MySQL dari XAMPP dan periksa kembali konfigurasi koneksi. Detail penyebab dicatat di error log server agar tidak menampilkan informasi internal database kepada pengunjung.

## 6. Query SQL awal memasukkan input langsung

**Masalah:** Nilai dari formulir digabung langsung ke dalam string SQL. Ini bukan selalu menghasilkan pesan error, tetapi dapat membuat query gagal saat input mengandung tanda kutip dan membuka risiko SQL injection.

**Perbaikan:** Aplikasi menggunakan prepared statement (`mysqli_prepare` dan `mysqli_stmt_bind_param`) agar input dikirim sebagai data, bukan sebagai bagian dari perintah SQL.

## 7. Tujuan redirect harus tersedia

**Masalah:** Kode awal mengarahkan pengguna ke `index.php`, tetapi halaman tersebut harus tersedia pada folder aplikasi agar redirect tidak berakhir pada halaman 404.

**Perbaikan:** Folder ini menyediakan `index.php` untuk menampilkan status berhasil, gagal, atau data belum lengkap.

## 8. Nama file proses harus sama dengan tujuan formulir

**Masalah:** Tujuan formulir adalah `proses-pendaftaran-2.php`, tetapi file proses sempat bernama `proses-pendaftaran.php`. Ketidaksesuaian ini menyebabkan halaman tidak ditemukan saat formulir dikirim.

**Perbaikan:** File proses sekarang bernama `proses-pendaftaran-2.php`, sama dengan tujuan pada `Form-daftar.php` dan nama yang diminta panduan.

## 9. Kegagalan query harus ditangani sebagai exception

**Masalah:** Koneksi mengaktifkan mode laporan MySQLi yang melempar `mysqli_sql_exception` saat operasi database gagal. Jika exception tidak ditangani, proses dapat berhenti sebelum menampilkan status gagal.

**Perbaikan:** Operasi prepare, bind, dan execute pada `proses-pendaftaran-2.php` sekarang menangani `mysqli_sql_exception`, mencatat detail ke error log, lalu mengarahkan pengguna ke status gagal.

## Catatan

Penulisan `VALUE` tunggal pada query `INSERT` MySQL dapat diterima sebagai sinonim `VALUES`, jadi itu bukan penyebab utama error pada kode awal. Bentuk `VALUES` tetap digunakan di kode aplikasi agar lebih umum dan mudah dikenali.

## Cara Memeriksa

1. Pastikan Apache dan MySQL berjalan.
2. Impor `calon_siswa.sql` melalui phpMyAdmin.
3. Sesuaikan konfigurasi pada `koneksi.php`.
4. Buka `Form-daftar.php`, isi semua kolom, lalu kirim formulir.
5. Pastikan browser menampilkan status berhasil dan data muncul di tabel `calon_siswa`.
6. Untuk memeriksa validasi, kirim formulir tanpa mengisi kolom; form seharusnya meminta kolom dilengkapi.
7. Jika terjadi kegagalan koneksi atau penyimpanan, periksa error log PHP/MySQL untuk detailnya.

## Status Pengujian

- Contoh kesalahan variabel tanpa `$` diuji dengan PHP 8.5.12 dan menghasilkan parse error seperti yang dicatat di atas.
- Pemeriksaan sintaks file PHP dilakukan terpisah.
- Pengujian kirim data sampai tersimpan di MySQL perlu dilakukan di XAMPP/phpMyAdmin lokal setelah database diimpor; hasil pengujian database lokal belum diklaim di dokumen ini.
