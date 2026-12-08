CREATE DATABASE IF NOT EXISTS batik_raja;
USE batik_raja;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS produk_batik (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_motif VARCHAR(100) NOT NULL,
    kategori VARCHAR(50),
    harga INT NOT NULL,
    stok INT NOT NULL,
    asal_daerah VARCHAR(100),
    bahan VARCHAR(100),
    ukuran VARCHAR(50),
    deskripsi TEXT,
    gambar_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Seed Data untuk Admin (Password: password123)
INSERT IGNORE INTO users (username, password_hash, role) VALUES 
('admin', '$2y$10$jZKNu8A8u.tLzKzNSWuEUemtsQR00DqkIsgFFTna2ZJHESNm0TLdm', 'admin');

-- Seed Data untuk Produk Batik
INSERT INTO produk_batik (nama_motif, kategori, harga, stok, asal_daerah, bahan, ukuran, deskripsi, gambar_url) VALUES 
('Batik Cap Lereng Liris', 'Batik Cap', 150000, 20, 'Yogyakarta', 'Katun Prima', '2m x 1.15m', 'Batik dengan motif lereng liris yang khas, cocok untuk dibuat kemeja atau dress.', 'https://images.unsplash.com/photo-1596459345244-8d99c4d9b4b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
('Batik Tulis Sekar Jagad', 'Batik Tulis', 850000, 5, 'Solo', 'Sutra', '2.5m x 1.15m', 'Motif sekar jagad melambangkan keindahan dan keragaman di seluruh dunia. Dibuat dengan teknik tulis tangan asli.', 'https://images.unsplash.com/photo-1605338166540-192660a927de?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
('Batik Cap Sogan Truntum', 'Batik Cap', 200000, 15, 'Solo', 'Katun Primisima', '2m x 1.15m', 'Warna sogan klasik dengan motif truntum yang biasa digunakan untuk upacara pernikahan.', 'https://images.unsplash.com/photo-1604085449265-02df595fc0c9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
('Batik Tulis Kawung', 'Batik Tulis', 750000, 8, 'Yogyakarta', 'Katun Kereta Kencana', '2m x 1.15m', 'Motif kawung melambangkan kesucian dan harapan yang baik.', 'https://images.unsplash.com/photo-1596459345167-18f4a3fbaf32?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
('Batik Cap Parang Rusak', 'Batik Cap', 180000, 12, 'Yogyakarta', 'Katun Prima', '2m x 1.15m', 'Motif parang rusak adalah salah satu motif paling kuno, dulunya hanya dipakai oleh keluarga kerajaan.', 'https://images.unsplash.com/photo-1628148858223-baab99d98eec?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
('Batik Tulis Mega Mendung', 'Batik Tulis', 900000, 3, 'Cirebon', 'Sutra Halus', '2.5m x 1.15m', 'Motif awan mega mendung dengan gradasi warna biru yang memukau. Khas Cirebon.', 'https://images.unsplash.com/photo-1604085449265-02df595fc0c9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');
