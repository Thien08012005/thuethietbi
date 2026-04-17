<?php
include('../includes/db_connect.php');

// Kiểm tra quyền Admin
$vai_tro = isset($_COOKIE["vai_tro"]) ? $_COOKIE["vai_tro"] : "";
$isAdmin = ($vai_tro == 'Admin');

if (!$isAdmin) {
    include "../includes/admin_header.php";
    echo "<div id='content' class='container mt-5 text-center'>
            <div class='alert alert-danger shadow-sm'>
                <h1 class='display-4'><i class='fa-solid fa-ban'></i></h1>
                <h3>Bạn không có quyền truy cập!</h3>
                <p>Chỉ Admin mới có thể chỉnh sửa thiết bị.</p>
                <a href='manage_thietbi.php' class='btn btn-outline-danger mt-3'>Quay lại</a>
            </div>
          </div>";
    exit();
}

// Lấy ID thiết bị từ URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM thietbi WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if (!$row) {
        die("<div class='container mt-5 text-center'>❌ Không tìm thấy thiết bị này!</div>");
    }
} else {
    header("Location: manage_thietbi.php");
    exit();
}

// Xử lý cập nhật
if (isset($_POST['capnhat'])) {
    $ten = $_POST['ten'];
    $loai_thiet_bi = $_POST['loai_thiet_bi'];
    $mo_ta = $_POST['mo_ta'];
    $gia = $_POST['gia'];
    $so_luong = (int) $_POST['so_luong'];
    $xuat_su = $_POST['xuat_su'];
    $cong_dung = $_POST['cong_dung'];

    // Upload ảnh
    $image_new_name = $row['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $image_name = $_FILES['image']['name'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_extension = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
        $valid_extensions = ['jpg','jpeg','png','webp','gif'];

        if (in_array($image_extension, $valid_extensions)) {
            $image_new_name = uniqid('TB_', true).'.'.$image_extension;
            $image_upload_path = "../assets/image/".$image_new_name;
            move_uploaded_file($image_tmp_name, $image_upload_path);
        }
    }

    $stmt = $conn->prepare("UPDATE thietbi SET ten = ?, loai_thiet_bi = ?, gia = ?, mo_ta = ?, xuat_su = ?, cong_dung = ?, so_luong = ?, image = ? WHERE id = ?");
    $stmt->bind_param("ssisssssi", $ten, $loai_thiet_bi, $gia, $mo_ta, $xuat_su, $cong_dung, $so_luong, $image_new_name, $id);

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: manage_thietbi.php?status=updated");
        exit();
    } else {
        $error = "Lỗi khi cập nhật: " . $conn->error;
    }
}

include "../includes/admin_header.php";
?>

<title>PetHealing - Chỉnh sửa thiết bị</title>
<style>
:root {
    --pet-green: #2EB292;
    --pet-hover: #248f76;
}

#content {
    padding: 30px 40px;
    transition: all 0.3s ease;
}

.card-edit {
    border: none;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    background: #fff;
}

.section-title {
    color: var(--pet-green);
    font-weight: 700;
    position: relative;
    padding-bottom: 12px;
    margin-bottom: 30px;
}

.section-title::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 60px;
    height: 5px;
    background-color: var(--pet-green);
    border-radius: 5px;
}

.form-label {
    font-weight: 600;
    color: #555;
    margin-bottom: 8px;
}

.form-control {
    border-radius: 12px;
    padding: 12px 15px;
    border: 1px solid #e0e0e0;
    transition: 0.3s;
}

.form-control:focus {
    border-color: var(--pet-green);
    box-shadow: 0 0 0 0.25rem rgba(46,178,146,0.1);
}

.btn-update {
    background-color: var(--pet-green);
    color: white;
    border: none;
    border-radius: 12px;
    padding: 12px 30px;
    font-weight: 700;
    transition: 0.3s;
}

.btn-update:hover {
    background-color: var(--pet-hover);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(46,178,146,0.3);
}

.current-img-box {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 15px;
    text-align: center;
    border: 2px dashed #ddd;
}

.current-img-box img {
    border-radius: 10px;
    max-height: 180px;
    object-fit: cover;
}

.back-link {
    color: #888;
    text-decoration: none;
    transition: 0.3s;
    font-weight: 500;
}

.back-link:hover {
    color: var(--pet-green);
}
</style>

<div id="content">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="section-title mb-0">Chỉnh Sửa Thiết Bị</h2>
                    <a href="manage_thietbi.php" class="back-link"><i class="fa-solid fa-arrow-left me-1"></i> Quay lại</a>
                </div>

                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <div class="card card-edit">
                    <div class="card-body p-4 p-md-5">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row g-4">

                                <div class="col-md-6">
                                    <label class="form-label">Tên thiết bị</label>
                                    <input type="text" name="ten" class="form-control" value="<?= htmlspecialchars($row['ten']) ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Loại thiết bị</label>
                                    <input type="text" name="loai_thiet_bi" class="form-control" value="<?= htmlspecialchars($row['loai_thiet_bi']) ?>" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Giá (VND)</label>
                                    <div class="input-group">
                                        <input type="number" name="gia" class="form-control" value="<?= $row['gia'] ?>" required>
                                        <span class="input-group-text">₫</span>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Số lượng</label>
                                    <input type="number" name="so_luong" class="form-control" value="<?= $row['so_luong'] ?>" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Xuất xứ</label>
                                    <input type="text" name="xuat_su" class="form-control" value="<?= htmlspecialchars($row['xuat_su']) ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Mô tả</label>
                                    <textarea name="mo_ta" class="form-control" rows="4" required><?= htmlspecialchars($row['mo_ta']) ?></textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Công dụng</label>
                                    <textarea name="cong_dung" class="form-control" rows="4" required><?= htmlspecialchars($row['cong_dung']) ?></textarea>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label d-block text-center">Hình hiện tại</label>
                                    <div class="current-img-box">
                                        <img src="../assets/image/<?= !empty($row['image']) ? $row['image'] : 'default.jpg' ?>" alt="Thiết bị">
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label">Cập nhật hình mới (bỏ trống nếu không đổi)</label>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                </div>

                                <div class="col-12 text-center mt-4">
                                    <button type="submit" name="capnhat" class="btn btn-update px-5 shadow">
                                        <i class="fa-solid fa-check-double me-2"></i> Lưu thay đổi
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>