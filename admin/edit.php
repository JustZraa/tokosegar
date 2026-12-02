<?php
require_once __DIR__ . '/../includes/auth.php';
wajibLoginAdmin('../login.php');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$buah = $id ? getBuahById($pdo, $id) : null;
if (!$buah) {
    header('Location: index.php?error=' . urlencode('Data buah tidak ditemukan.'));
    exit;
}

$errors = [];
$namaBuah = $buah['nama_buah'];
$harga = (string) (int) $buah['harga'];
$deskripsi = $buah['deskripsi'];
$gambarLama = $buah['gambar'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaBuah = trim($_POST['nama_buah'] ?? '');
    $harga = trim($_POST['harga'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($namaBuah === '' || mb_strlen($namaBuah) > 100) {
        $errors[] = 'Nama buah wajib diisi (maksimal 100 karakter).';
    }
    if ($harga === '' || !is_numeric($harga) || (float) $harga < 0) {
        $errors[] = 'Harga harus berupa angka positif.';
    }
    if ($deskripsi === '') {
        $errors[] = 'Deskripsi wajib diisi.';
    }

    $gambarFinal = $gambarLama;
    $gambarBaru = false;

    if (($_FILES['gambar']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $upload = uploadGambarBuah($_FILES['gambar']);
        if (!$upload['sukses']) {
            $errors[] = $upload['pesan'];
        } else {
            $gambarFinal = $upload['path'];
            $gambarBaru = true;
        }
    }

    if (empty($errors)) {
        if (updateBuah($pdo, $id, $namaBuah, (float) $harga, $deskripsi, $gambarFinal)) {
            if ($gambarBaru) {
                hapusFileGambar($gambarLama);
            }
            header('Location: index.php?sukses=' . urlencode('Data buah berhasil diperbarui.'));
            exit;
        }
        if ($gambarBaru) {
            hapusFileGambar($gambarFinal);
        }
        $errors[] = 'Gagal memperbarui data ke database.';
    }
}

$previewImg = $gambarLama === ''
    ? 'https://via.placeholder.com/160x120?text=No+Img'
    : (str_starts_with($gambarLama, 'http') ? $gambarLama : '../assets/' . ltrim($gambarLama, '/'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buah — Admin Toko Buah Segar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f7faef; }
        .bg-orchard { background-color: #4d7c0f; }
        .btn-orchard { background-color: #4d7c0f; color: #fff; }
        .btn-orchard:hover { background-color: #365314; color: #fff; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-orchard shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Admin — Toko Buah Segar</a>
            <a href="index.php" class="btn btn-outline-light btn-sm">Kembali</a>
        </div>
    </nav>

    <main class="container mb-5" style="max-width: 680px;">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h1 class="h4 fw-bold mb-4">Edit Data Buah</h1>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="edit.php?id=<?= $id ?>" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="nama_buah" class="form-label">Nama Buah</label>
                        <input type="text" id="nama_buah" name="nama_buah" class="form-control"
                               maxlength="100" value="<?= e($namaBuah) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga (Rp)</label>
                        <input type="number" id="harga" name="harga" class="form-control"
                               step="1" min="0" value="<?= e($harga) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control" required><?= e($deskripsi) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Gambar Saat Ini</label>
                        <img src="<?= e($previewImg) ?>" alt="<?= e($namaBuah) ?>"
                             class="img-thumbnail mb-2" style="max-height: 140px;">
                    </div>

                    <div class="mb-4">
                        <label for="gambar" class="form-label">Ganti Gambar (Opsional — JPG, PNG, WEBP, Maks. 2 MB)</label>
                        <input type="file" id="gambar" name="gambar" class="form-control"
                               accept="image/jpeg,image/png,image/webp">
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-orchard fw-semibold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

</body>
</html>