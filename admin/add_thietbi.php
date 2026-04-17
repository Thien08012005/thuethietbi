<?php
ob_start();
session_start();
include('../includes/db_connect.php');

// --- SỬA LỖI PHÂN QUYỀN ---
// Ưu tiên kiểm tra Session trước, nếu không có mới dùng Cookie
$vai_tro = $_SESSION['vai_tro'] ?? $_COOKIE['vai_tro'] ?? "";

// Chuyển sang kiểm tra không phân biệt hoa thường để tránh lỗi gõ 'admin' vs 'Admin'
if (strcasecmp($vai_tro, 'Admin') !== 0) {
    include "../includes/admin_header.php";
    echo "<div class='container mt-5 text-center'>
            <div class='alert alert-danger shadow-sm'>
                <h1 class='display-4'><i class='fa-solid fa-ban'></i></h1>
                <h3>Chỉ Admin mới được phép vào đây!</h3>
                <p>Quyền hiện tại của bạn là: <b>$vai_tro</b></p>
                <a href='manage_thietbi.php' class='btn btn-outline-danger mt-3'>Quay lại quản lý</a>
            </div>
          </div>";
    exit();
}

// Xử lý form
if (isset($_POST['them'])) {
    // Sửa lại tên biến cho khớp với bảng thietbi của huynh
    $ten_thietbi = $_POST['ten'];
    $loai = $_POST['danh_muc']; // Danh mục tương ứng với cột 'loai'
    $gia_thue = $_POST['gia'];
    $tinh_trang = 'Co san'; // Mặc định thêm mới là có sẵn

    // Xử lý upload ảnh (nếu database của huynh có cột image)
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $valid_ext = ['jpg','jpeg','png','gif','webp'];
        if (in_array($ext, $valid_ext)) {
            $image_name = uniqid('TB_', true) . '.' . $ext;
            if(!is_dir("../assets/image/")) mkdir("../assets/image/", 0777, true);
            move_uploaded_file($_FILES['image']['tmp_name'], "../assets/image/".$image_name);
        }
    }

    // --- SỬA CÂU LỆNH SQL CHO KHỚP BẢNG THIETBI ---
    // Bảng của huynh có cột: ten_thietbi, loai, gia_thue, tinh_trang
    $stmt = $conn->prepare("INSERT INTO thietbi (ten_thietbi, loai, gia_thue, tinh_trang) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $ten_thietbi, $loai, $gia_thue, $tinh_trang);

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: manage_thietbi.php?status=added");
        exit();
    } else {
        $error = "Lỗi khi thêm thiết bị: " . $conn->error;
    }
}

include "../includes/admin_header.php";
?>
<title>Thêm Thiết Bị</title>

<div class="container mt-5">
    <div class="card card-custom p-4 shadow-sm">
        <h2 class="mb-4 fw-bold text-success"><i class="fas fa-plus-circle me-2"></i>Thêm Thiết Bị Mới</h2>

        <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Tên thiết bị</label>
                    <input type="text" name="ten" class="form-control" placeholder="Ví dụ: Máy khoan Bosch" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Danh mục (Loại)</label>
                    <select name="danh_muc" class="form-select" required>
                        <option value="Công cụ">Công cụ</option>
                        <option value="Máy xây dựng">Máy xây dựng</option>
                        <option value="Điện máy">Điện máy</option>
                    </select>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Mô tả chi tiết</label>
                <textarea name="mo_ta" class="form-control" rows="3"></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Giá thuê (VND/Ngày)</label>
                    <input type="number" name="gia" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Hình ảnh thiết bị</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" name="them" class="btn btn-success px-5 rounded-pill">
                    <i class="fas fa-save me-2"></i>Lưu Thiết Bị
                </button>
                <a href="manage_thietbi.php" class="btn btn-light px-4 rounded-pill border">Hủy bỏ</a>
            </div>
        </form>
    </div>
</div>
<?php ob_end_flush(); ?>