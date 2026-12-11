
<?php
require_once __DIR__ . '/../../config/koneksi.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

$id = (int)($_GET['id'] ?? 0);

// AMBIL DATA PELANGGAN
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM users WHERE id = ? AND role = 'customer'"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$pelanggan = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$pelanggan) {
    header("Location: index.php");
    exit;
}

// AMBIL RIWAYAT PESANAN PELANGGAN
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultPesanan = mysqli_stmt_get_result($stmt);

$pesanan = [];

while ($row = mysqli_fetch_assoc($resultPesanan)) {
    $pesanan[] = $row;
}

mysqli_stmt_close($stmt);

$totalPesanan = count($pesanan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pelanggan | YI Cakes</title>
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

            <div class="product-heading">
                <div class="page-heading">
                    <h1>Detail Pelanggan</h1>
                    <p>Informasi akun dan riwayat pesanan pelanggan.</p>
                </div>

                <a href="index.php" class="btn-cancel">Kembali</a>
            </div>

            <!-- INFORMASI PELANGGAN -->
            <div class="table-card customer-detail-card">

                <h2>Informasi Pelanggan</h2>

                <div class="customer-information-grid">

                    <div>
                        <label>Nama Lengkap</label>
                        <p><?= e($pelanggan['full_name']) ?></p>
                    </div>

                    <div>
                        <label>Username</label>
                        <p><?= e($pelanggan['username']) ?></p>
                    </div>

                    <div>
                        <label>Email</label>
                        <p><?= e($pelanggan['email']) ?></p>
                    </div>

                    <div>
                        <label>Nomor Telepon</label>
                        <p><?= e($pelanggan['phone'] ?: '-') ?></p>
                    </div>

                    <div>
                        <label>Tanggal Bergabung</label>
                        <p>
                            <?= $pelanggan['created_at']
                                ? date('d/m/Y', strtotime($pelanggan['created_at']))
                                : '-' ?>
                        </p>
                    </div>

                    <div>
                        <label>Status Akun</label>
                        <p>
                            <span class="status <?= $pelanggan['is_active'] ? 'available' : 'empty' ?>">
                                <?= $pelanggan['is_active'] ? 'Aktif' : 'Tidak Aktif' ?>
                            </span>
                        </p>
                    </div>

                </div>

            </div>

            <!-- RIWAYAT PESANAN -->
            <div class="table-card customer-detail-card">

                <h2>Riwayat Pesanan</h2>

                <table class="product-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Pesanan</th>
                            <th>Tanggal</th>
                            <th>Total Pembayaran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($totalPesanan > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($pesanan as $item): ?>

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

                                <td>
                                    <?= date('d/m/Y', strtotime($item['order_date'])) ?>
                                </td>

                                <td><?= rupiah($item['total_amount']) ?></td>

                                <td>
                                    <span class="order-status <?= e($statusClass[$item['order_status']] ?? '') ?>">
                                        <?= e(ucfirst($item['order_status'])) ?>
                                    </span>
                                </td>

                                <td>
                                    <a href="../pesanan/detail.php?id=<?= (int)$item['id'] ?>"
                                       class="btn-edit">
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" style="text-align:center;">
                                Pelanggan belum memiliki pesanan.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

                <p class="table-footer">
                    Total <?= $totalPesanan ?> pesanan.
                </p>

            </div>

        </section>

    </main>

</div>

</body>
</html>
