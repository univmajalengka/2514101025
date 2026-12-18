CREATE DATABASE IF NOT EXISTS wisata_bromo
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE wisata_bromo;

CREATE TABLE IF NOT EXISTS paket_wisata (
    id_paket INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama_paket VARCHAR(120) NOT NULL,
    deskripsi TEXT NOT NULL,
    PRIMARY KEY (id_paket)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pemesanan (
    id_pemesanan INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_paket INT UNSIGNED NOT NULL,
    nama_pemesan VARCHAR(100) NOT NULL,
    nomor_telepon VARCHAR(25) NOT NULL,
    waktu_perjalanan INT UNSIGNED NOT NULL,
    jumlah_peserta INT UNSIGNED NOT NULL,
    penginapan TINYINT(1) NOT NULL DEFAULT 0,
    transportasi TINYINT(1) NOT NULL DEFAULT 0,
    makanan TINYINT(1) NOT NULL DEFAULT 0,
    harga_paket BIGINT UNSIGNED NOT NULL,
    jumlah_tagihan BIGINT UNSIGNED NOT NULL,
    tanggal_pemesanan TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_pemesanan),
    KEY idx_pemesanan_paket (id_paket),
    CONSTRAINT fk_pemesanan_paket
        FOREIGN KEY (id_paket) REFERENCES paket_wisata (id_paket)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT chk_pemesanan_waktu CHECK (waktu_perjalanan > 0),
    CONSTRAINT chk_pemesanan_peserta CHECK (jumlah_peserta > 0),
    CONSTRAINT chk_pemesanan_layanan CHECK (penginapan + transportasi + makanan > 0)
) ENGINE=InnoDB;

INSERT IGNORE INTO paket_wisata (id_paket, nama_paket, deskripsi) VALUES
    (1, 'Jelajah Sunrise Bromo', 'Nikmati perjalanan dini hari menuju Penanjakan untuk menyaksikan matahari terbit dan panorama pegunungan.'),
    (2, 'Petualangan Lautan Pasir', 'Jelajahi lautan pasir dan kawasan kawah Bromo bersama pengalaman perjalanan yang berkesan.'),
    (3, 'Eksplorasi Bromo Lengkap', 'Rangkaian perjalanan untuk menikmati Penanjakan, lautan pasir, dan destinasi unggulan di sekitar Bromo.');
