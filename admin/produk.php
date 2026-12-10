
<?php
$produk = [
    [
        'nama' => 'Strawberry Cake',
        'kategori' => 'Birthday Cake',
        'harga' => 85000,
        'stok' => 15,
        'status' => 'Tersedia'
    ],
    [
        'nama' => 'Chocolate Cake',
        'kategori' => 'Chocolate Cake',
        'harga' => 95000,
        'stok' => 12,
        'status' => 'Tersedia'
    ],
    [
        'nama' => 'Red Velvet',
        'kategori' => 'Premium Cake',
        'harga' => 110000,
        'stok' => 0,
        'status' => 'Habis'
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk | YI Cakes</title>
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

            <div class="product-heading">
                <div class="page-heading">
                    <h1>Kelola Produk</h1>
                    <p>Tambah, ubah, dan atur produk Sweet Berry Bakery.</p>
                </div>

                <button class="btn-add" onclick="alert('Form tambah produk akan dibuat selanjutnya.')">
                    + Tambah Produk
                </button>
            </div>

            <div class="product-filter">
                <input type="text" id="searchProduct"
                    placeholder="Cari produk..."
                    onkeyup="searchProduct()">

                <select id="filterCategory" onchange="searchProduct()">
                    <option value="">Semua Kategori</option>
                    <option value="Birthday Cake">Birthday Cake</option>
                    <option value="Chocolate Cake">Chocolate Cake</option>
                    <option value="Premium Cake">Premium Cake</option>
                </select>
            </div>

            <div class="table-card">

                <table class="product-table" id="productTable">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($produk as $index => $item): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($item['nama']) ?></strong>
                            </td>

                            <td><?= htmlspecialchars($item['kategori']) ?></td>

                            <td>
                                Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                            </td>

                            <td><?= $item['stok'] ?></td>

                            <td>
                                <span class="status <?= $item['stok'] > 0 ? 'available' : 'empty' ?>">
                                    <?= $item['status'] ?>
                                </span>
                            </td>

                            <td class="action-buttons">
                                <button class="btn-edit"
                                    onclick="alert('Fitur edit akan dibuat selanjutnya.')">
                                    Edit
                                </button>

                                <button class="btn-delete"
                                    onclick="alert('Fitur hapus akan dibuat selanjutnya.')">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>

                <p class="table-footer">
                    Menampilkan <?= count($produk) ?> data produk.
                </p>

            </div>

        </section>

    </main>

</div>

<script>
function searchProduct() {
    let input = document.getElementById("searchProduct").value.toLowerCase();
    let category = document.getElementById("filterCategory").value.toLowerCase();

    let rows = document.querySelectorAll("#productTable tbody tr");

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        let matchName = text.includes(input);
        let matchCategory = category === "" || row.cells[1].innerText.toLowerCase() === category;

        row.style.display = matchName && matchCategory ? "" : "none";
    });
}
</script>

</body>
</html>
