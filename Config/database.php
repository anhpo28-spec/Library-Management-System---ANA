
CREATE DATABASE IF NOT EXISTS library_db CHARACTER SET utf8mb4;
USE library_db;
 
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    username VARCHAR(50) NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL DEFAULT 'member'
);
 
-- Tạo tài khoản staff:
-- 1. Đăng ký trên web bằng email staff@ana.vn
-- 2. Sau đó chạy 2 dòng dưới (bỏ dấu -- ở đầu)
-- UPDATE users SET role = 'staff', username = 'staff'
-- WHERE email = 'staff@ana.vn';
 