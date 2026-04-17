<?php
include('../includes/db_connect.php');

// Kiểm tra quyền Admin
$vai_tro = isset($_COOKIE["vai_tro"]) ? $_COOKIE["vai_tro"] : "";
$isAdmin = ($vai_tro === 'Admin');

if (!$isAdmin) {
    include "../includes/admin_header.php";
    echo "<div class='container mt-5 text-center'>
            <div class='alert alert-danger shadow-sm'>
                <h1 class='display-4'><i class='fa-solid fa-ban'></i></h1>
                <h3>Cấm địa! Chỉ Admin mới được phép.</h3>
                <a href='manage_thietbi.php' class='btn btn-outline-danger mt-3'>Quay lại quản lý</a>
            </div>
          </div>";
    exit();
}

// Lấy ID từ URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Truy vấn tên file ảnh để xóa nếu có
    $stmt = $conn->prepare("SELECT image FROM thietbi WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if ($row) {
        // Xóa file ảnh cũ nếu tồn tại
        if (!empty($row['image']) && file_exists("../assets/image/" . $row['image'])) {
            unlink("../assets/image/" . $row['image']);
        }

        // Xóa thiết bị khỏi DB
        $stmt = $conn->prepare("DELETE FROM thietbi WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $stmt->close();
            header("Location: manage_thietbi.php?status=deleted");
            exit();
        } else {
            die("Lỗi khi xóa thiết bị: " . $conn->error);
        }
    } else {
        die("Thiết bị không tồn tại!");
    }
} else {
    header("Location: manage_thietbi.php");
    exit();
}
?>