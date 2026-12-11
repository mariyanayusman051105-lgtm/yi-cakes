
<?php
require_once __DIR__ . '/../../config/koneksi.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$id = (int)($_GET['id'] ?? 0);
$error = '';

// AMBIL DATA PRODUK
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$produk = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$produk) {
    header("Location: index.php");
    exit;
}

// PROSES UPDATE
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
        $gambar = $produk['image'];
        $gambarBaru = null;
        $uploadDir = __DIR__ . '/../../assets/images/products/';

        // UPLOAD GAMBAR BARU JIKA DIPILIH
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['gambar'];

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
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0775, true);
                    }

                    $gambarBaru = uniqid('produk_', true) . '.' . $allowed[$mime];

                    if (move_uploaded_file($file['tmp_name'], $uploadDir . $gambarBaru)) {
                        $gambar = $gambarBaru;
                    } else {
                        $error = 'Gagal menyimpan gambar.';
                        $gambarBaru = null;
                    }
                }
            }
        }

        if ($error === '') {
            $stmt = mysqli_prepare($conn, "
                UPDATE products
                SET category_id = ?,
                    product_name = ?,
                    description = ?,
                    price = ?,
                    stock = ?,
                    image = ?
                WHERE id = ?
            ");

            mysqli_stmt_bind_param(
                $stmt, "issdisi",
                $kategori, $nama, $deskripsi, $harga, $stok, $gambar, $id
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);

                // Hapus gambar lama setelah update berhasil
                if ($gambarBaru && !empty($produk['image'])) {
                    $gambarLama = $uploadDir . basename($produk['image']);

                    if (is_file($gambarLama)) {
                        unlink($gambarLama);
                    }
                }

                header("Location: index.php?pesan=edit");
                exit;
            } else {
                $error = "Gagal memperbarui produk: " . mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);

                if ($gambarBaru && is_file($uploadDir . $gambarBaru)) {
                    unlink($uploadDir . $gambarBaru);
                }
            }
        }
    }
}

// AMBIL KATEGORI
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
    <title>Edit Produk | YI Cakes</title>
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
                <h1>Edit Produk</h1>
                <p>Ubah informasi produk YI Cakes.</p>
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
                                value="<?= e($_POST['nama'] ?? $produk['product_name']) ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="kategori">
                                <option value="">Pilih Kategori</option>
                                <?php while ($kat = mysqli_fetch_assoc($kategori)): ?>
                                    <option value="<?= (int)$kat['id'] ?>"
                                        <?= (($_POST['kategori'] ?? $produk['category_id']) == $kat['id']) ? 'selected' : '' ?>>
                                        <?= e($kat['category_name']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Harga (Rp)</label>
                            <input type="number" name="harga" min="1"
                                value="<?= e($_POST['harga'] ?? $produk['price']) ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Stok</label>
                            <input type="number" name="stok" min="0"
                                value="<?= e($_POST['stok'] ?? $produk['stock']) ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Gambar Produk</label>
                            <input type="file" name="gambar"
                                accept=".jpg,.jpeg,.png,.webp">
                            <small>Biarkan kosong jika tidak ingin mengganti gambar.</small>

                            <?php if (!empty($produk['image'])): ?>
                                <img
                                    src="../../assets/images/products/<?= rawurlencode($produk['image']) ?>"
                                    width="120"
                                    alt="Gambar produk">
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi Produk</label>
                            <textarea name="deskripsi" rows="4"><?= e($_POST['deskripsi'] ?? $produk['description']) ?></textarea>
                        </div>

                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-add">Simpan Perubahan</button>
                        <a href="index.php" class="btn-cancel">Batal</a>
                    </div>

                </form>
            </div>
        </section>
    </main>
</div>

</body>
</html>
