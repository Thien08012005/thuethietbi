<?php
// 1. Phải bật hiển thị lỗi để biết tại sao không đăng nhập được
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// 2. Kiểm tra file kết nối - Huynh chú ý đường dẫn này
if (!file_exists("../includes/db_connect.php")) {
    die("Lỗi: Không tìm thấy file ../includes/db_connect.php. Huynh hãy kiểm tra lại thư mục!");
}
include("../includes/db_connect.php");

$error_message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Kiểm tra xem biến kết nối $conn có tồn tại không
    if (!$conn) {
        die("Lỗi kết nối Database: " . mysqli_connect_error());
    }

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (!empty($email) && !empty($password)) {
        // Tìm user theo email
        $query = "SELECT * FROM nguoidung WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if ($user = mysqli_fetch_assoc($result)) {
                $pass_db = isset($user['matkhau']) ? $user['matkhau'] : (isset($user['mat_kh_au']) ? $user['mat_khau'] : '');

                // Kiểm tra mật khẩu (Ưu tiên kiểm tra văn bản thuần '123' trước)
                if ($password === $pass_db || md5($password) === $pass_db || password_verify($password, $pass_db)) {
                    
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['ho_ten'];
                    $_SESSION['vai_tro'] = strtolower(trim($user['vai_tro'])); 

                    setcookie("user_name", $user['ho_ten'], time() + 3600 * 24, "/");
                    setcookie("vai_tro", $_SESSION['vai_tro'], time() + 3600 * 24, "/");

                    $vt = $_SESSION['vai_tro'];
                    
                    // Chuyển hướng bằng JS để tránh lỗi "Headers already sent"
                    if ($vt == 'admin') {
                        echo "<script>alert('Đăng nhập Admin thành công!'); window.location.href='../admin/index.php';</script>";
                    } elseif ($vt == 'nhanvien' || $vt == 'employee') {
                        echo "<script>alert('Đăng nhập Nhân viên thành công!'); window.location.href='../nhanvien/index.php';</script>";
                    } else {
                        echo "<script>alert('Đăng nhập thành công!'); window.location.href='index.php';</script>";
                    }
                    exit();
                } else {
                    $error_message = "Mật khẩu không đúng! (Mật khẩu trong DB là: " . $pass_db . ")";
                }
            } else {
                $error_message = "Email này không tồn tại trong hệ thống!";
            }
        } else {
            die("Lỗi câu lệnh SQL: " . mysqli_error($conn));
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Thuê Thiết Bị</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; height: 100vh; display: flex; align-items: center; }
        .login-card { max-width: 450px; margin: auto; border: none; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); background: #fff; padding: 30px; }
        .btn-primary { background-color: #2EB292; border: none; padding: 12px; border-radius: 10px; font-weight: bold; }
        .btn-primary:hover { background-color: #248f76; }
        .info-box { font-size: 0.8rem; background: #f8f9fa; border-radius: 10px; padding: 15px; margin-top: 20px; border: 1px solid #eee; }
        code { color: #d63384; font-weight: bold; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h3 class="fw-bold" style="color: #2EB292;"><i class="fa-solid fa-circle-user"></i> ĐĂNG NHẬP</h3>
    </div>

    <?php if($error_message): ?>
        <div class="alert alert-danger p-2 small text-center"><?= $error_message ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label fw-bold">Email</label>
            <input type="email" name="email" class="form-control" placeholder="nhapemail@gmail.com" required>
        </div>
        <div class="mb-4">
            <label class="form-label fw-bold">Mật khẩu</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        
        <button type="submit" class="btn btn-primary w-100 mb-3">ĐĂNG NHẬP</button>

        <div class="text-center">
            <span class="text-muted small">Bạn chưa có tài khoản?</span> 
            <a href="register.php" class="text-decoration-none small fw-bold" style="color: #2EB292;">Đăng ký tại đây</a>
        </div>
    </form>

    <div class="info-box">
        <p class="fw-bold mb-2 text-secondary"><i class="fa-solid fa-circle-info me-1"></i> Tài khoản mẫu:</p>
        <div class="row g-2">
            <div class="col-6">Admin: <code>admin@gmail.com</code></div>
            <div class="col-6">Pass: <code>123</code></div>
            <hr class="my-1 opacity-25">
            <div class="col-6">Khách: <code>khach@gmail.com</code></div>
            <div class="col-6">Pass: <code>123</code></div>
            <hr class="my-1 opacity-25">
            <div class="col-6">N.Viên: <code>lan@gmail.com</code></div>
            <div class="col-6">Pass: <code>123</code></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>