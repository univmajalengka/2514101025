<?php
$pageTitle = isset($pageTitle) ? $pageTitle : 'Wisata Gunung Bromo';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#263B32">
    <title><?= e($pageTitle) ?> | Wisata Gunung Bromo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/sections.css">
    <link rel="stylesheet" href="css/interactions.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/app.css">
    <link rel="stylesheet" href="css/redesign.css">
</head>
<body>
<header class="site-header">
    <a class="site-brand" href="index.php#home" aria-label="Wisata Gunung Bromo, kembali ke beranda">
        <span class="brand-name">BROMO<span class="brand-accent">.</span><small>THE CALL OF ADVENTURE</small></span>
    </a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
        <span class="menu-icon" aria-hidden="true"><span></span><span></span></span>
        <span class="menu-toggle-label">Menu</span>
    </button>
    <nav class="site-nav" id="primary-navigation" aria-label="Navigasi utama">
        <a href="index.php#home">Home</a>
        <a href="index.php#paket">Paket Wisata</a>
        <a href="daftar_pesanan.php">Daftar Pesanan</a>
        <a class="nav-cta" href="index.php#paket">Jelajahi Paket <span aria-hidden="true">↗</span></a>
    </nav>
</header>
