-- database.sql
-- Script untuk membuat database dan tabel GGPAY

CREATE DATABASE IF NOT EXISTS ggpay_db;
USE ggpay_db;

-- Tabel untuk menyimpan data admin
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);

-- Insert default admin user
-- Username: ggpay0109
-- Password: jakartapusat213
INSERT INTO admin_users (username, password, email) VALUES
('ggpay0109', '$2y$10$YourHashedPasswordHere', 'admin@ggpay.com')
ON DUPLICATE KEY UPDATE username=username;

-- NOTE: Untuk membuat password hash yang benar, jalankan PHP berikut:
-- echo password_hash('jakartapusat213', PASSWORD_BCRYPT);
-- Atau gunakan script PHP terpisah untuk generate hash

-- Tabel untuk menyimpan transaksi
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_id VARCHAR(50) UNIQUE NOT NULL,
    game_name VARCHAR(100) NOT NULL,
    item_name VARCHAR(200) NOT NULL,
    user_id VARCHAR(100),
    zone_id VARCHAR(100),
    whatsapp VARCHAR(20) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    payment_number VARCHAR(100) NOT NULL,
    price VARCHAR(50) NOT NULL,
    status ENUM('pending', 'success', 'failed') DEFAULT 'pending',
    proof_image TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel untuk log aktivitas admin
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_username VARCHAR(50),
    action VARCHAR(100),
    description TEXT,
    ip_address VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Index untuk performa
CREATE INDEX idx_transaction_id ON transactions(transaction_id);
CREATE INDEX idx_status ON transactions(status);
CREATE INDEX idx_created_at ON transactions(created_at);

-- PENTING: Setelah import database ini, jalankan script berikut untuk membuat password admin:
-- File: create_admin.php

-- <?php
-- require_once 'config.php';
-- 
-- $username = 'ggpay0109';
-- $password = 'jakartapusat213';
-- $email = 'admin@ggpay.com';
-- 
-- $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
-- 
-- try {
--     $conn = getDBConnection();
--     $sql = "INSERT INTO admin_users (username, password, email) 
--             VALUES (:username, :password, :email)
--             ON DUPLICATE KEY UPDATE password = :password";
--     
--     $stmt = $conn->prepare($sql);
--     $stmt->execute([
--         ':username' => $username,
--         ':password' => $hashedPassword,
--         ':email' => $email
--     ]);
--     
--     echo "Admin user created successfully!\n";
--     echo "Username: $username\n";
--     echo "Password: $password\n";
-- } catch(PDOException $e) {
--     echo "Error: " . $e->getMessage();
-- }
-- ?>
