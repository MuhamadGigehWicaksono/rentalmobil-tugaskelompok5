-- =============================================
-- Database: db_rental_mobil
-- Praktikum Web Programming - CRUD CodeIgniter 4
-- Cara pakai: buka phpMyAdmin > Import > pilih file ini
-- =============================================

CREATE DATABASE IF NOT EXISTS db_rental_mobil;
USE db_rental_mobil;

CREATE TABLE IF NOT EXISTS tb_mobil (
    id_mobil INT(11) AUTO_INCREMENT PRIMARY KEY,
    no_polisi VARCHAR(15) NOT NULL,
    nama_mobil VARCHAR(100) NOT NULL,
    merk VARCHAR(50) NOT NULL,
    tahun INT(4) NOT NULL,
    harga_sewa INT(11) NOT NULL,
    status ENUM('Tersedia','Disewa') NOT NULL DEFAULT 'Tersedia',
    foto VARCHAR(255) DEFAULT NULL,
    created_at DATETIME DEFAULT NULL,
    updated_at DATETIME DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data contoh
INSERT INTO tb_mobil (no_polisi, nama_mobil, merk, tahun, harga_sewa, status, foto, created_at, updated_at) VALUES
('H 1234 AB', 'Avanza', 'Toyota', 2022, 350000, 'Tersedia', NULL, NOW(), NOW()),
('H 5678 CD', 'Xpander', 'Mitsubishi', 2023, 400000, 'Tersedia', NULL, NOW(), NOW()),
('H 9012 EF', 'Brio', 'Honda', 2021, 275000, 'Disewa', NULL, NOW(), NOW()),
('H 3456 GH', 'Innova Reborn', 'Toyota', 2023, 550000, 'Tersedia', NULL, NOW(), NOW()),
('H 7890 IJ', 'Fortuner', 'Toyota', 2022, 750000, 'Disewa', NULL, NOW(), NOW());
