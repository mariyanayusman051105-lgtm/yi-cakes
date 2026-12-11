
<?php
require_once __DIR__ . '/../../config/koneksi.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $kategori = !empty($_POST['kategori']) ? (int)$_POST['kategori'] : null;
    $harga = (float)($_POST['harga'] ?? 0);
    $stok = (int)($_POST['stok'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($nama === '') {
        $error = 'Nama produk wajib diisi.';
    } elseif ($harga <= 0) {
        $error = 'Harga harus lebih dari 0.';
    } elseif ($stok < 0) {
        $error = 'Stok tidak boleh kurang dari 0.';
    } else {
        $gambar = null;

        // PROSES UPLOAD GAMBAR
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['gambar'];
            $uploadDir = __DIR__ . '/../../assets/images/products/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $error = 'Upload gambar gagal.';
            } elseif ($file['size'] > 2 * 1024 * 1024) {
                $error = 'Ukuran gambar maksimal 2 MB.';
            } else {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);

                $allowed = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                if (!isset($allowed[$mime])) {
                    $error = 'Format gambar harus JPG, PNG, atau WEBP.';
                } else {
                    $gambar = uniqid('produk_', true) . '.' . $allowed[$mime];

                    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $gambar)) {
                        $error = 'Gagal menyimpan gambar.';
                        $gambar = null;
                    }
                }
            }
        }

        if ($error === '') {
            $stmt = mysqli_prepare($conn, "
                INSERT INTO products
                (category_id, product_name, description, price, stock, image)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            mysqli_stmt_bind_param(
                $stmt, "issdis",
                $kategori, $nama, $deskripsi, $harga, $stok, $gambar
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: index.php?pesan=tambah");
                exit;
            } else {
                $error = "Gagal menambahkan produk: " . mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);

                if ($gambar && is_file($uploadDir . $gambar)) {
                    unlink($uploadDir . $gambar);
                }
            }
        }
    }
}

$kategori = mysqli_query($conn, "
    SELECT * FROM categories
    WHERE is_active = 1
    ORDER BY category_name ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk | YI Cakes</title>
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
                <h1>Tambah Produk</h1>
                <p>Masukkan informasi produk baru YI Cakes.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert-error"><?= e($error) ?></div>
            <?php endif; ?>

            <div class="table-card product-form-card">
                <form method="POST" enctype="multipart/form-data">

                    <div class="category-form-grid">

                        <div class="form-group">
                            <label>Nama Produk</label>
                            <input type="text" name="nama"
                                value="<?= e($_POST['nama'] ?? '') ?>"
                                placeholder="Masukkan nama produk" required>
                        </div>

                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="kategori">
                                <option value="">Pilih Kategori</option>
                                <?php while ($kat = mysqli_fetch_assoc($kategori)): ?>
                                    <option value="<?= (int)$kat['id'] ?>"
                                        <?= (($_POST['kategori'] ?? '') == $kat['id']) ? 'selected' : '' ?>>
                                        <?= e($kat['category_name']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Harga (Rp)</label>
                            <input type="number" name="harga" min="1"
                                value="<?= e($_POST['harga'] ?? '') ?>"
                                placeholder="Contoh: 85000" required>
                        </div>

                        <div class="form-group">
                            <label>Stok</label>
                            <input type="number" name="stok" min="0"
                                value="<?= e($_POST['stok'] ?? '0') ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Gambar Produk</label>
                            <input type="file" name="gambar"
                                accept=".jpg,.jpeg,.png,.webp">
                            <small>JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi Produk</label>
                            <textarea name="deskripsi" rows="4"
                                placeholder="Deskripsi produk..."><?= e($_POST['deskripsi'] ?? '') ?></textarea>
                        </div>

                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-add">Simpan Produk</button>
                        <a href="index.php" class="btn-cancel">Batal</a>
                    </div>

                </form>
            </div>
        </section>
    </main>
</div>

</body>
</html>
