<?php
include('../includes/db_connect.php');

session_start();
$user_id = isset($_COOKIE['user_id']) ? $_COOKIE['user_id'] : null;

if (!$user_id || !isset($_POST['maThietBi'], $_POST['tenThietBi'], $_POST['action'])) {
    header("Location: cart_thue.php");
    exit;
}

$maThietBi = $_POST['maThietBi'];
$tenThietBi = $_POST['tenThietBi'];
$action = $_POST['action'];

// Lấy số lượng hiện tại
$sql = "SELECT soLuong FROM gio_thue WHERE maNguoiDung = ? AND maThietBi = ? AND tenThietBi = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'iis', $user_id, $maThietBi, $tenThietBi);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    $current = (int) $row['soLuong'];

    if ($action == 'increase') {
        $new_qty = $current + 1;

        $update = "UPDATE gio_thue 
                   SET soLuong = ? 
                   WHERE maNguoiDung = ? AND maThietBi = ? AND tenThietBi = ?";
        $stmt = mysqli_prepare($conn, $update);
        mysqli_stmt_bind_param($stmt, 'iiis', $new_qty, $user_id, $maThietBi, $tenThietBi);
        mysqli_stmt_execute($stmt);

    } elseif ($action == 'decrease') {
        if ($current > 1) {
            $new_qty = $current - 1;

            $update = "UPDATE gio_thue 
                       SET soLuong = ? 
                       WHERE maNguoiDung = ? AND maThietBi = ? AND tenThietBi = ?";
            $stmt = mysqli_prepare($conn, $update);
            mysqli_stmt_bind_param($stmt, 'iiis', $new_qty, $user_id, $maThietBi, $tenThietBi);
            mysqli_stmt_execute($stmt);

        } else {
            $delete = "DELETE FROM gio_thue 
                       WHERE maNguoiDung = ? AND maThietBi = ? AND tenThietBi = ?";
            $stmt = mysqli_prepare($conn, $delete);
            mysqli_stmt_bind_param($stmt, 'iis', $user_id, $maThietBi, $tenThietBi);
            mysqli_stmt_execute($stmt);
        }

    } elseif ($action == 'delete') {
        $delete = "DELETE FROM gio_thue 
                   WHERE maNguoiDung = ? AND maThietBi = ? AND tenThietBi = ?";
        $stmt = mysqli_prepare($conn, $delete);
        mysqli_stmt_bind_param($stmt, 'iis', $user_id, $maThietBi, $tenThietBi);
        mysqli_stmt_execute($stmt);
    }
}

header("Location: ../public/cart_thue.php");
exit;
?>