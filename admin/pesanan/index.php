
<?php
require_once __DIR__ . '/../../config/koneksi.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

// AMBIL DATA PESANAN
$query = mysqli_query($conn, "
    SELECT *
    FROM orders
    ORDER BY order_date DESC, id DESC
");

if (!$query) {
    die('Gagal mengambil data pesanan: ' . mysqli_error($conn));
}

$totalPesanan = mysqli_num_rows($query);

// HITUNG JUMLAH PESANAN BERDASARKAN STATUS
$statusQuery = mysqli_query($conn, "
    SELECT
        COUNT(*) AS total,
        SUM(order_status = 'pending') AS pending,
        SUM(order_status = 'diproses') AS diproses,
        SUM(order_status = 'selesai') AS selesai,
        SUM(order_status = 'dibatalkan') AS dibatalkan
    FROM orders
");

$statistik = mysqli_fetch_assoc($statusQuery);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan | YI Cakes</title>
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
                <h1>Kelola Pesanan</h1>
                <p>Lihat dan kelola pesanan pelanggan YI Cakes.</p>
            </div>

            <!-- STATISTIK PESANAN -->
            <div class="stat-grid">

                <div class="stat-card">
                    <h3>Total Pesanan</h3>
                    <h2><?= (int)$statistik['total'] ?></h2>
                </div>

                <div class="stat-card">
                    <h3>Pending</h3>
                    <h2><?= (int)$statistik['pending'] ?></h2>
                </div>

                <div class="stat-card">
                    <h3>Diproses</h3>
                    <h2><?= (int)$statistik['diproses'] ?></h2>
                </div>

                <div class="stat-card">
                    <h3>Selesai</h3>
                    <h2><?= (int)$statistik['selesai'] ?></h2>
                </div>

            </div>

            <!-- PESAN BERHASIL -->
            <?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'update'): ?>
                <div class="alert-success">
                    Status pesanan berhasil diperbarui!
                </div>
            <?php endif; ?>

            <!-- PENCARIAN DAN FILTER -->
            <div class="product-filter">

                <input type="text" id="searchOrder"
                    placeholder="Cari kode pesanan atau nama pelanggan..."
                    onkeyup="filterOrders()">

                <select id="filterStatus" onchange="filterOrders()">
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="diproses">Diproses</option>
                    <option value="selesai">Selesai</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>

            </div>

            <!-- TABEL PESANAN -->
            <div class="table-card">

                <table class="product-table" id="orderTable">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($totalPesanan > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($item = mysqli_fetch_assoc($query)): ?>

                            <tr>

                                <td><?= $no++ ?></td>

                                <td>
                                    <strong><?= e($item['order_code']) ?></strong>
                                </td>

                                <td>
                                    <?= e($item['customer_name']) ?>
                                </td>

                                <td>
                                    <?= date('d/m/Y', strtotime($item['order_date'])) ?>
                                </td>

                                <td>
                                    <?= rupiah($item['total_amount']) ?>
                                </td>

                                <td>
                                    <?= e($item['payment_method'] ?: '-') ?>
                                </td>

                                <td>
                                    <?php
                                    $status = $item['order_status'];

                                    $statusClass = [
                                        'pending' => 'pending',
                                        'diproses' => 'processing',
                                        'selesai' => 'completed',
                                        'dibatalkan' => 'cancelled'
                                    ];

                                    $statusLabel = [
                                        'pending' => 'Pending',
                                        'diproses' => 'Diproses',
                                        'selesai' => 'Selesai',
                                        'dibatalkan' => 'Dibatalkan'
                                    ];
                                    ?>

                                    <span class="order-status <?= $statusClass[$status] ?? '' ?>">
                                        <?= e($statusLabel[$status] ?? $status) ?>
                                    </span>
                                </td>

                                <td>
                                    <a href="detail.php?id=<?= (int)$item['id'] ?>"
                                       class="btn-edit">
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" style="text-align:center;">
                                Belum ada pesanan pelanggan.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

                <p class="table-footer">
                    Menampilkan <?= $totalPesanan ?> data pesanan.
                </p>

            </div>

        </section>

    </main>

</div>

<script>
function filterOrders() {

    const keyword = document.getElementById('searchOrder')
        .value.toLowerCase();

    const status = document.getElementById('filterStatus')
        .value.toLowerCase();

    const rows = document.querySelectorAll('#orderTable tbody tr');

    rows.forEach(row => {

        const text = row.innerText.toLowerCase();
        const statusText = row.cells[6].innerText.trim().toLowerCase();

        const matchKeyword = text.includes(keyword);
        const matchStatus = status === '' || statusText === status;

        row.style.display = matchKeyword && matchStatus ? '' : 'none';

    });
}
</script>

</body>
</html>
