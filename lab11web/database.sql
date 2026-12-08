-- Database: latihan_1
CREATE DATABASE IF NOT EXISTS latihan_1 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE latihan_1;

CREATE TABLE IF NOT EXISTS data_barang (
    id_barang INT(10) AUTO_INCREMENT PRIMARY KEY,
    kategori VARCHAR(30),
    nama VARCHAR(30),
    gambar VARCHAR(100),
    harga_beli DECIMAL(10,0),
    harga_jual DECIMAL(10,0),
    stok INT(4)
);

CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

-- Contoh mengubah role pengguna menjadi admin setelah registrasi:
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
