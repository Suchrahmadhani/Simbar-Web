-- Database: db_simbar
CREATE DATABASE IF NOT EXISTS db_simbar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_simbar;

-- Tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Tabel barang
CREATE TABLE IF NOT EXISTS barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(10) NOT NULL UNIQUE,
    nama_barang VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    harga DECIMAL(10,2) NOT NULL DEFAULT 0.00
);

-- Admin default: username = admin, password = admin123
-- Hash dihasilkan dari password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO users (username, password) VALUES
('admin', '$2y$10$E2pT3sPQ1pH4qJxK0nQz5e0aS1uV6oWcN1bM8tH0e5b6G7c8D9e0F')
ON DUPLICATE KEY UPDATE username = username;

-- Data contoh
INSERT INTO barang (kode_barang, nama_barang, kategori, stok, harga) VALUES
('BRG001', 'Laptop Asus', 'Elektronik', 10, 7500000.00),
('BRG002', 'Kaos Polos', 'Pakaian', 50, 75000.00),
('BRG003', 'Indomie Goreng', 'Makanan', 200, 3500.00)
ON DUPLICATE KEY UPDATE kode_barang = kode_barang;
