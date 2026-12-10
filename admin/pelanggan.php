
<?php
$pelanggan = [
    [
        'nama' => 'Nadia Putri',
        'username' => 'nadiaputri',
        'email' => 'nadia@gmail.com',
        'telepon' => '081234567890',
        'tanggal' => '01 Des 2026'
    ],
    [
        'nama' => 'Alya Safitri',
        'username' => 'alyasafitri',
        'email' => 'alya@gmail.com',
        'telepon' => '082345678901',
        'tanggal' => '02 Des 2026'
    ],
    [
        'nama' => 'Siti Amelia',
        'username' => 'sitiamelia',
        'email' => 'siti@gmail.com',
        'telepon' => '083456789012',
        'tanggal' => '03 Des 2026'
    ],
    [
        'nama' => 'Dinda Maharani',
        'username' => 'dindamaharani',
        'email' => 'dinda@gmail.com',
        'telepon' => '084567890123',
        'tanggal' => '05 Des 2026'
    ],
    [
        'nama' => 'Rani Oktavia',
        'username' => 'ranioktavia',
        'email' => 'rani@gmail.com',
        'telepon' => '085678901234',
        'tanggal' => '08 Des 2026'
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pelanggan | YI Cakes</title>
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
                <h1>Kelola Pelanggan</h1>
                <p>Lihat dan pantau data pelanggan YI Cakes.</p>
            </div>

            <!-- Statistik Pelanggan -->
            <div class="customer-summary">
                <div class="stat-card">
                    <p>Total Pelanggan</p>
                    <h2><?= count($pelanggan) ?></h2>
                </div>
            </div>

            <!-- Pencarian -->
            <div class="product-filter">
                <input
                    type="text"
                    id="searchCustomer"
                    placeholder="Cari nama, username, atau email pelanggan..."
                    onkeyup="searchCustomer()">
            </div>

            <!-- Tabel Pelanggan -->
            <div class="table-card">

                <table class="product-table" id="customerTable">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($pelanggan as $index => $item): ?>

                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($item['nama']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($item['username']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($item['email']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($item['telepon']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($item['tanggal']) ?>
                            </td>
                        </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

                <p class="table-footer">
                    Menampilkan <?= count($pelanggan) ?> data pelanggan.
                </p>

            </div>

        </section>

    </main>

</div>

<script>
function searchCustomer() {

    let keyword = document
        .getElementById('searchCustomer')
        .value.toLowerCase();

    let rows = document.querySelectorAll(
        '#customerTable tbody tr'
    );

    rows.forEach(row => {

        let text = row.innerText.toLowerCase();

        row.style.display = text.includes(keyword)
            ? ''
            : 'none';

    });
}
</script>

</body>
</html>
