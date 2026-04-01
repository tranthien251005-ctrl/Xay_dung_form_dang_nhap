<?php
// Cấu hình database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'form_dang_nhap');

// Tạo kết nối
function getConnection()
{
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        // Kiểm tra kết nối
        if ($conn->connect_error) {
            throw new Exception("Kết nối thất bại: " . $conn->connect_error);
        }

        // Thiết lập charset
        $conn->set_charset("utf8mb4");

        return $conn;
    } catch (Exception $e) {
        die("Lỗi kết nối database: " . $e->getMessage());
    }
}

// Khởi tạo session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
