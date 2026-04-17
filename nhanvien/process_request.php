<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('../includes/db_connect.php');

if (isset($_POST['submit_request'])) {
    $id = $_POST['id_thietbi'];

    // 1. Kiểm tra lại số lượng thực tế trong database
    $check = mysqli_query($conn, "SELECT so_luong FROM thietbi WHERE id = '$id'");
    $data = mysqli_fetch_assoc($check);

    if ($data['so_luong'] > 0) {
        // 2. Thực hiện trừ kho 1 đơn vị
        $update = mysqli_query($conn, "UPDATE thietbi SET so_luong = so_luong - 1 WHERE id = '$id'");
        
        if ($update) {
            echo "<script>
                alert('Yêu cầu sử dụng thiết bị thành công! Số lượng kho đã được cập nhật.');
                window.location.href = 'thietbi.php';
            </script>";
        } else {
            echo "Lỗi hệ thống: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Xin lỗi, thiết bị này vừa hết hàng!'); window.location.href = 'thietbi.php';</script>";
    }
} else {
    header("Location: thietbi.php");
}
?>