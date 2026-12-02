<?php
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function formatRupiah(float|int|string $angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function getSemuaBuah(PDO $pdo): array
{
    return $pdo->query('SELECT * FROM produk ORDER BY id DESC')->fetchAll();
}

function getBuahById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM produk WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function uploadGambarBuah(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['sukses' => false, 'pesan' => 'File gambar wajib dipilih.'];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['sukses' => false, 'pesan' => 'Terjadi kesalahan saat mengunggah file.'];
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return ['sukses' => false, 'pesan' => 'Ukuran file maksimal 2 MB.'];
    }

    $allowedMime = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowedMime[$mimeType])) {
        return ['sukses' => false, 'pesan' => 'Format gambar harus JPG, PNG, atau WEBP.'];
    }

    $uploadDir = __DIR__ . '/../assets/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $namaFileBaru = 'buah_' . uniqid('', true) . '.' . $allowedMime[$mimeType];
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $namaFileBaru)) {
        return ['sukses' => false, 'pesan' => 'Gagal memindahkan file ke folder tujuan.'];
    }

    return ['sukses' => true, 'path' => 'uploads/' . $namaFileBaru];
}

function hapusFileGambar(?string $pathGambar): void
{
    $bersih = ltrim((string) $pathGambar, '/');
    if (str_starts_with($bersih, 'uploads/')) {
        $file = __DIR__ . '/../assets/' . $bersih;
        if (is_file($file)) {
            unlink($file);
        }
    }
}

function tambahBuah(PDO $pdo, string $namaBuah, float $harga, string $deskripsi, string $gambar): bool
{
    $stmt = $pdo->prepare('INSERT INTO produk (nama_buah, harga, deskripsi, gambar) VALUES (?, ?, ?, ?)');
    return $stmt->execute([trim($namaBuah), $harga, trim($deskripsi), $gambar]);
}

function updateBuah(PDO $pdo, int $id, string $namaBuah, float $harga, string $deskripsi, string $gambar): bool
{
    $stmt = $pdo->prepare('UPDATE produk SET nama_buah = ?, harga = ?, deskripsi = ?, gambar = ? WHERE id = ?');
    return $stmt->execute([trim($namaBuah), $harga, trim($deskripsi), $gambar, $id]);
}

function hapusBuah(PDO $pdo, int $id): bool
{
    $data = getBuahById($pdo, $id);
    if (!$data) {
        return false;
    }

    $stmt = $pdo->prepare('DELETE FROM produk WHERE id = ?');
    if ($stmt->execute([$id])) {
        hapusFileGambar($data['gambar'] ?? null);
        return true;
    }
    return false;
}