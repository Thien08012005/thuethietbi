<?php
// Kết nối cơ sở dữ liệu hệ thống CHO THUÊ THIẾT BỊ

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "thue_thietbi";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra lỗi kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Thiết lập charset để không lỗi tiếng Việt
$conn->set_charset("utf8mb4");
?>