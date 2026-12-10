
<?php
$kategori = [
    [
        'nama' => 'Birthday Cake',
        'deskripsi' => 'Kue untuk perayaan ulang tahun',
        'jumlah' => 12
    ],
    [
        'nama' => 'Chocolate Cake',
        'deskripsi' => 'Aneka kue berbahan cokelat',
        'jumlah' => 8
    ],
    [
        'nama' => 'Premium Cake',
        'deskripsi' => 'Kue dengan bahan premium',
        'jumlah' => 10
    ],
    [
        'nama' => 'Wedding Cake',
        'deskripsi' => 'Kue untuk acara pernikahan',
        'jumlah' => 5
    ],
    [
        'nama' => 'Cupcake',
        'deskripsi' => 'Kue berukuran kecil dengan topping',
        'jumlah' => 10
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori | YI Cakes</title>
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
                    <h1>Kelola Kategori</h1>
                    <p>Atur dan kelola kategori produk YI Cakes.</p>
                </div>

                <button class="btn-add"
                    onclick="alert('Form tambah kategori akan dibuat selanjutnya.')">
                    + Tambah Kategori
                </button>
            </div>

            <div class="product-filter">
                <input
                    type="text"
                    id="searchCategory"
                    placeholder="Cari kategori..."
                    onkeyup="searchCategory()">
            </div>

            <div class="table-card">

                <table class="product-table" id="categoryTable">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Produk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($kategori as $index => $item): ?>

                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($item['nama']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($item['deskripsi']) ?>
                            </td>

                            <td>
                                <?= $item['jumlah'] ?> Produk
                            </td>

                            <td class="action-buttons">

                                <button class="btn-edit"
                                    onclick="alert('Form edit kategori akan dibuat selanjutnya.')">
                                    Edit
                                </button>

                                <button class="btn-delete"
                                    onclick="alert('Fitur hapus kategori akan dibuat selanjutnya.')">
                                    Hapus
                                </button>

                            </td>
                        </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

                <p class="table-footer">
                    Menampilkan <?= count($kategori) ?> kategori.
                </p>

            </div>

        </section>

    </main>

</div>

<script>
function searchCategory() {
    let input = document
        .getElementById("searchCategory")
        .value.toLowerCase();

    let rows = document.querySelectorAll(
        "#categoryTable tbody tr"
    );

    rows.forEach(row => {
        let categoryName = row.cells[1]
            .innerText.toLowerCase();

        row.style.display = categoryName.includes(input)
            ? ""
            : "none";
    });
}
</script>

</body>
</html>
