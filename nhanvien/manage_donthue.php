<?php
ob_start(); 
session_start();
include('../includes/db_connect.php');

$vai_tro = strtolower(trim($_SESSION['vai_tro'] ?? $_COOKIE['vai_tro'] ?? ""));
if ($vai_tro !== 'nhanvien' && $vai_tro !== 'admin') {
    header("Location: ../public/login.php?error=access_denied");
    exit();
}

include('../includes/header_nhanvien.php'); 

$search = $_GET['search'] ?? "";
$status_filter = $_GET['status'] ?? "";

$sql = "SELECT d.*, n.ho_ten FROM lichsuthue d LEFT JOIN nguoidung n ON d.user_id = n.id WHERE 1=1";
if ($status_filter !== "") $sql .= " AND d.status = '" . mysqli_real_escape_string($conn, $status_filter) . "'";
if (!empty($search)) {
    $s = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (d.id LIKE '%$s%' OR n.ho_ten LIKE '%$s%' OR d.order_code LIKE '%$s%')";
}
$sql .= " ORDER BY d.id DESC";
$result = mysqli_query($conn, $sql);
?>

<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;600;700;800&display=swap" rel="stylesheet">

<style>
    /* 1. TOÀN MÀN HÌNH & SỬA LỖI DÍNH */
    body { 
        background-color: #f0f2f5; 
        font-family: 'Lexend', sans-serif; 
        padding-top: 85px !important; /* Đẩy xuống dưới Header trắng */
        margin: 0;
    }

    .manage-wrapper { 
        padding: 0 40px 50px 40px; /* Padding rộng hai bên */
        width: 100%; /* Full màn hình */
        box-sizing: border-box;
    }

    /* 2. KHỐI TIÊU ĐỀ FULL WIDTH */
    .main-hero { 
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); 
        padding: 70px 60px 130px 60px; 
        border-radius: 0 0 50px 50px; /* Chỉ bo góc dưới để khớp với mép trên */
        color: white; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        position: relative;
        margin: 0 -40px; /* Tràn ra ngoài padding của wrapper */
    }
    .main-hero h2 { font-weight: 800; font-size: 38px; letter-spacing: -1.5px; }
    .main-hero p { opacity: 0.6; font-size: 17px; max-width: 600px; }

    /* 3. HỘP LỌC RỘNG RÃI */
    .filter-glass {
        background: #ffffff;
        border-radius: 25px;
        padding: 30px 40px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        margin-top: -70px; 
        position: relative;
        z-index: 10;
        border: 1px solid #e2e8f0;
    }
    .form-custom {
        background: #f8fafc; border: 2px solid #eef2f7;
        border-radius: 15px; padding: 14px 20px;
        font-weight: 600; font-size: 15px; transition: 0.3s;
    }
    .form-custom:focus {
        border-color: #34C9A5; background: #fff;
        box-shadow: 0 0 0 4px rgba(52, 201, 165, 0.1); outline: none;
    }

    /* 4. BẢNG DÀN TRẢI FULL CHIỀU NGANG */
    .table-card { 
        background: white; 
        border-radius: 30px; 
        padding: 30px; 
        margin-top: 40px; 
        box-shadow: 0 4px 20px rgba(0,0,0,0.02);
    }
    .table thead th {
        border: none; color: #64748b; font-size: 13px; 
        text-transform: uppercase; letter-spacing: 1.5px; padding: 25px;
        background: #f8fafc;
    }
    .table thead th:first-child { border-radius: 15px 0 0 15px; }
    .table thead th:last-child { border-radius: 0 15px 15px 0; }

    .table tbody td { 
        border-bottom: 1px solid #f1f5f9; 
        padding: 28px 25px; 
        vertical-align: middle; 
    }
    .table tbody tr:hover { background: #fafbfc; }

    /* UI Elements */
    .avatar-box {
        width: 52px; height: 52px; background: #34C9A5; color: white;
        border-radius: 15px; display: flex; align-items: center; 
        justify-content: center; font-weight: 800; font-size: 22px;
        box-shadow: 0 4px 10px rgba(52, 201, 165, 0.3);
    }
    .code-badge {
        background: #f1f5f9; color: #1e293b; padding: 8px 16px;
        border-radius: 10px; font-family: 'JetBrains Mono', monospace;
        font-weight: 700; font-size: 14px; border: 1px solid #e2e8f0;
    }
    .price-tag { color: #2ecc71; font-weight: 800; font-size: 20px; }
    
    .status-badge {
        padding: 10px 18px; border-radius: 12px; font-weight: 700; font-size: 13px;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .status-0 { background: #fff7ed; color: #c2410c; }
    .status-1 { background: #f0fdf4; color: #15803d; }

    .btn-action {
        padding: 12px 25px; border-radius: 14px; font-weight: 700;
        font-size: 14px; transition: 0.3s; text-decoration: none;
        display: inline-flex; align-items: center; gap: 10px;
    }
    .btn-view { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
    .btn-approve { 
        background: #1e293b; color: #34C9A5; 
        border: 1px solid #34C9A5;
    }
    .btn-approve:hover { background: #34C9A5; color: white; transform: translateY(-3px); }
</style>

<div class="manage-wrapper">
    <div class="main-hero">
        <div class="container-fluid">
            <p class="mb-2" style="letter-spacing: 4px; font-size: 13px; font-weight: 600; color: #34C9A5;">ADMINISTRATION</p>
            <h2>Hệ Thống Quản Lý Đơn Thuê</h2>
            <p>Quản lý toàn bộ danh sách thuê thiết bị kỹ thuật trên toàn hệ thống một cách trực quan và chính xác nhất.</p>
        </div>
    </div>

    <div class="filter-glass shadow-lg">
        <form method="GET" class="row g-4 align-items-end">
            <div class="col-xl-5 col-lg-4">
                <label class="small fw-bold text-muted mb-2 ms-2">Tìm kiếm nhanh</label>
                <input type="text" name="search" class="form-control form-custom" placeholder="Nhập tên khách hàng, ID hoặc mã code..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-xl-3 col-lg-4">
                <label class="small fw-bold text-muted mb-2 ms-2">Phân loại đơn</label>
                <select name="status" class="form-select form-custom" onchange="this.form.submit()">
                    <option value="">Tất cả đơn thuê</option>
                    <option value="0" <?= $status_filter === "0" ? 'selected' : '' ?>>🔴 Đơn chờ phê duyệt</option>
                    <option value="1" <?= $status_filter === "1" ? 'selected' : '' ?>>🟢 Đơn đã hoàn tất</option>
                </select>
            </div>
            <div class="col-xl-4 col-lg-4 d-flex gap-2">
                <button class="btn btn-approve btn-action w-100 py-3 justify-content-center" type="submit">
                    <i class="fas fa-search"></i> Truy xuất dữ liệu
                </button>
                <a href="manage_donthue.php" class="btn-view btn-action py-3 px-4">
                    <i class="fas fa-sync-alt"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="table-card shadow-sm">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Khách hàng</th>
                        <th>Mã định danh</th>
                        <th>Ngày tạo đơn</th>
                        <th>Giá trị hợp đồng</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác xử lý</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-box"><?= mb_substr($row['ho_ten'] ?? 'K', 0, 1) ?></div>
                                <div>
                                    <div class="fw-bold text-dark fs-5"><?= htmlspecialchars($row['ho_ten'] ?? 'Khách lẻ'); ?></div>
                                    <div class="small text-muted font-monospace">Mã người dùng: #<?= $row['user_id'] ?></div>
                                </div>
                            </div>
                        </td>
                        <td><span class="code-badge"><?= $row['order_code'] ?></span></td>
                        <td>
                            <div class="fw-bold text-dark"><?= date('d/m/Y', strtotime($row['order_time'])); ?></div>
                            <div class="text-muted small"><?= date('H:i:s', strtotime($row['order_time'])); ?></div>
                        </td>
                        <td><span class="price-tag"><?= number_format($row['total'] ?? 0, 0, '', '.'); ?>₫</span></td>
                        <td>
                            <?php if ($row['status'] == 0): ?>
                                <span class="status-badge status-0"><i class="fas fa-hourglass-half fa-spin"></i> Đang chờ duyệt</span>
                            <?php else: ?>
                                <span class="status-badge status-1"><i class="fas fa-check-double"></i> Đã xử lý</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="../nhanvien/chitiet_donthue.php?id=<?= $row['id']; ?>" class="btn-action btn-view">
                                    <i class="fas fa-expand-alt"></i> Chi tiết
                                </a>
                                <?php if ($row['status'] == 0): ?>
                                    <a href="../admin/update_trangthai.php?id=<?= $row['id']; ?>&status=1" 
                                       class="btn-action btn-approve" onclick="return confirm('Xác nhận duyệt đơn hàng này?')">
                                        <i class="fas fa-check"></i> Duyệt đơn
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted fs-5">Hiện không có đơn thuê nào cần xử lý rứa huynh!</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ob_end_flush(); ?>