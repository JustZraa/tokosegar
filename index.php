<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$daftarBuah = getSemuaBuah($pdo);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Buah Segar — Katalog Buah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --orchard-primary: #4d7c0f;
            --orchard-accent: #65a30d;
            --orchard-bg: #f7faef;
        }
        body { background-color: var(--orchard-bg); }
        .bg-orchard { background-color: var(--orchard-primary); }
        .text-orchard { color: var(--orchard-primary); }
        .hero-section { background: linear-gradient(135deg, #4d7c0f 0%, #84cc16 100%); }
        .product-img { height: 210px; object-fit: cover; }
        .badge-orchard { background-color: #ecfccb; color: #365314; border: 1px solid #bef264; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-dark bg-orchard shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Toko Buah Segar</a>
            <div class="d-flex align-items-center gap-3">
                <a class="nav-link text-white fw-medium" href="index.php">Katalog</a>
                <a class="btn btn-warning btn-sm fw-semibold text-dark" href="admin/index.php">Panel Admin</a>
            </div>
        </div>
    </nav>

    <header class="hero-section text-white py-5 mb-4 text-center">
        <div class="container">
            <h1 class="display-6 fw-bold">Toko Buah Segar</h1>
            <p class="lead mb-0">Buah pilihan segar setiap hari langsung untuk keluarga Anda.</p>
        </div>
    </header>

    <main class="container mb-5 flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 fw-bold mb-0">Daftar Buah Tersedia</h2>
            <span class="badge badge-orchard px-3 py-2"><?= count($daftarBuah) ?> Produk</span>
        </div>

        <?php if (empty($daftarBuah)): ?>
            <div class="alert alert-warning text-center">
                Belum ada data buah yang tersedia di katalog saat ini.
            </div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                <?php foreach ($daftarBuah as $buah):
                    $gambar = $buah['gambar'] ?? '';
                    $gambarUrl = $gambar === ''
                        ? 'https://via.placeholder.com/400x210?text=Buah+Segar'
                        : (str_starts_with($gambar, 'http') ? $gambar : 'assets/' . ltrim($gambar, '/'));
                ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="<?= e($gambarUrl) ?>" class="card-img-top product-img" alt="<?= e($buah['nama_buah']) ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold"><?= e($buah['nama_buah']) ?></h5>
                                <p class="text-orchard fw-bold fs-5 mb-2"><?= e(formatRupiah($buah['harga'])) ?></p>
                                <p class="card-text text-muted small flex-grow-1"><?= nl2br(e($buah['deskripsi'])) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer class="py-3 mt-auto text-center small text-white-50" style="background-color: #1a2e05;">
        &copy; <?= date('Y') ?> Toko Buah Segar. Semua hak cipta dilindungi.
    </footer>

</body>
</html>