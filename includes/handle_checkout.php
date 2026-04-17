<?php
session_start();
include('../includes/db_connect.php');

$user_id = isset($_COOKIE['user_id']) ? $_COOKIE['user_id'] : null;

if (!$user_id) {
    header("Location: login.php");
    exit;
}

// Lấy thông tin từ form
$ten = $_POST['ten'] ?? '';
$email = $_POST['email'] ?? '';
$dien_thoai = $_POST['dien_thoai'] ?? '';
$dia_chi = $_POST['dia_chi'] ?? '';
$phuong_thuc = $_POST['phuong_thuc'] ?? 'Tien mat';

// Kiểm tra dữ liệu
if (empty($ten) || empty($dien_thoai) || empty($dia_chi)) {
    echo "Vui lòng nhập đầy đủ thông tin!";
    exit;
}

// Lấy giỏ thuê
$sql = "SELECT * FROM gio_thue WHERE maNguoiDung = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    echo "Giỏ thuê trống!";
    exit;
}

$tongTien = 0;
$items = [];

while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
    $tongTien += $row['soLuong'] * 1; // ⚠️ nếu có giá thì sửa lại
}

// 1. Tạo đơn thuê
$sql = "INSERT INTO DonThue (maNguoiDung, ngayThue, tongTien, trangThai)
        VALUES (?, NOW(), ?, 'Dang xu ly')";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "id", $user_id, $tongTien);
mysqli_stmt_execute($stmt);

$maDon = mysqli_insert_id($conn);

// 2. Thêm chi tiết đơn thuê
foreach ($items as $item) {
    $maThietBi = $item['maThietBi'];
    $soLuong = $item['soLuong'];
    $donGia = 0; // ⚠️ nếu có giá thì lấy từ bảng ThietBi

    $sql = "INSERT INTO ChiTietDonThue (maDon, maThietBi, soLuong, donGia)
            VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iiid", $maDon, $maThietBi, $soLuong, $donGia);
    mysqli_stmt_execute($stmt);
}

// 3. Thanh toán
$sql = "INSERT INTO ThanhToan (maDon, soTien, phuongThuc, trangThai)
        VALUES (?, ?, ?, 'Chua thanh toan')";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ids", $maDon, $tongTien, $phuong_thuc);
mysqli_stmt_execute($stmt);

// 4. Xóa giỏ thuê
$sql = "DELETE FROM gio_thue WHERE maNguoiDung = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

// 5. Chuyển trang
header("Location: success.php");
exit;
?>