<?php
session_start();
include('../includes/db_connect.php');

// 🔐 Kiểm tra quyền nhân viên
if (!isset($_COOKIE['vai_tro']) || $_COOKIE['vai_tro'] != 'NhanVien') {
    header("Location: ../pages/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Thực hiện xóa khách hàng theo ID
    // Lưu ý: Cột vai_tro trong DB của huynh là 'user' hoặc 'KhachHang' tùy huynh đặt
    $sql = "DELETE FROM nguoidung WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Xóa khách hàng thành công!');
                window.location.href = 'manage_khachhang.php';
              </script>";
    } else {
        echo "<script>
                alert('Lỗi không thể xóa khách hàng này (Có thể do khách đang có đơn thuê)!');
                window.location.href = 'manage_khachhang.php';
              </script>";
    }
} else {
    header("Location: manage_khachhang.php");
    exit();
}
?>