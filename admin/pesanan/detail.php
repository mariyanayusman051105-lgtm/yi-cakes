
<?php
require_once __DIR__ . '/../../config/koneksi.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

$id = (int)($_GET['id'] ?? 0);
$error = '';

// STATUS YANG DIPERBOLEHKAN
$daftarStatus = [
    'pending' => 'Pending',
    'diproses' => 'Diproses',
    'selesai' => 'Selesai',
    'dibatalkan' => 'Dibatalkan'
];

// AMBIL DATA PESANAN
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM orders WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$pesanan = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$pesanan) {
    header("Location: index.php");
    exit;
}

// PROSES UPDATE STATUS
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {

    $statusBaru = $_POST['order_status'] ?? '';

    if (!array_key_exists($statusBaru, $daftarStatus)) {
        $error = 'Status pesanan tidak valid.';
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE orders SET order_status = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "si", $statusBaru, $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);

            header("Location: detail.php?id=" . $id . "&pesan=update");
            exit;
        }

        $error = 'Gagal memperbarui status: ' . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    }
}

// AMBIL DETAIL PRODUK YANG DIPESAN
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM order_details WHERE order_id = ? ORDER BY id ASC"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultDetail = mysqli_stmt_get_result($stmt);

$detailProduk = [];

while ($row = mysqli_fetch_assoc($resultDetail)) {
    $detailProduk[] = $row;
}

mysqli_stmt_close($stmt);

// INFORMASI STATUS
$status = $pesanan['order_status'];

$statusClass = [
    'pending' => 'pending',
    'diproses' => 'processing',
    'selesai' => 'completed',
    'dibatalkan' => 'cancelled'
];

$statusPembayaran = [
    'pending' => 'Menunggu Pembayaran',
    'paid' => 'Sudah Dibayar',
    'failed' => 'Gagal',
    'refunded' => 'Dikembalikan'
];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan | YI Cakes</title>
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
                    <h1>Detail Pesanan</h1>
                    <p>Informasi lengkap pesanan pelanggan YI Cakes.</p>
                </div>

                <a href="index.php" class="btn-cancel">
                    Kembali
                </a>
            </div>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'update'): ?>
                <div class="alert-success">
                    Status pesanan berhasil diperbarui!
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert-error"><?= e($error) ?></div>
            <?php endif; ?>

            <!-- INFORMASI PESANAN -->
            <div class="table-card order-detail-card">

                <div class="order-detail-heading">
                    <div>
                        <h2><?= e($pesanan['order_code']) ?></h2>
                        <p>
                            Tanggal pesanan:
                            <?= date('d F Y H:i', strtotime($pesanan['order_date'])) ?>
                        </p>
                    </div>

                    <span class="order-status <?= e($statusClass[$status] ?? '') ?>">
                        <?= e($daftarStatus[$status] ?? $status) ?>
                    </span>
                </div>

                <div class="order-information-grid">

                    <div class="order-information">
                        <h3>Informasi Pelanggan</h3>

                        <p><strong>Nama:</strong>
                            <?= e($pesanan['customer_name']) ?>
                        </p>

                        <p><strong>Nomor Telepon:</strong>
                            <?= e($pesanan['customer_phone']) ?>
                        </p>

                        <p><strong>Alamat Pengiriman:</strong>
                            <?= nl2br(e($pesanan['delivery_address'])) ?>
                        </p>
                    </div>

                    <div class="order-information">
                        <h3>Informasi Pembayaran</h3>

                        <p><strong>Metode Pembayaran:</strong>
                            <?= e($pesanan['payment_method'] ?: '-') ?>
                        </p>

                        <p><strong>Status Pembayaran:</strong>
                            <?= e($statusPembayaran[$pesanan['payment_status']] ?? $pesanan['payment_status']) ?>
                        </p>

                        <p><strong>Total Pesanan:</strong>
                            <?= rupiah($pesanan['total_amount']) ?>
                        </p>
                    </div>

                </div>

            </div>

            <!-- PRODUK YANG DIPESAN -->
            <div class="table-card order-detail-card">

                <h2>Produk yang Dipesan</h2>

                <table class="product-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($detailProduk) > 0): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($detailProduk as $item): ?>

                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        <strong><?= e($item['product_name']) ?></strong>
                                    </td>

                                    <td><?= rupiah($item['price']) ?></td>

                                    <td><?= (int)$item['quantity'] ?></td>

                                    <td><?= rupiah($item['subtotal']) ?></td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" style="text-align:center;">
                                    Belum ada detail produk pada pesanan ini.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                    <tfoot>
                        <tr>
                            <td colspan="4" style="text-align:right;">
                                <strong>Total Pembayaran</strong>
                            </td>
                            <td>
                                <strong><?= rupiah($pesanan['total_amount']) ?></strong>
                            </td>
                        </tr>
                    </tfoot>

                </table>

            </div>

            <!-- CATATAN PELANGGAN -->
            <div class="table-card order-detail-card">
                <h2>Catatan Pesanan</h2>

                <p>
                    <?= $pesanan['order_notes']
                        ? nl2br(e($pesanan['order_notes']))
                        : 'Tidak ada catatan dari pelanggan.' ?>
                </p>
            </div>

            <!-- UBAH STATUS PESANAN -->
            <div class="table-card order-detail-card">

                <h2>Ubah Status Pesanan</h2>

                <form method="POST">

                    <div class="form-group">
                        <label>Status Pesanan</label>

                        <select name="order_status" required>

                            <?php foreach ($daftarStatus as $value => $label): ?>
                                <option value="<?= e($value) ?>"
                                    <?= $status === $value ? 'selected' : '' ?>>
                                    <?= e($label) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="update_status" class="btn-add">
                            Simpan Status
                        </button>
                    </div>

                </form>

            </div>

        </section>

    </main>

</div>

</body>
</html>
