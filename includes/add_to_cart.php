<?php
session_start();
include('../includes/db_connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    // Lấy user
    $id_nguoi_thue = isset($_COOKIE["user_id"]) ? $_COOKIE["user_id"] : "";

    // Dữ liệu thuê
    $id_thiet_bi = intval($data['id_thiet_bi']);
    $so_luong = intval($data['so_luong']);
    $ten_thiet_bi = (string)$data["ten_thiet_bi"];
    $ngay_thue = $data["ngay_thue"];
    $ngay_tra = $data["ngay_tra"];

    if ($id_nguoi_thue && $id_thiet_bi && $so_luong > 0 && $ten_thiet_bi && $ngay_thue && $ngay_tra) {

        $query = "INSERT INTO gio_thue (id_nguoi_thue, id_thiet_bi, so_luong, ten_thiet_bi, ngay_thue, ngay_tra) 
                  VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "iiisss", 
            $id_nguoi_thue, 
            $id_thiet_bi, 
            $so_luong, 
            $ten_thiet_bi, 
            $ngay_thue, 
            $ngay_tra
        );

        mysqli_stmt_execute($stmt);

        echo "Đã thêm vào giỏ thuê";
    } else {
        http_response_code(400);
        echo "Thiếu dữ liệu hoặc chưa đăng nhập";
    }

} else {
    http_response_code(405);
    echo "Phương thức không được hỗ trợ";
}
?>