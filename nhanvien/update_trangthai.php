<?php
session_start();
include('../includes/db_connect.php');

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$status = isset($_GET['status']) ? intval($_GET['status']) : 0;

if ($order_id > 0) {
    // 1. Lấy dữ liệu đơn thuê trước để kiểm tra tiền
    $res_check = mysqli_query($conn, "SELECT user_id, total FROM lichsuthue WHERE id = $order_id");
    $order_data = mysqli_fetch_assoc($res_check);

    // Kiểm tra nếu duyệt đơn mà tiền bằng 0 thì cảnh báo
    if ($status == 1 && ($order_data['total'] <= 0 || empty($order_data['total']))) {
        echo "<script>alert('Lỗi: Đơn hàng này đang có tổng tiền bằng 0đ. Vui lòng kiểm tra lại đơn thuê trước khi duyệt!'); window.location.href='manage_donthue.php';</script>";
        exit();
    }

    // 2. Cập nhật trạng thái đơn thuê
    $sql_update = "UPDATE lichsuthue SET status = $status WHERE id = $order_id";
    
    if (mysqli_query($conn, $sql_update)) {
        // 3. Nếu Duyệt (1), tạo hợp đồng
        if ($status == 1) {
            $id_khach = $order_data['user_id'];
            $tong_tien = $order_data['total'];
            $ma_hd = "HD-" . $order_id . "-" . substr(time(), -5);

            // Chèn vào bảng hopdong theo đúng cấu trúc hình image_463c18.png
            $sql_hd = "INSERT INTO hopdong (ma_hop_dong, ngay_tao, tong_tien, id_khach_hang, trang_thai) 
                       VALUES ('$ma_hd', NOW(), '$tong_tien', '$id_khach', 'DangThue')";
            mysqli_query($conn, $sql_hd);
        }
        echo "<script>alert('Cập nhật thành công!'); window.location.href='manage_donthue.php';</script>";
    }
}
?>