
<?php
require_once __DIR__ . '/../../config/koneksi.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// PROSES HAPUS PRODUK
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];

    // Ambil nama gambar
    $stmt = mysqli_prepare($conn, "SELECT image FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $gambar);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    // Hapus data produk
    $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);

        // Hapus file gambar jika ada
        if ($gambar) {
            $path = __DIR__ . '/../../assets/images/products/' . basename($gambar);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header("Location: index.php?pesan=hapus");
        exit;
    }

    $error = "Gagal menghapus produk: " . mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
}

// AMBIL DATA PRODUK
$query = mysqli_query($conn, "
    SELECT p.*, c.category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.id DESC
");

if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($conn));
}

// AMBIL KATEGORI UNTUK FILTER
$kategori = mysqli_query($conn, "
    SELECT * FROM categories
    WHERE is_active = 1
    ORDER BY category_name ASC
");

$totalProduk = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk | YI Cakes</title>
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
                    <h1>Kelola Produk</h1>
                    <p>Tambah, ubah, dan atur produk YI Cakes.</p>
                </div>

                <a href="create.php" class="btn-add">+ Tambah Produk</a>
            </div>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'hapus'): ?>
                <div class="alert-success">Produk berhasil dihapus!</div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert-error"><?= e($error) ?></div>
            <?php endif; ?>

            <div class="product-filter">
                <input type="text" id="searchProduct"
                    placeholder="Cari produk..." onkeyup="searchProduct()">

                <select id="filterCategory" onchange="searchProduct()">
                    <option value="">Semua Kategori</option>
                    <?php while ($kat = mysqli_fetch_assoc($kategori)): ?>
                        <option value="<?= e($kat['category_name']) ?>">
                            <?= e($kat['category_name']) ?>
                        </option>
                    <?php endwhile; ?>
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
                    <?php if ($totalProduk > 0): ?>
                        <?php while ($item = mysqli_fetch_assoc($query)): ?>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <?php if (!empty($item['image'])): ?>
                                            <img
                                                src="../../assets/images/products/<?= rawurlencode($item['image']) ?>"
                                                class="product-thumbnail"
                                                alt="<?= e($item['product_name']) ?>">
                                        <?php endif; ?>

                                        <strong><?= e($item['product_name']) ?></strong>
                                    </div>
                                </td>

                                <td><?= e($item['category_name'] ?? 'Tanpa Kategori') ?></td>

                                <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>

                                <td><?= e($item['stock']) ?></td>

                                <td>
                                    <span class="status <?= $item['stock'] > 0 ? 'available' : 'empty' ?>">
                                        <?= $item['stock'] > 0 ? 'Tersedia' : 'Habis' ?>
                                    </span>
                                </td>

                                <td class="action-buttons">
                                    <a href="edit.php?id=<?= (int)$item['id'] ?>"
                                       class="btn-edit">Edit</a>

                                    <form method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        <input type="hidden" name="id"
                                            value="<?= (int)$item['id'] ?>">
                                        <button type="submit" name="hapus"
                                            class="btn-delete">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align:center;">
                                Belum ada data produk.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>

                <p class="table-footer">
                    Menampilkan <?= $totalProduk ?> data produk.
                </p>

            </div>
        </section>
    </main>
</div>

<script>
function searchProduct() {
    const input = document.getElementById("searchProduct").value.toLowerCase();
    const category = document.getElementById("filterCategory").value.toLowerCase();
    const rows = document.querySelectorAll("#productTable tbody tr");

    rows.forEach(row => {
        const name = row.cells[0].innerText.toLowerCase();
        const categoryName = row.cells[1].innerText.toLowerCase();

        row.style.display =
            name.includes(input) &&
            (category === "" || categoryName === category) ? "" : "none";
    });
}
</script>

</body>
</html>
