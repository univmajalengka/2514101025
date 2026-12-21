<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$packages = $pdo->query('SELECT id_paket, nama_paket, deskripsi FROM paket_wisata ORDER BY id_paket')
    ->fetchAll();
$packageImages = ['images/bromo-2.jpg', 'images/bromo-3.jpg', 'images/bromo-4.jpg'];
$packageServiceBundles = packageServiceBundles();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Jelajahi Gunung Bromo: matahari terbit, lautan pasir, kawah, dan paket perjalanan yang dapat disesuaikan.">
    <meta name="theme-color" content="#263B32">

    <title>Wisata Gunung Bromo | Pesona Alam Indonesia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/sections.css">
    <link rel="stylesheet" href="css/interactions.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/app.css">
    <link rel="stylesheet" href="css/redesign.css?v=20261221-align">
</head>

<body class="home-page">

    <header class="site-header">
        <a class="site-brand" href="#home" aria-label="Wisata Gunung Bromo, kembali ke beranda">
            <span class="brand-name">BROMO<span class="brand-accent">.</span><small>THE CALL OF ADVENTURE</small></span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
            <span class="menu-icon" aria-hidden="true"><span></span><span></span></span>
            <span class="menu-toggle-label">Menu</span>
        </button>
        <nav class="site-nav" id="primary-navigation" aria-label="Navigasi utama">
            <a href="#home">Home</a>
            <a href="#tentang">Tentang</a>
            <a href="#paket">Paket Wisata</a>
            <a href="daftar_pesanan.php">Daftar Pesanan</a>
            <a class="nav-cta" href="#paket">Jelajahi Paket <span aria-hidden="true">↗</span></a>
        </nav>
    </header>


    <!-- HERO -->
    <section id="home">
        <div class="hero-slides" aria-hidden="true">
            <img class="hero-slide is-active" src="images/bromo-2.jpg" alt="">
            <img class="hero-slide" src="images/bromo-1.jpg" alt="">
            <img class="hero-slide" src="images/bromo-3.jpg" alt="">
            <img class="hero-slide" src="images/bromo-4.jpg" alt="">
            <img class="hero-slide" src="images/bromo-5.jpg" alt="">
        </div>

        <div class="hero-content">
            <p class="hero-label">BROMO · JAWA TIMUR</p>
            <h1>Menyapa fajar.<br><span>Menjelajah Bromo.</span></h1>

            <p>
                Langit yang terbuka, lautan pasir, dan lanskap vulkanik
                menanti untuk dijelajahi.
            </p>

            <div class="hero-actions">
                <a class="button button-clay" href="#paket">Jelajahi Paket <span aria-hidden="true">↗</span></a>
                <a class="text-link" href="#tentang">Kenali Bromo <span aria-hidden="true">↓</span></a>
            </div>
        </div>

        <button class="hero-toggle" type="button" aria-label="Jeda pergantian foto" title="Jeda pergantian foto">
            <span aria-hidden="true">Ⅱ</span><span class="hero-toggle-label">Jeda slideshow</span>
        </button>
        <p class="hero-caption">Kawasan Taman Nasional Bromo Tengger Semeru</p>
    </section>


    <!-- TENTANG BROMO -->
    <section id="tentang">
        <div class="section-heading">
            <p class="eyebrow">01 / Sebuah lanskap yang hidup</p>
            <h2>Tentang Gunung Bromo</h2>
        </div>

        <div class="about-container">
            <div class="about-aside">
                <span class="about-mark" aria-hidden="true">Bromo.</span>
                <p>Gunung berapi aktif<br>Jawa Timur, Indonesia</p>
            </div>
            <div class="about-text">
                <p>
                    Gunung Bromo merupakan gunung berapi aktif yang
                    berada di kawasan Taman Nasional Bromo Tengger Semeru,
                    Jawa Timur. Kawasan ini dikenal dengan pemandangan
                    alamnya yang khas, mulai dari pegunungan,
                    lautan pasir, hingga kawah yang menjadi daya tarik
                    wisatawan dari berbagai daerah.
                </p>

                <p>
                    Salah satu pengalaman paling terkenal di Bromo
                    adalah menyaksikan matahari terbit dari kawasan
                    Penanjakan. Ketika matahari mulai muncul, cahaya
                    pagi menyinari bentang pegunungan dan menciptakan
                    panorama yang mengesankan.
                </p>

                <p>
                    Selain keindahan alamnya, kawasan Bromo juga
                    memiliki hubungan erat dengan masyarakat Suku
                    Tengger yang menjaga tradisi dan kebudayaan
                    setempat. Karena itu, berwisata ke Bromo bukan
                    hanya tentang menikmati pemandangan, tetapi juga
                    mengenal kekayaan alam dan budaya Indonesia.
                </p>
            </div>
        </div>
    </section>


    <!-- DESTINASI -->
    <section id="destinasi">
        <div class="section-heading">
            <p class="eyebrow">02 / Pengalaman di alam terbuka</p>
            <h2>Jejakkan langkah<br>di bentang Bromo.</h2>
        </div>

        <p class="section-description">
            Temukan berbagai tempat menarik yang bisa kamu kunjungi
            saat menjelajahi kawasan Gunung Bromo.
        </p>

        <div class="destination-container">

            <div class="destination-card">
                <img src="images/bromo-2.jpg"
                     alt="Pemandangan matahari terbit dari Penanjakan">

                <div class="destination-content">
                    <h3>Penanjakan</h3>
                    <p>
                        Nikmati panorama matahari terbit dengan latar
                        Gunung Bromo dan pegunungan di sekitarnya.
                        Datanglah lebih awal untuk mendapatkan
                        pengalaman terbaik.
                    </p>
                </div>
            </div>

            <div class="destination-card">
                <img src="images/bromo-3.jpg"
                     alt="Hamparan lautan pasir di kawasan Bromo">

                <div class="destination-content">
                    <h3>Lautan Pasir</h3>
                    <p>
                        Hamparan pasir luas yang memberikan suasana
                        unik dan menjadi salah satu ciri khas
                        kawasan wisata Gunung Bromo.
                    </p>
                </div>
            </div>

            <div class="destination-card">
                <img src="images/bromo-4.jpg"
                     alt="Kawasan kawah Gunung Bromo">

                <div class="destination-content">
                    <h3>Kawah Bromo</h3>
                    <p>
                        Jelajahi kawasan sekitar kawah untuk melihat
                        lebih dekat bentang alam vulkanik Bromo.
                        Selalu patuhi batas aman dan petunjuk petugas.
                    </p>
                </div>
            </div>

        </div>
    </section>


    <!-- INFORMASI BROMO -->
    <section id="informasi">
        <div class="section-heading section-heading-split">
            <div>
                <p class="eyebrow">03 / Sebelum berangkat</p>
                <h2>Kenali kawasan<br>yang akan dijelajahi.</h2>
            </div>
            <p class="section-description">
                Beberapa informasi menarik sebelum kamu merencanakan
                perjalanan ke Bromo.
            </p>
        </div>

        <div class="info-container">

            <div class="info-card">
                <h3>Lokasi</h3>
                <p>
                    Kawasan Taman Nasional Bromo Tengger Semeru,
                    Jawa Timur.
                </p>
            </div>

            <div class="info-card">
                <h3>Fenomena Alam</h3>
                <p>
                    Terkenal dengan matahari terbit, lautan pasir,
                    dan lanskap gunung berapi.
                </p>
            </div>

            <div class="info-card">
                <h3>Budaya Lokal</h3>
                <p>
                    Kawasan ini memiliki kaitan erat dengan
                    masyarakat Suku Tengger dan tradisinya.
                </p>
            </div>

            <div class="info-card">
                <h3>Persiapan Wisata</h3>
                <p>
                    Bawa jaket hangat, gunakan alas kaki nyaman,
                    dan periksa informasi kunjungan sebelum berangkat.
                </p>
            </div>

        </div>

        <p class="info-note">
            <strong>Catatan:</strong> kondisi cuaca, akses, tarif, dan aturan kunjungan
            dapat berubah. Periksa pengumuman resmi sebelum bepergian.
        </p>
    </section>

    <!-- PETA LOKASI -->
    <section id="peta">
        <div class="section-heading">
            <p class="eyebrow">04 / Temukan jalannya</p>
            <h2>Lokasi Gunung Bromo</h2>
        </div>

        <p class="section-description">
            Lihat lokasi kawasan Gunung Bromo di peta dan
            rencanakan perjalananmu sebelum berangkat.
        </p>

        <div class="map-container">
            <iframe
                src="https://maps.google.com/maps?q=Mount%20Bromo%2C%20Indonesia&z=11&output=embed"
                title="Peta lokasi Gunung Bromo, Jawa Timur"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen>
            </iframe>
        </div>

        <p class="map-link">
            <a href="https://www.google.com/maps/search/?api=1&amp;query=Mount+Bromo%2C+Indonesia"
               target="_blank"
               rel="noopener noreferrer">
                Buka di Google Maps ↗
            </a>
        </p>
    </section>


    <!-- PAKET WISATA -->
    <section id="paket">
        <div class="section-heading">
            <p class="eyebrow">05 / Rencanakan petualangan</p>
            <h2>Pilih cara<br>menjelajah Bromo.</h2>
        </div>

        <p class="section-description">
            Harga per orang per hari sudah mencakup layanan yang tercantum.
            Total akhir dihitung berdasarkan lama perjalanan dan jumlah peserta.
        </p>

        <div class="package-container editorial-packages">
            <?php foreach ($packages as $index => $package): ?>
                <?php
                $packageId = (int) $package['id_paket'];
                $packagePrice = packagePrice($packageId);
                $includedServices = $packageServiceBundles[$packageId];
                ?>
                <article class="package-card<?= $index === 0 ? ' package-featured' : '' ?>">
                    <img class="package-image"
                         src="<?= e($packageImages[$index % count($packageImages)]) ?>"
                         alt="Pemandangan Gunung Bromo untuk paket <?= e($package['nama_paket']) ?>">
                    <div class="package-copy">
                        <p class="eyebrow">Paket <?= sprintf('%02d', $index + 1) ?></p>
                        <h3><?= e($package['nama_paket']) ?></h3>
                        <p><?= e($package['deskripsi']) ?></p>
                        <p>Termasuk: <?= e(implode(' + ', array_map('ucfirst', $includedServices))) ?></p>
                        <p class="package-price-note">
                            Harga paket: <?= e(rupiah($packagePrice)) ?> <span>/ orang / hari</span>
                        </p>
                        <a class="package-book-button" href="pemesanan.php?id=<?= $packageId ?>">
                            Pesan Paket <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="official-link">
            <a href="https://bromotenggersemeru.id/"
               target="_blank"
               rel="noopener noreferrer">
                Periksa informasi resmi TNBTS <span aria-hidden="true">↗</span>
            </a>
        </div>
    </section>


    <!-- GALERI -->
    <section id="galeri">
        <div class="section-heading">
            <p class="eyebrow">06 / Dalam bingkai perjalanan</p>
            <h2>Potongan dari Bromo.</h2>
        </div>

        <p class="section-description">
            Sekilas keindahan alam Bromo yang membuat banyak
            wisatawan ingin kembali berkunjung.
        </p>

        <div class="gallery">
            <img src="images/bromo-1.jpg"
                 alt="Panorama Gunung Bromo">

            <img src="images/bromo-2.jpg"
                 alt="Pemandangan pegunungan Bromo">

            <img src="images/bromo-3.jpg"
                 alt="Lautan pasir Bromo">

            <img src="images/bromo-4.jpg"
                 alt="Kawah Gunung Bromo">

            <img src="images/bromo-5.jpg"
                 alt="Keindahan alam kawasan Bromo">
        </div>
    </section>


    <!-- VIDEO -->
    <section id="video">
        <div class="section-heading">
            <p class="eyebrow">07 / Lihat lebih dekat</p>
            <h2>Bromo dalam gerak.</h2>
        </div>

        <p class="video-description">
            Saksikan keindahan Gunung Bromo dan kawasan
            sekitarnya melalui video berikut.
        </p>

        <div class="video-container">
            <iframe
                src="https://www.youtube.com/embed/m2L_AA6fagA"
                title="Video wisata Gunung Bromo"
                loading="lazy"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin"
                allowfullscreen>
            </iframe>
        </div>
    </section>

    <section class="closing-cta" aria-labelledby="closing-title">
        <div>
            <p class="eyebrow">08 / Perjalanan dimulai dari sini</p>
            <h2 id="closing-title">Panggilan Bromo<br>menunggumu.</h2>
        </div>
        <a class="button button-light" href="#paket">Temukan paket <span aria-hidden="true">↗</span></a>
    </section>


    <!-- MEDIA SOSIAL -->
    <section id="kontak">
        <div class="section-heading">
            <p class="eyebrow">09 / Tetap terhubung</p>
            <h2>Temukan Bromo di Media Sosial</h2>
        </div>

        <p class="section-description">
            Jelajahi foto, komunitas, dan video tentang
            Gunung Bromo di berbagai platform.
        </p>

        <div class="social-container">

            <a href="https://www.instagram.com/explore/tags/gunungbromo/"
               target="_blank"
               rel="noopener noreferrer"
               class="social-link">
                <span class="social-icon instagram-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle class="icon-dot" cx="18" cy="6" r="1"></circle></svg>
                </span>
                Instagram
                <span class="social-arrow" aria-hidden="true">↗</span>
            </a>

            <a href="https://www.facebook.com/search/top?q=gunung%20bromo"
               target="_blank"
               rel="noopener noreferrer"
               class="social-link">
                <span class="social-icon facebook-icon" aria-hidden="true">f</span>
                Facebook
                <span class="social-arrow" aria-hidden="true">↗</span>
            </a>

            <a href="https://www.youtube.com/results?search_query=Gunung+Bromo"
               target="_blank"
               rel="noopener noreferrer"
               class="social-link">
                <span class="social-icon youtube-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path class="youtube-play" d="M9.5 7.5 17 12l-7.5 4.5z"></path><path d="M22 12c0 2.2-.3 4.4-.7 5.3-.4.9-1.1 1.5-2.1 1.7-1.7.4-7.2.4-7.2.4s-5.5 0-7.2-.4c-1-.2-1.7-.8-2.1-1.7C2.3 16.4 2 14.2 2 12s.3-4.4.7-5.3C3.1 5.8 3.8 5.2 4.8 5c1.7-.4 7.2-.4 7.2-.4s5.5 0 7.2.4c1 .2 1.7.8 2.1 1.7.4.9.7 3.1.7 5.3Z"></path></svg>
                </span>
                YouTube
                <span class="social-arrow" aria-hidden="true">↗</span>
            </a>

        </div>

        <p class="social-note">
            Tautan membuka hasil pencarian publik tentang Bromo,
            bukan akun resmi khusus Gunung Bromo.
        </p>
    </section>


    <!-- FOOTER -->
    <footer>
        <div class="footer-content">
            <div class="footer-topline">
                <a class="footer-brand" href="#home">BROMO<span>.</span></a>
                <p>Alam, budaya, dan perjalanan di kawasan Bromo.</p>
            </div>
            <div class="footer-bottom">
                <nav class="footer-links" aria-label="Navigasi footer">
                    <a href="#tentang">Tentang</a>
                    <a href="#destinasi">Pengalaman</a>
                    <a href="#paket">Paket Wisata</a>
                    <a href="daftar_pesanan.php">Daftar Pesanan</a>
                    <a href="https://bromotenggersemeru.id/" target="_blank" rel="noopener noreferrer">Situs Resmi TNBTS ↗</a>
                </nav>
                <p class="copyright">
                    &copy; 2026 Wisata Gunung Bromo. Dibuat untuk proyek pembelajaran web.
                </p>
            </div>
        </div>
    </footer>


    <script src="js/script.js"></script>
    <script src="js/app.js"></script>

</body>
</html>
