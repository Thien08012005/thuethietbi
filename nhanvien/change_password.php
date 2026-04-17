<?php
include('../includes/db_connect.php');

// Kiểm tra quyền nhân viên
$user_id = isset($_COOKIE['user_id']) ? intval($_COOKIE['user_id']) : 0;
$vai_tro = isset($_COOKIE['vai_tro']) ? $_COOKIE['vai_tro'] : '';

if ($vai_tro !== 'NhanVien') {
    include "../includes/nv_header.php";
    echo "<div id='content' class='container mt-5 text-center'>
            <div class='alert alert-danger rounded-4 shadow-sm'>
                <h3>Bạn không có quyền truy cập!</h3>
                <a href='index.php' class='btn btn-outline-danger mt-3'>Quay lại</a>
            </div>
          </div>";
    exit();
}

$msg = "";
$status = "";

// Xử lý đổi mật khẩu
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    // Lấy mật khẩu hiện tại
    $sql = "SELECT mat_khau FROM nguoidung WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        if ($old_pass !== $user['mat_khau']) {
            $msg = "Mật khẩu cũ không đúng!";
            $status = "danger";
        } elseif ($new_pass !== $confirm_pass) {
            $msg = "Mật khẩu mới không khớp!";
            $status = "danger";
        } else {
            $update = "UPDATE nguoidung SET mat_khau=? WHERE id=?";
            $stmt = mysqli_prepare($conn, $update);
            mysqli_stmt_bind_param($stmt, 'si', $new_pass, $user_id);

            if (mysqli_stmt_execute($stmt)) {
                $msg = "Đổi mật khẩu thành công!";
                $status = "success";
            } else {
                $msg = "Lỗi khi cập nhật!";
                $status = "danger";
            }
        }
    }
}

include "../includes/nv_header.php";
?>

<title>Đổi mật khẩu - Nhân viên</title>

<style>
:root {
    --main: #2EB292;
    --hover: #248f76;
    --bg: #f4f7f6;
}

body { background: var(--bg); font-family: 'Segoe UI'; }

#content { padding: 40px; }

.card-box {
    max-width: 500px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.title {
    text-align: center;
    color: var(--main);
    font-weight: bold;
    margin-bottom: 25px;
}

.form-control {
    border-radius: 10px;
    padding: 10px;
}

.btn-save {
    background: var(--main);
    color: white;
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 10px;
    font-weight: bold;
}
.btn-save:hover {
    background: var(--hover);
}
</style>

<div id="content">
    <div class="card-box">
        <h3 class="title">Đổi mật khẩu</h3>

        <?php if ($msg): ?>
            <div class="alert alert-<?= $status ?>"><?= $msg ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Mật khẩu cũ</label>
                <input type="password" name="old_password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Mật khẩu mới</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>

            <div class="mb-4">
                <label>Xác nhận mật khẩu</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>

            <button class="btn btn-save">Cập nhật</button>
        </form>
    </div>
</div>