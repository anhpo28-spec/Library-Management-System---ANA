<?php
// Kết nối database (tài khoản mặc định của XAMPP)
$conn = mysqli_connect('localhost', 'root', '', 'library_management_system');

if (!$conn) {
    die('Lỗi kết nối: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');
