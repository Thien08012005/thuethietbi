<?php
ob_start();
session_start();
include "../includes/db_connect.php";
include "../includes/admin_header.php";

/**
 * 🔐 BẢO MẬT: KIỂM TRA QUYỀN ADMIN
 */
$session_role = $_SESSION['vai_tro'] ?? $_COOKIE['vai_tro'] ?? "";
$vai_tro_chuan = strtolower(trim($session_role));

if ($vai_tro_chuan !== 'admin') {
    header("Location: ../public/login.php?error=access_denied");
    exit();
}

// 1. Xử lý xóa người dùng
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    // Kiểm tra xem người dùng có đơn hàng không trước khi xóa
    $check = $conn->query("SELECT id FROM donthue WHERE maNguoiDung = $id");
    if ($check->num_rows > 0) {
        $error = "Không thể xóa người này vì họ đang có đơn thuê!";
    } else {
        $conn->query("DELETE FROM nguoidung WHERE id = $id");
        header("Location: manage_user.php?msg=deleted");
        exit();
    }
}

// 2. Xử lý tìm kiếm
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where_sql = "";
if (!empty($search)) {
    $where_sql = " WHERE ho_ten LIKE '%$search%' OR email LIKE '%$search%' ";
}

$sql = "SELECT * FROM nguoidung $where_sql ORDER BY id DESC";
$result = $conn->query($sql);
?>

<style>
    /* Nâng cấp giao diện hiện đại */
    .user-card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); background: white; overflow: hidden; }
    .avatar-circle {
        width: 45px; height: 45px; background: #f0f2f5;
        border-radius: 12px; display: flex; align-items: center;
        justify-content: center; font-weight: 800; color: #3c50e0;
        border: 1px solid #e2e8f0;
    }
    .role-badge { padding: 6px 14px; border-radius: 10px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
    .role-admin { background: #e0e7ff; color: #4338ca; }
    .role-user { background: #f1f5f9; color: #475569; }
    .role-nhanvien { background: #fef3c7; color: #92400e; }
    
    .search-box { position: relative; width: 100%; }
    .search-box input {
        padding-left: 45px; border-radius: 12px; border: 1px solid #e2e8f0;
        height: 48px; transition: all 0.3s;
    }
    .search-box input:focus { box-shadow: 0 0 0 4px rgba(60, 80, 224, 0.1); border-color: #3c50e0; }
    .search-box i { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #94a3b8; }

    .table thead th { background: #f8fafc; color: #64748b; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; padding: 15px 20px; border: none; }
    .table tbody td { padding: 18px 20px; border-bottom: 1px solid #f1f5f9; }
    .btn-action { width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 10px; transition: 0.2s; }
</style>

<div class="container-fluid py-4">
    <div class="row g-3 mb-4 align-items-center">
        <div class="col-lg-4">
            <h2 class="fw-black text-dark m-0">Quản lý người dùng</h2>
            <p class="text-muted small mb-0">Hệ thống có tổng cộng <strong><?= $result->num_rows ?></strong> thành viên</p>
        </div>
        
        <div class="col-lg-5">
            <form method="GET" action="">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" class="form-control bg-white shadow-sm" 
                           placeholder="Tìm kiếm theo tên hoặc email của thành viên..." 
                           value="<?= htmlspecialchars($search) ?>">
                </div>
            </form>
        </div>

        <div class="col-lg-3 text-lg-end">
            <a href="add_nguoidung.php" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow">
                <i class="fas fa-plus-circle me-2"></i>Thêm người dùng
            </a>
        </div>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <i class="fas fa-exclamation-triangle me-2"></i> <?= $error ?>
        </div>
    <?php endif; ?>

    <div class="card user-card">
        <div class="card-body p-0">
            <?php if (!empty($search)): ?>
                <div class="px-4 py-3 bg-light border-bottom d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted">Đang lọc kết quả: </span>
                        <strong class="text-primary">"<?= htmlspecialchars($search) ?>"</strong>
                    </div>
                    <a href="manage_user.php" class="btn btn-sm btn-outline-danger rounded-pill px-3">Xóa lọc</a>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Mã số</th>
                            <th>Thông tin thành viên</th>
                            <th>Địa chỉ Email</th>
                            <th>Quyền truy cập</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="ps-4 text-muted fw-bold">#<?= $row['id'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-3">
                                            <?= strtoupper(substr($row['ho_ten'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($row['ho_ten']) ?></div>
                                            <div class="text-muted small">Thành viên mới</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="fw-medium"><?= htmlspecialchars($row['email']) ?></span></td>
                                <td>
                                    <?php 
                                        $vt = strtolower($row['vai_tro']);
                                        $badge_class = ($vt == 'admin') ? 'role-admin' : (($vt == 'nhanvien') ? 'role-nhanvien' : 'role-user');
                                    ?>
                                    <span class="role-badge <?= $badge_class ?>">
                                        <i class="fas fa-circle fs-xs me-1" style="font-size: 6px;"></i> <?= $row['vai_tro'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="edit_user.php?id=<?= $row['id'] ?>" class="btn-action bg-primary-subtle text-primary me-1" title="Chỉnh sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?delete_id=<?= $row['id'] ?>" class="btn-action bg-danger-subtle text-danger" 
                                       onclick="return confirm('Cảnh báo: Huynh có chắc chắn muốn xóa thành viên này không?')" title="Xóa">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="opacity-25 mb-3">
                                    <p class="text-muted fw-bold">Không tìm thấy thành viên nào phù hợp rứa!</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>