<?php
$page = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar">

    <div class="navbar-container">

        <a href="index.php" class="logo">
            <i class="bi bi-graph-up-arrow"></i>
            <span>SPK Produk Layak Jual</span>
        </a>

        <div class="nav-menu">

            <a href="index.php"
               class="<?= ($page=='index.php')?'active':''; ?>">
                <i class="bi bi-house-door"></i>
                Beranda
            </a>

            <a href="input.php"
               class="<?= ($page=='input.php')?'active':''; ?>">
                <i class="bi bi-pencil-square"></i>
                Input Data
            </a>

            <a href="produk.php"
               class="<?= ($page=='produk.php' || $page=='edit.php')?'active':''; ?>">
                <i class="bi bi-box-seam"></i>
                Data Produk
            </a>

        </div>

    </div>

</nav>