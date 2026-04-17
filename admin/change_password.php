<?php
include('../includes/db_connect.php');

// Kiểm tra quyền Admin
$user_id = isset($_COOKIE['user_id']) ? intval($_COOKIE['user_id']) : 0;
$vai_tro = isset($_COOKIE['vai_tro']) ? $_COOKIE['vai_tro'] : '';
$isAdmin = ($vai_tro === 'Admin');

if (!$isAdmin) {
    include "../includes/admin_header.php";
    echo "<div id='content' class='container mt-5 text-center'>
            <div class='alert alert-danger shadow-sm border-0 rounded-4'>
                <h1 class='display-4'><i class='fa-solid fa-user-lock'></i></h1>
                <h3>Thông báo: Bạn không có quyền truy cập mật đạo này!</h3>
                <p>Chỉ Admin mới được tạo đơn thuê.</p>
                <a href='index.php' class='btn btn-outline-danger mt-3 rounded-pill'>Quay lại Dashboard</a>
            </div>
          </div>";
    exit();
}

$msg = "";
$status = "";

// Xử lý tạo đơn thuê
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $device_id = intval($_POST['device_id']);
    $khach_id = intval($_POST['khach_id']);
    $ngay_thue = $_POST['ngay_thue'];
    $so_ngay = intval($_POST['so_ngay']);

    // Kiểm tra thiết bị còn khả dụng
    $sql_check = "SELECT * FROM thietbi WHERE id = $device_id AND trang_thai='available'";
    $res_check = $conn->query($sql_check);

    if ($res_check && $res_check->num_rows === 1) {
        $sql_insert = "INSERT INTO donhang (user_id, device_id, ngay_thue, so_ngay, trang_thai)
                       VALUES ($khach_id, $device_id, '$ngay_thue', $so_ngay, 'Chưa thanh toán')";
        if ($conn->query($sql_insert)) {
            $msg = "Đơn thuê đã được tạo thành công!";
            $status = "success";
        } else {
            $msg = "Có lỗi khi tạo đơn thuê. Thử lại sau!";
            $status = "danger";
        }
    } else {
        $msg = "Thiết bị hiện không khả dụng.";
        $status = "danger";
    }
}

include "../includes/admin_header.php";
?>

<title>PetHealing - Tạo đơn thuê (Admin)</title>

<style>
:root { --pet-green: #2EB292; --pet-hover: #248f76; --bg-light: #f4f7f6; }
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: var(--bg-light); }
#content { padding: 30px 40px; transition: all 0.3s ease; }
.section-title { color: var(--pet-green); font-weight: 700; position: relative; margin-bottom: 30px; }
.section-title::after { content: ''; position: absolute; left: 0; bottom: 0; width: 50px; height: 4px; background-color: var(--pet-green); border-radius: 2px; }
.card-order { max-width: 650px; margin: 0 auto; border-radius: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.08); background: white; }
.form-label { font-weight: 600; color: #444; margin-bottom: 8px; }
.form-control { border-radius: 12px; padding: 12px 15px; border: 1px solid #e0e0e0; }
.form-control:focus { border-color: var(--pet-green); box-shadow: 0 0 0 0.25rem rgba(46,178,146,0.1); }
.btn-order { background-color: var(--pet-green); color: white; border: none; border-radius: 12px; padding: 12px 30px; font-weight: 700; width: 100%; transition: 0.3s; }
.btn-order:hover { background-color: var(--pet-hover); transform: translateY(-2px); box-shadow: 0 5px 15px rgba(46,178,146,0.3); }
</style>

<div id="content">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title d-inline-block">Tạo đơn thuê cho khách</h2>
            <p class="text-secondary small mt-2">Admin có thể tạo đơn thuê hộ khách hàng.</p>
        </div>

        <div class="card card-order">
            <div class="card-body p-4 p-md-5">
                <?php if ($msg !== ""): ?>
                    <div class="alert alert-<?= $status ?> alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4">
                        <?= $msg ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label">Chọn khách hàng</label>
                        <select name="khach_id" class="form-control" required>
                            <option value="">-- Chọn khách hàng --</option>
                            <?php
                            $khach_list = $conn->query("SELECT id, ho_ten FROM nguoidung WHERE vai_tro='Khach'");
                            while($k = $khach_list->fetch_assoc()) {
                                echo "<option value='{$k['id']}'>{$k['ho_ten']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Chọn thiết bị</label>
                        <select name="device_id" class="form-control" required>
                            <option value="">-- Chọn thiết bị --</option>
                            <?php
                            $devices = $conn->query("SELECT id, ten_thietbi, gia FROM thietbi WHERE trang_thai='available'");
                            while($d = $devices->fetch_assoc()) {
                                echo "<option value='{$d['id']}'>{$d['ten_thietbi']} - Giá: {$d['gia']} VND/ngày</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Ngày thuê</label>
                        <input type="date" name="ngay_thue" class="form-control" required>
                    </div>

                    <div class="mb-5">
                        <label class="form-label">Số ngày thuê</label>
                        <input type="number" name="so_ngay" class="form-control" min="1" value="1" required>
                    </div>

                    <button type="submit" class="btn btn-order shadow-sm">
                        <i class="fa-solid fa-cart-plus me-2"></i> Tạo đơn thuê
                    </button>
                </form>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="donhang.php" class="text-decoration-none text-muted small">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay về danh sách đơn thuê
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>