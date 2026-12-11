
<?php
require_once __DIR__ . '/../../config/koneksi.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$error = '';

// PROSES HAPUS KATEGORI
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    $id = (int)($_POST['id'] ?? 0);

    $stmt = mysqli_prepare($conn, "DELETE FROM categories WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: index.php?pesan=hapus");
        exit;
    }

    $error = "Gagal menghapus kategori: " . mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
}

// AMBIL DATA KATEGORI DAN JUMLAH PRODUK
$query = mysqli_query($conn, "
    SELECT c.id, c.category_name, c.description,
           COUNT(p.id) AS jumlah_produk
    FROM categories c
    LEFT JOIN products p ON c.id = p.category_id
    GROUP BY c.id, c.category_name, c.description
    ORDER BY c.id DESC
");

if (!$query) {
    die("Gagal mengambil data kategori: " . mysqli_error($conn));
}

$totalKategori = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori | YI Cakes</title>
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
                    <h1>Kelola Kategori</h1>
                    <p>Atur kategori produk YI Cakes.</p>
                </div>

                <a href="create.php" class="btn-add">
                    + Tambah Kategori
                </a>
            </div>

            <?php if (isset($_GET['pesan'])): ?>
                <div class="alert-success">
                    <?php
                    if ($_GET['pesan'] === 'tambah') {
                        echo 'Kategori berhasil ditambahkan!';
                    } elseif ($_GET['pesan'] === 'edit') {
                        echo 'Kategori berhasil diperbarui!';
                    } elseif ($_GET['pesan'] === 'hapus') {
                        echo 'Kategori berhasil dihapus!';
                    }
                    ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert-error"><?= e($error) ?></div>
            <?php endif; ?>

            <div class="product-filter">
                <input type="text" id="searchCategory"
                    placeholder="Cari kategori..."
                    onkeyup="searchCategory()">
            </div>

            <div class="table-card">

                <table class="product-table" id="categoryTable">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Produk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($totalKategori > 0): ?>
                            <?php $no = 1; ?>
                            <?php while ($item = mysqli_fetch_assoc($query)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        <strong><?= e($item['category_name']) ?></strong>
                                    </td>

                                    <td><?= e($item['description'] ?: '-') ?></td>

                                    <td><?= (int)$item['jumlah_produk'] ?> produk</td>

                                    <td class="action-buttons">
                                        <a href="edit.php?id=<?= (int)$item['id'] ?>"
                                           class="btn-edit">Edit</a>

                                        <form method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kategori ini? Produk dalam kategori ini akan menjadi tanpa kategori.')">

                                            <input type="hidden" name="id"
                                                value="<?= (int)$item['id'] ?>">

                                            <button type="submit" name="hapus"
                                                class="btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align:center;">
                                    Belum ada kategori.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <p class="table-footer">
                    Menampilkan <?= $totalKategori ?> data kategori.
                </p>

            </div>

        </section>
    </main>
</div>

<script>
function searchCategory() {
    const input = document.getElementById("searchCategory").value.toLowerCase();
    const rows = document.querySelectorAll("#categoryTable tbody tr");

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(input)
            ? "" : "none";
    });
}
</script>

</body>
</html>
