
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">

    <div class="sidebar-logo">
        <h2>YI</h2>
        <span>CAKES</span>
    </div>

    <nav class="sidebar-menu">

        <a href="dashboard.php"
           class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">
            Dashboard
        </a>

        <a href="produk.php"
           class="<?= $currentPage == 'produk.php' ? 'active' : '' ?>">
            Produk
        </a>

        <a href="kategori.php"
           class="<?= $currentPage == 'kategori.php' ? 'active' : '' ?>">
            Kategori
        </a>

        <a href="pesanan.php"
           class="<?= $currentPage == 'pesanan.php' ? 'active' : '' ?>">
            Pesanan
        </a>

        <a href="pelanggan.php"
           class="<?= $currentPage == 'pelanggan.php' ? 'active' : '' ?>">
            Pelanggan
        </a>

        <a href="laporan.php"
           class="<?= $currentPage == 'laporan.php' ? 'active' : '' ?>">
            Laporan
        </a>

    </nav>

    <div class="sidebar-bottom">
        <a href="login.php">Logout</a>
    </div>

</aside>
