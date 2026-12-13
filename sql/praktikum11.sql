CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;

-- Tabel dari Praktikum 10 (jika belum ada)
CREATE TABLE IF NOT EXISTS artikel (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  isi TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL
);

-- Praktikum 11: tambah kolom autentikasi (tabel masih kosong)
ALTER TABLE users
  ADD COLUMN password_hash VARCHAR(255) NOT NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user',
  ADD UNIQUE KEY uq_users_email (email);
