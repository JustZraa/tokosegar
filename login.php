<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (isAdminLoggedIn()) {
    header('Location: admin/index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verifikasiLoginAdmin($_POST['username'] ?? '', $_POST['password'] ?? '')) {
        header('Location: admin/index.php');
        exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Toko Buah Segar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f7faef; }
        .btn-orchard { background-color: #4d7c0f; color: #fff; }
        .btn-orchard:hover { background-color: #365314; color: #fff; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="card shadow-sm border-0 w-100" style="max-width: 380px;">
        <div class="card-body p-4">
            <h1 class="h4 fw-bold text-center mb-1">Login Admin</h1>
            <p class="text-muted text-center small mb-4">Toko Buah Segar</p>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger py-2 small"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-orchard w-100 fw-semibold">Masuk</button>
            </form>

            <div class="text-center mt-3">
                <a href="index.php" class="text-decoration-none small text-muted">&larr; Kembali ke Katalog</a>
            </div>
        </div>
    </div>
</body>
</html>