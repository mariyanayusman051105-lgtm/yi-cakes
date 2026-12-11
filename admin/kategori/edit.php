
<?php
require_once __DIR__ . '/../../config/koneksi.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$id = (int)($_GET['id'] ?? 0);
$error = '';

// AMBIL DATA KATEGORI
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM categories WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$kategori = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$kategori) {
    header("Location: index.php");
    exit;
}

// PROSES UPDATE KATEGORI
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($nama === '') {
        $error = 'Nama kategori wajib diisi.';
    } else {
        // CEK DUPLIKASI NAMA, KECUALI DATA SENDIRI
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id FROM categories
             WHERE category_name = ? AND id != ?"
        );

        mysqli_stmt_bind_param($stmt, "si", $nama, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        $sudahAda = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        if ($sudahAda) {
            $error = 'Nama kategori sudah digunakan.';
        } else {
            // UPDATE DATA
            $stmt = mysqli_prepare(
                $conn,
                "UPDATE categories
                 SET category_name = ?, description = ?
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssi",
                $nama,
                $deskripsi,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: index.php?pesan=edit");
                exit;
            }

            $error = "Gagal memperbarui kategori: " . mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori | YI Cakes</title>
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
                <h1>Edit Kategori</h1>
                <p>Perbarui informasi kategori produk.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert-error"><?= e($error) ?></div>
            <?php endif; ?>

            <div class="table-card product-form-card">

                <form method="POST">

                    <div class="category-form-grid">

                        <div class="form-group">
                            <label>Nama Kategori</label>
                            <input type="text" name="nama"
                                value="<?= e($_POST['nama'] ?? $kategori['category_name']) ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi Kategori</label>
                            <textarea name="deskripsi" rows="4"><?= e($_POST['deskripsi'] ?? $kategori['description']) ?></textarea>
                        </div>

                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-add">
                            Simpan Perubahan
                        </button>

                        <a href="index.php" class="btn-cancel">
                            Batal
                        </a>
                    </div>

                </form>

            </div>

        </section>
    </main>
</div>

</body>
</html>
