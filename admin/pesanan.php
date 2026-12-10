
<?php
$pesanan = [
    [
        'kode' => 'ORD-001',
        'pelanggan' => 'Nadia Putri',
        'tanggal' => '10 Des 2026',
        'total' => 85000,
        'status' => 'Pending'
    ],
    [
        'kode' => 'ORD-002',
        'pelanggan' => 'Alya Safitri',
        'tanggal' => '10 Des 2026',
        'total' => 125000,
        'status' => 'Diproses'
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
        'status' => 'Pending'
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
    <title>Kelola Pesanan | YI Cakes</title>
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
                <h1>Kelola Pesanan</h1>
                <p>Lihat dan kelola seluruh pesanan pelanggan.</p>
            </div>

            <!-- Filter Status -->
            <div class="order-filters">
                <button class="filter-btn active"
                    onclick="filterOrder('Semua', this)">
                    Semua Pesanan
                </button>

                <button class="filter-btn"
                    onclick="filterOrder('Pending', this)">
                    Pending
                </button>

                <button class="filter-btn"
                    onclick="filterOrder('Diproses', this)">
                    Diproses
                </button>

                <button class="filter-btn"
                    onclick="filterOrder('Selesai', this)">
                    Selesai
                </button>
            </div>

            <!-- Search -->
            <div class="product-filter">
                <input
                    type="text"
                    id="searchOrder"
                    placeholder="Cari kode pesanan atau nama pelanggan..."
                    onkeyup="searchOrder()">
            </div>

            <!-- Table -->
            <div class="table-card">

                <table class="product-table" id="orderTable">

                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($pesanan as $item): ?>

                        <tr data-status="<?= $item['status'] ?>">

                            <td>
                                <strong><?= htmlspecialchars($item['kode']) ?></strong>
                            </td>

                            <td><?= htmlspecialchars($item['pelanggan']) ?></td>

                            <td><?= $item['tanggal'] ?></td>

                            <td>
                                Rp <?= number_format($item['total'], 0, ',', '.') ?>
                            </td>

                            <td>
                                <span class="order-status <?= strtolower($item['status']) ?>">
                                    <?= $item['status'] ?>
                                </span>
                            </td>

                            <td>
                                <button class="btn-edit"
                                    onclick="alert('Detail <?= $item['kode'] ?> akan dibuat selanjutnya.')">
                                    Lihat Detail
                                </button>
                            </td>

                        </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

                <p class="table-footer">
                    Menampilkan <?= count($pesanan) ?> data pesanan.
                </p>

            </div>

        </section>

    </main>

</div>

<script>
let selectedStatus = 'Semua';

function filterOrder(status, button) {
    selectedStatus = status;

    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active');
    });

    button.classList.add('active');

    searchOrder();
}

function searchOrder() {
    let keyword = document
        .getElementById('searchOrder')
        .value.toLowerCase();

    let rows = document.querySelectorAll('#orderTable tbody tr');

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        let status = row.dataset.status;

        let matchKeyword = text.includes(keyword);
        let matchStatus = selectedStatus === 'Semua'
            || status === selectedStatus;

        row.style.display = matchKeyword && matchStatus ? '' : 'none';
    });
}
</script>

</body>
</html>
