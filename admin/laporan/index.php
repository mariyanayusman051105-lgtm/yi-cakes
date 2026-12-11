
<?php
require_once __DIR__ . '/../../config/koneksi.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

// FILTER TANGGAL
$tanggalMulai = $_GET['tanggal_mulai'] ?? date('Y-m-01');
$tanggalAkhir = $_GET['tanggal_akhir'] ?? date('Y-m-d');

// VALIDASI TANGGAL
$formatTanggal = '/^\d{4}-\d{2}-\d{2}$/';

if (
    !preg_match($formatTanggal, $tanggalMulai) ||
    !preg_match($formatTanggal, $tanggalAkhir) ||
    !strtotime($tanggalMulai) ||
    !strtotime($tanggalAkhir) ||
    $tanggalMulai > $tanggalAkhir
) {
    $tanggalMulai = date('Y-m-01');
    $tanggalAkhir = date('Y-m-d');
}

// AMBIL RINGKASAN LAPORAN
$stmt = mysqli_prepare($conn, "
    SELECT
        COUNT(*) AS total_pesanan,
        SUM(order_status = 'selesai') AS pesanan_selesai,
        SUM(order_status = 'pending') AS pesanan_pending,
        SUM(order_status = 'dibatalkan') AS pesanan_dibatalkan,
        COALESCE(
            SUM(
                CASE
                    WHEN order_status = 'selesai'
                    THEN total_amount
                    ELSE 0
                END
            ), 0
        ) AS total_pendapatan
    FROM orders
    WHERE DATE(order_date) BETWEEN ? AND ?
");

mysqli_stmt_bind_param($stmt, "ss", $tanggalMulai, $tanggalAkhir);
mysqli_stmt_execute($stmt);

$resultRingkasan = mysqli_stmt_get_result($stmt);
$ringkasan = mysqli_fetch_assoc($resultRingkasan);

mysqli_stmt_close($stmt);

// AMBIL DATA TRANSAKSI
$stmt = mysqli_prepare($conn, "
    SELECT *
    FROM orders
    WHERE DATE(order_date) BETWEEN ? AND ?
    ORDER BY order_date DESC, id DESC
");

mysqli_stmt_bind_param($stmt, "ss", $tanggalMulai, $tanggalAkhir);
mysqli_stmt_execute($stmt);

$resultLaporan = mysqli_stmt_get_result($stmt);

$totalTransaksi = mysqli_num_rows($resultLaporan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan | YI Cakes</title>
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>

<div class="admin-container">

    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <main class="main-content">

        <header class="topbar">
            <div class="breadcrumb">YI CAKES / ADMIN</div>
            <div class="admin-profile">♙ &nbsp; Admin</div>
        </header>

        <section class="content">

            <div class="page-heading">
                <h1>Laporan</h1>
                <p>Lihat ringkasan transaksi dan pendapatan YI Cakes.</p>
            </div>

            <!-- FILTER PERIODE -->
            <div class="table-card report-filter-card">

                <h3>Filter Periode Laporan</h3>

                <form method="GET" class="report-filter-form">

                    <div class="form-group">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai"
                            value="<?= e($tanggalMulai) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir"
                            value="<?= e($tanggalAkhir) ?>" required>
                    </div>

                    <button type="submit" class="btn-add">
                        Tampilkan Laporan
                    </button>

                </form>

            </div>

            <!-- RINGKASAN LAPORAN -->
            <div class="stat-grid">

                <div class="stat-card">
                    <h3>Total Pesanan</h3>
                    <h2><?= (int)$ringkasan['total_pesanan'] ?></h2>
                </div>

                <div class="stat-card">
                    <h3>Pesanan Selesai</h3>
                    <h2><?= (int)$ringkasan['pesanan_selesai'] ?></h2>
                </div>

                <div class="stat-card">
                    <h3>Pesanan Pending</h3>
                    <h2><?= (int)$ringkasan['pesanan_pending'] ?></h2>
                </div>

                <div class="stat-card">
                    <h3>Pesanan Dibatalkan</h3>
                    <h2><?= (int)$ringkasan['pesanan_dibatalkan'] ?></h2>
                </div>

            </div>

            <!-- TOTAL PENDAPATAN -->
            <div class="table-card report-income-card">
                <div>
                    <h3>Total Pendapatan</h3>
                    <p>Akumulasi pesanan dengan status selesai.</p>
                </div>

                <h1><?= rupiah($ringkasan['total_pendapatan']) ?></h1>
            </div>
            
          &NonBreakingSpace;
            <!-- TABEL TRANSAKSI -->
            <div class="table-card">

                <div class="report-table-heading">
                    <div>
                        <h2>Riwayat Transaksi</h2>
                        <p>
                            Periode
                            <?= date('d/m/Y', strtotime($tanggalMulai)) ?>
                            -
                            <?= date('d/m/Y', strtotime($tanggalAkhir)) ?>
                        </p>
                    </div>
                </div>

                <table class="product-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total Pembayaran</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($totalTransaksi > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($item = mysqli_fetch_assoc($resultLaporan)): ?>

                            <?php
                            $statusClass = [
                                'pending' => 'pending',
                                'diproses' => 'processing',
                                'selesai' => 'completed',
                                'dibatalkan' => 'cancelled'
                            ];
                            ?>

                            <tr>

                                <td><?= $no++ ?></td>

                                <td>
                                    <strong><?= e($item['order_code']) ?></strong>
                                </td>

                                <td><?= e($item['customer_name']) ?></td>

                                <td>
                                    <?= date('d/m/Y', strtotime($item['order_date'])) ?>
                                </td>

                                <td><?= rupiah($item['total_amount']) ?></td>

                                <td>
                                    <span class="order-status <?= e($statusClass[$item['order_status']] ?? '') ?>">
                                        <?= e(ucfirst($item['order_status'])) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" style="text-align:center;">
                                Tidak ada transaksi pada periode ini.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

                <p class="table-footer">
                    Menampilkan <?= $totalTransaksi ?> transaksi.
                </p>

            </div>

        </section>

    </main>

</div>

</body>
</html>
