<?php
require_once __DIR__ . '/../includes/auth.php';
wajibLoginAdmin('../login.php');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$daftarBuah = getSemuaBuah($pdo);
$pesanSukses = $_GET['sukses'] ?? '';
$pesanError = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Toko Buah Segar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .thumb-img {
            width: 72px;
            height: 54px;
            object-fit: cover;
            border-radius: 6px;
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Admin — Toko Buah Segar</a>
            <div class="d-flex gap-2">
                <a href="../index.php" target="_blank" class="btn btn-outline-light btn-sm">Lihat Katalog</a>
                <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <main class="container mb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h1 class="h3 fw-bold mb-0">Manajemen Data Buah</h1>
                <small class="text-muted">Login sebagai: <?= e((string) ($_SESSION['admin_username'] ?? 'admin')) ?></small>
            </div>
            <a href="tambah.php" class="btn btn-success">+ Tambah Buah</a>
        </div>

        <?php if ($pesanSukses !== ''): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= e($pesanSukses) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($pesanError !== ''): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= e($pesanError) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 60px;">No</th>
                                <th style="width: 95px;">Gambar</th>
                                <th>Nama Buah</th>
                                <th>Harga</th>
                                <th>Deskripsi</th>
                                <th class="text-end pe-3" style="width: 160px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($daftarBuah)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        Belum ada data buah. Klik <strong>+ Tambah Buah</strong> untuk menambahkan.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($daftarBuah as $index => $buah): ?>
                                    <?php
                                    $imgSrc = !empty($buah['gambar'])
                                        ? (str_starts_with($buah['gambar'], 'http') ? $buah['gambar'] : '../assets/' . ltrim($buah['gambar'], '/'))
                                        : 'https://via.placeholder.com/72x54?text=No+Img';
                                    ?>
                                    <tr>
                                        <td class="ps-3"><?= $index + 1 ?></td>
                                        <td>
                                            <img src="<?= e($imgSrc) ?>" alt="<?= e($buah['nama_buah']) ?>" class="thumb-img border">
                                        </td>
                                        <td class="fw-semibold"><?= e($buah['nama_buah']) ?></td>
                                        <td><?= e(formatRupiah($buah['harga'])) ?></td>
                                        <td class="text-muted small"><?= e(mb_strimwidth($buah['deskripsi'], 0, 90, '...')) ?></td>
                                        <td class="text-end pe-3">
                                            <a href="edit.php?id=<?= (int) $buah['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="hapus.php?id=<?= (int) $buah['id'] ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Yakin ingin menghapus data buah ini?');">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>