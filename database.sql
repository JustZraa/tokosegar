CREATE DATABASE IF NOT EXISTS toko_buah_segar CHARACTER SET utf8mb4;
USE toko_buah_segar;

CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_buah VARCHAR(100) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255) NOT NULL
);

INSERT INTO produk (nama_buah, harga, deskripsi, gambar) VALUES
('Apel Fuji Premium', 35000, 'Apel impor renyah, manis, dan kaya serat. Cocok untuk konsumsi harian maupun parcel buah.', 'uploads/apel-fuji.jpg'),
('Jeruk Santang Madu', 28000, 'Jeruk tanpa biji dengan rasa manis segar dan kandungan vitamin C tinggi.', 'uploads/jeruk-santang.jpg'),
('Mangga Harumanis', 24000, 'Mangga matang pohon beraroma harum khas dengan daging buah tebal dan manis.', 'uploads/mangga-harumanis.jpg');