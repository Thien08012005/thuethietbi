<?php
include('../includes/db_connect.php');
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Bảo mật
$role = strtolower(trim($_SESSION['vai_tro'] ?? $_COOKIE['vai_tro'] ?? ""));
if ($role !== 'admin') { header("Location: ../public/login.php"); exit(); }

if (isset($_POST['them'])) {
    $ho_ten = mysqli_real_escape_string($conn, $_POST['ho_ten']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $mat_khau = password_hash($_POST['matkhau'], PASSWORD_DEFAULT);
    $vai_tro_new = $_POST['vai_tro'];

    $stmt = $conn->prepare("INSERT INTO nguoidung (ho_ten, email, mat_khau, vai_tro) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $ho_ten, $email, $mat_khau, $vai_tro_new);
    
    if ($stmt->execute()) {
        $stmt->close();
        header("Location: manage_user.php?status=success");
        exit();
    } else { $error = "Lỗi rứa huynh: " . $conn->error; }
}

include "../includes/admin_header.php";
?>

<div class="row justify-content-center mt-4">
    <div class="col-lg-7 col-xl-5">
        <div class="card card-custom p-4 p-md-5 bg-white">
            <div class="mb-4 text-center">
                <h3 class="fw-bold text-dark">Thêm Người Dùng</h3>
                <p class="text-muted small">Tạo tài khoản mới cho nhân viên hoặc khách hàng</p>
            </div>
            
            <?php if(isset($error)) echo "<div class='alert alert-danger py-2 small'>$error</div>"; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary small">HỌ VÀ TÊN</label>
                    <input type="text" name="ho_ten" class="form-control border-0 bg-light py-2" placeholder="VD: Nguyễn Văn A" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary small">EMAIL</label>
                    <input type="email" name="email" class="form-control border-0 bg-light py-2" placeholder="admin@gmail.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary small">MẬT KHẨU</label>
                    <input type="password" name="matkhau" class="form-control border-0 bg-light py-2" placeholder="••••••••" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary small">PHÂN QUYỀN</label>
                    <select name="vai_tro" class="form-select border-0 bg-light py-2">
                        <option value="User">Người dùng (User)</option>
                        <option value="Nhanvien">Nhân viên</option>
                        <option value="Admin">Quản trị viên (Admin)</option>
                    </select>
                </div>
                <button type="submit" name="them" class="btn btn-primary w-100 fw-bold py-3 shadow-sm rounded-3">XÁC NHẬN THÊM</button>
                <div class="text-center mt-3">
                    <a href="manage_user.php" class="text-decoration-none text-muted small">Quay lại danh sách</a>
                </div>
            </form>
        </div>
    </div>
</div>

</div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>