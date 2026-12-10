
<?php
// Data sementara untuk dashboard
$totalPesanan = 32;
$totalProduk = 45;
$pesananPending = 28;
$totalPendapatan = 5430000;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | YI Cakes</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-container">

    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">

        <header class="topbar">
            <div class="breadcrumb">YI CAKES / ADMIN</div>
            <div class="admin-profile">♙ &nbsp; Admin</div>
        </header>

        <section class="content">

            <div class="page-heading">
                <h1>Dashboard</h1>
                <p>Ringkasan penjualan dan pesanan toko.</p>
            </div>

            <div class="stat-grid">

                <div class="stat-card">
                    <p>Total Pesanan</p>
                    <h2><?= $totalPesanan ?></h2>
                </div>

                <div class="stat-card">
                    <p>Total Produk</p>
                    <h2><?= $totalProduk ?></h2>
                </div>

                <div class="stat-card">
                    <p>Pesanan Pending</p>
                    <h2><?= $pesananPending ?></h2>
                </div>

                <div class="stat-card">
                    <p>Total Pendapatan</p>
                    <h2>Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></h2>
                </div>

            </div>

            <section class="chart-card">
                <div class="section-heading">
                    <h3>Penjualan 7 Hari Terakhir</h3>
                    <span>Statistik Penjualan</span>
                </div>

                <div class="chart-container">
                    <div class="chart-y-labels">
                        <span>Rp 500.000</span>
                        <span>Rp 400.000</span>
                        <span>Rp 300.000</span>
                        <span>Rp 200.000</span>
                        <span>Rp 100.000</span>
                        <span>Rp 0</span>
                    </div>

                    <div class="chart-area">
                        <div class="chart-grid">
                            <span></span><span></span><span></span>
                            <span></span><span></span><span></span>
                        </div>

                        <svg viewBox="0 0 700 220"
                             preserveAspectRatio="none"
                             class="sales-chart">

                            <defs>
                                <linearGradient id="chartFill"
                                    x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%"
                                        stop-color="#DF7096"
                                        stop-opacity="0.35"/>
                                    <stop offset="100%"
                                        stop-color="#DF7096"
                                        stop-opacity="0.03"/>
                                </linearGradient>
                            </defs>

                            <polygon
                                points="0,175 100,145 200,155 300,115 400,65 500,105 600,30 700,55 700,220 0,220"
                                fill="url(#chartFill)"/>

                            <polyline
                                points="0,175 100,145 200,155 300,115 400,65 500,105 600,30 700,55"
                                fill="none"
                                stroke="#DC648D"
                                stroke-width="3"
                                stroke-linecap="round"
                                stroke-linejoin="round"/>
                        </svg>

                        <div class="chart-days">
                            <span>Sen</span>
                            <span>Sel</span>
                            <span>Rab</span>
                            <span>Kam</span>
                            <span>Jum</span>
                            <span>Sab</span>
                            <span>Min</span>
                        </div>
                    </div>
                </div>
            </section>

            <div class="notification-card">
                <span class="notification-icon">▣</span>
                <p>Kelola pesanan terbaru melalui menu Pesanan.</p>
            </div>

        </section>

    </main>

</div>

</body>
</html>
