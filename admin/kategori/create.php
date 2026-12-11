
<?php
require_once __DIR__ . '/../../config/koneksi.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($nama === '') {
        $error = 'Nama kategori wajib diisi.';
    } else {
        // CEK NAMA KATEGORI
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id FROM categories WHERE category_name = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $nama);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        $sudahAda = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        if ($sudahAda) {
            $error = 'Nama kategori sudah digunakan.';
        } else {
            // SIMPAN KATEGORI
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO categories (category_name, description)
                 VALUES (?, ?)"
            );

            mysqli_stmt_bind_param($stmt, "ss", $nama, $deskripsi);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: index.php?pesan=tambah");
                exit;
            }

            $error = "Gagal menambahkan kategori: " . mysqli_stmt_error($stmt);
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
    <title>Tambah Kategori | YI Cakes</title>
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
                <h1>Tambah Kategori</h1>
                <p>Tambahkan kategori produk baru ke YI Cakes.</p>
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
                                placeholder="Masukkan nama kategori"
                                value="<?= e($_POST['nama'] ?? '') ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi Kategori</label>
                            <textarea name="deskripsi" rows="4"
                                placeholder="Jelaskan kategori produk..."><?= e($_POST['deskripsi'] ?? '') ?></textarea>
                        </div>

                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-add">
                            Simpan Kategori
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
