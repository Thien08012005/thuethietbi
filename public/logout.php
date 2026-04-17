<?php
// Bật bộ đệm để tránh lỗi "headers already sent"
ob_start();
session_start();

// 1. Xóa toàn bộ biến Session
$_SESSION = array();

// 2. Hủy Session hoàn toàn
session_unset();
session_destroy();

// 3. Xóa Cookie Session nếu có
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// 4. Chống trình duyệt lưu cache trang cũ
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// 5. Điều hướng về trang login (logout.php ở /public/ nên chỉ cần Location: login.php)
header("Location: login.php");
exit();
?>