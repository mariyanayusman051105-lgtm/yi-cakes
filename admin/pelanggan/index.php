
<?php
require_once __DIR__ . '/../../config/koneksi.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// AMBIL DATA PELANGGAN
$query = mysqli_query($conn, "
    SELECT
        u.id,
        u.full_name,
        u.username,
        u.email,
        u.phone,
        u.is_active,
        u.created_at,
        COUNT(o.id) AS jumlah_pesanan
    FROM users u
    LEFT JOIN orders o ON u.id = o.user_id
    WHERE u.role = 'customer'
    GROUP BY
        u.id, u.full_name, u.username,
        u.email, u.phone, u.is_active, u.created_at
    ORDER BY u.id DESC
");

if (!$query) {
    die('Gagal mengambil data pelanggan: ' . mysqli_error($conn));
}

$totalPelanggan = mysqli_num_rows($query);

// HITUNG PELANGGAN AKTIF
$aktifQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM users
    WHERE role = 'customer' AND is_active = 1
");

$pelangganAktif = mysqli_fetch_assoc($aktifQuery)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pelanggan | YI Cakes</title>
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
                <h1>Kelola Pelanggan</h1>
                <p>Lihat dan pantau data pelanggan YI Cakes.</p>
            </div>

            <!-- STATISTIK PELANGGAN -->
            <div class="stat-grid">

                <div class="stat-card">
                    <h3>Total Pelanggan</h3>
                    <h2><?= (int)$totalPelanggan ?></h2>
                </div>

                <div class="stat-card">
                    <h3>Pelanggan Aktif</h3>
                    <h2><?= (int)$pelangganAktif ?></h2>
                </div>

            </div>

            <!-- PENCARIAN -->
            <div class="product-filter">
                <input
                    type="text"
                    id="searchCustomer"
                    placeholder="Cari nama, username, atau email pelanggan..."
                    onkeyup="searchCustomer()">
            </div>

            <!-- TABEL PELANGGAN -->
            <div class="table-card">

                <table class="product-table" id="customerTable">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pelanggan</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Jumlah Pesanan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($totalPelanggan > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($item = mysqli_fetch_assoc($query)): ?>

                            <tr>

                                <td><?= $no++ ?></td>

                                <td>
                                    <strong><?= e($item['full_name']) ?></strong>
                                </td>

                                <td><?= e($item['username']) ?></td>

                                <td><?= e($item['email']) ?></td>

                                <td><?= e($item['phone'] ?: '-') ?></td>

                                <td><?= (int)$item['jumlah_pesanan'] ?> pesanan</td>

                                <td>
                                    <span class="status <?= $item['is_active'] ? 'available' : 'empty' ?>">
                                        <?= $item['is_active'] ? 'Aktif' : 'Tidak Aktif' ?>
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
                                Belum ada pelanggan terdaftar.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

                <p class="table-footer">
                    Menampilkan <?= $totalPelanggan ?> data pelanggan.
                </p>

            </div>

        </section>

    </main>

</div>

<script>
function searchCustomer() {
    const keyword = document
        .getElementById('searchCustomer')
        .value.toLowerCase();

    const rows = document.querySelectorAll('#customerTable tbody tr');

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(keyword)
            ? '' : 'none';
    });
}
</script>

</body>
</html>
