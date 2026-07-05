<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SPK Produk Layak Jual</title>

<!-- Bootstrap Icons -->
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- MathJax -->
<script async
src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.7/MathJax.js?config=TeX-MML-AM_CHTML">
</script>

<link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Navbar -->
<?php include 'navbar.php'; ?>

<!-- ================= HERO ================= -->
<div class="container">

    <section class="hero">

        <div class="hero-text">

            <h1>
                Menentukan <span>Produk Layak Jual</span><br>
                Menggunakan Metode <span>Weighted Product</span>
            </h1>

            <p>
                Sistem Pendukung Keputusan (SPK) ini membantu pemilik toko
                kelontong dalam menentukan produk yang paling layak dijual.
            </p>

            <a href="input.php" class="btn-start">
                Mulai Analisis →
            </a>

        </div>

        <div class="hero-right">
            <img src="toko.jpg" alt="Dashboard SPK Produk Layak Jual">
        </div>

    </section>

</div>


<!-- ================= KRITERIA ================= -->

<section class="container">

    <h2>Kriteria Penilaian</h2>

    <div class="criteria-grid">

        <!-- Permintaan -->
        <div class="criteria-card">

            <div class="icon blue">
                📈
            </div>

            <h3>Tingkat Permintaan</h3>

            <p>
                Semakin tinggi tingkat permintaan suatu produk,
                maka semakin besar peluang produk tersebut
                untuk terjual.
            </p>

            <span class="benefit">
                Benefit • Bobot 40%
            </span>

        </div>

        <!-- Margin -->
        <div class="criteria-card">

            <div class="icon green">
                💰
            </div>

            <h3>Margin Keuntungan</h3>

            <p>
                Produk dengan margin keuntungan yang lebih besar
                akan memberikan keuntungan yang lebih tinggi
                bagi pemilik toko.
            </p>

            <span class="benefit">
                Benefit • Bobot 30%
            </span>

        </div>

        <!-- Modal -->
        <div class="criteria-card">

            <div class="icon orange">
                💵
            </div>

            <h3>Modal Awal</h3>

            <p>
                Produk yang membutuhkan modal lebih kecil
                dianggap lebih baik karena risiko investasi
                lebih rendah.
            </p>

            <span class="cost">
                Cost • Bobot 20%
            </span>

        </div>

        <!-- Risiko -->
        <div class="criteria-card">

            <div class="icon red">
                ⚠️
            </div>

            <h3>Risiko Tidak Terjual</h3>

            <p>
                Semakin rendah risiko produk tidak terjual,
                maka semakin baik nilai produk tersebut.
            </p>

            <span class="cost">
                Cost • Bobot 10%
            </span>

        </div>

    </div>

</section>

<!-- ================= FOOTER ================= -->

<section class="container">

    <div class="info-box">

        <h2>Tujuan Sistem</h2>

        <p>

            Sistem ini dikembangkan sebagai implementasi
            <b>Sistem Pendukung Keputusan (SPK)</b>
            menggunakan metode
            <b>Weighted Product (WP)</b>
            untuk membantu pemilik toko kelontong
            dalam memilih produk yang paling layak dijual
            secara objektif berdasarkan beberapa kriteria
            yang telah ditentukan.

        </p>

    </div>

</section>

    <div class="footer-bottom">

        © <?= date('Y'); ?>
        <strong>SPK Produk Layak Jual</strong>

        <span>|</span>

        Dibuat untuk Skripsi Informatika Universitas Ahmad Dahlan

    </div>

</footer>