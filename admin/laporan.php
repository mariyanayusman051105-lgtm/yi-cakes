
<?php
// Data sementara laporan
$totalPendapatan = 5430000;
$totalPesanan = 32;
$totalProdukTerjual = 87;
$rataRataPesanan = 169687;

$transaksi = [
    [
        'kode' => 'ORD-001',
        'pelanggan' => 'Nadia Putri',
        'tanggal' => '10 Des 2026',
        'total' => 85000,
        'status' => 'Selesai'
    ],
    [
        'kode' => 'ORD-002',
        'pelanggan' => 'Alya Safitri',
        'tanggal' => '10 Des 2026',
        'total' => 125000,
        'status' => 'Selesai'
    ],
    [
        'kode' => 'ORD-003',
        'pelanggan' => 'Siti Amelia',
        'tanggal' => '09 Des 2026',
        'total' => 95000,
        'status' => 'Selesai'
    ],
    [
        'kode' => 'ORD-004',
        'pelanggan' => 'Dinda Maharani',
        'tanggal' => '09 Des 2026',
        'total' => 150000,
        'status' => 'Selesai'
    ],
    [
        'kode' => 'ORD-005',
        'pelanggan' => 'Rani Oktavia',
        'tanggal' => '08 Des 2026',
        'total' => 110000,
        'status' => 'Selesai'
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan | YI Cakes</title>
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
                <h1>Laporan Penjualan</h1>
                <p>Ringkasan dan riwayat transaksi penjualan YI Cakes.</p>
            </div>

            <!-- Filter Periode -->
            <div class="report-filter">
                <label for="periode">Periode Laporan</label>

                <select id="periode">
                    <option value="semua">Semua Periode</option>
                    <option value="hari">Hari Ini</option>
                    <option value="minggu">7 Hari Terakhir</option>
                    <option value="bulan">Bulan Ini</option>
                </select>

                <button class="btn-add" onclick="window.print()">
                    Cetak Laporan
                </button>
            </div>

            <!-- Statistik -->
            <div class="stat-grid">

                <div class="stat-card">
                    <p>Total Pendapatan</p>
                    <h2>Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></h2>
                </div>

                <div class="stat-card">
                    <p>Total Pesanan</p>
                    <h2><?= $totalPesanan ?></h2>
                </div>

                <div class="stat-card">
                    <p>Produk Terjual</p>
                    <h2><?= $totalProdukTerjual ?></h2>
                </div>

                <div class="stat-card">
                    <p>Rata-rata Pesanan</p>
                    <h2>Rp <?= number_format($rataRataPesanan, 0, ',', '.') ?></h2>
                </div>

            </div>

            <!-- Riwayat Transaksi -->
            <div class="page-heading report-title">
                <h2>Riwayat Transaksi</h2>
                <p>Daftar transaksi penjualan pelanggan.</p>
            </div>

            <div class="product-filter">
                <input
                    type="text"
                    id="searchReport"
                    placeholder="Cari kode transaksi atau pelanggan..."
                    onkeyup="searchReport()">
            </div>

            <div class="table-card">

                <table class="product-table" id="reportTable">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Transaksi</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total Pembayaran</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($transaksi as $index => $item): ?>

                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <strong><?= htmlspecialchars($item['kode']) ?></strong>
                            </td>

                            <td><?= htmlspecialchars($item['pelanggan']) ?></td>

                            <td><?= $item['tanggal'] ?></td>

                            <td>
                                Rp <?= number_format($item['total'], 0, ',', '.') ?>
                            </td>

                            <td>
                                <span class="order-status selesai">
                                    <?= $item['status'] ?>
                                </span>
                            </td>
                        </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

                <p class="table-footer">
                    Menampilkan <?= count($transaksi) ?> data transaksi.
                </p>

            </div>

        </section>

    </main>

</div>

<script>
function searchReport() {
    let keyword = document
        .getElementById('searchReport')
        .value.toLowerCase();

    let rows = document.querySelectorAll(
        '#reportTable tbody tr'
    );

    rows.forEach(row => {
        row.style.display = row.innerText
            .toLowerCase()
            .includes(keyword) ? '' : 'none';
    });
}
</script>

</body>
</html>
