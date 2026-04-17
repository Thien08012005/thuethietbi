<?php
session_start();
include("../includes/db_connect.php");

$error_message = "";
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $name = trim($_POST["name"]);
    $password = $_POST["password"];
    $role = "KhachHang"; // 1. SỬA: "user" -> "KhachHang" để đồng bộ với Database

    // 🔐 Hash mật khẩu
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Kiểm tra email tồn tại
    $check_query = "SELECT id FROM nguoidung WHERE email = ?";
    $check_stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($check_stmt, "s", $email);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);

    if (mysqli_num_rows($check_result) > 0) {
        $error_message = "Email này đã được sử dụng!";
    } else {
        // 2. SỬA: "mat_khau" -> "matkhau" (Xóa dấu gạch dưới để hết lỗi Fatal Error)
        $insert_query = "INSERT INTO nguoidung (email, so_dien_thoai, matkhau, ho_ten, vai_tro) VALUES (?, ?, ?, ?, ?)";
        $insert_stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($insert_stmt, "sssss", $email, $phone, $hashed_password, $name, $role);

        if (mysqli_stmt_execute($insert_stmt)) {
            $success_message = "Đăng ký thành công! Đang chuyển hướng...";
            header("refresh:2;url=login.php");
        } else {
            $error_message = "Có lỗi xảy ra, vui lòng thử lại.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản - Thuê Thiết Bị</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .register-container { max-width: 500px; margin: 50px auto; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .btn-register { background-color: #2EB292; border: none; padding: 12px; border-radius: 10px; color: white; font-weight: bold; }
        .btn-register:hover { background-color: #248f76; color: white; }
        .info-box { font-size: 0.85rem; background: #fff3cd; border-radius: 10px; padding: 15px; margin-top: 20px; border: 1px solid #ffeeba; }
    </style>
</head>
<body>

<div class="container register-container">
    <div class="card p-4">
        <div class="text-center mb-4">
            <h3 class="fw-bold" style="color: #2EB292;">ĐĂNG KÝ</h3>
            <p class="text-muted">Tạo tài khoản mới để thuê thiết bị</p>
        </div>

        <?php if($error_message): ?>
            <div class="alert alert-danger py-2" style="font-size: 14px;"><?= $error_message ?></div>
        <?php endif; ?>
        
        <?php if($success_message): ?>
            <div class="alert alert-success py-2" style="font-size: 14px;"><?= $success_message ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div class="mb-3">
                <label class="form-label">Họ và tên</label>
                <input type="text" name="name" class="form-control" placeholder="Nguyễn Văn A" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="phone" class="form-control" placeholder="0901234567" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email (Tài khoản)</label>
                <input type="email" name="email" class="form-control" placeholder="example@gmail.com" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Mật khẩu</label>
                <input type="password" name="password" class="form-control" placeholder="Tối thiểu 6 ký tự" required>
            </div>
            
            <button type="submit" class="btn btn-register w-100">ĐĂNG KÝ NGAY</button>
        </form>

        <div class="info-box">
            <p class="fw-bold mb-1"><i class="fa-solid fa-lightbulb me-2"></i>Gợi ý đặt tài khoản:</p>
            <ul class="mb-0">
                <li>Khách: <code>khachhang@gmail.com</code> / <code>123</code></li>
                <li>N.Viên: <code>nhanvien@gmail.com</code> / <code>123</code></li>
            </ul>
        </div>

        <div class="text-center mt-3">
            <span class="small text-muted">Đã có tài khoản?</span> 
            <a href="login.php" class="text-decoration-none small fw-bold" style="color: #2EB292;">Đăng nhập</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>