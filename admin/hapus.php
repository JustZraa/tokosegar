<?php
require_once __DIR__ . '/../includes/auth.php';
wajibLoginAdmin('../login.php');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$status = ($id && hapusBuah($pdo, $id))
    ? 'sukses=' . urlencode('Data buah berhasil dihapus.')
    : 'error=' . urlencode('Data buah gagal dihapus atau tidak ditemukan.');

header("Location: index.php?{$status}");
exit;