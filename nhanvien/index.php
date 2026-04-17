<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('../includes/db_connect.php');
include('../includes/header_nhanvien.php'); 

// 🔐 1. Kiểm tra quyền nhân viên
$vai_tro = strtolower(trim($_SESSION['vai_tro'] ?? $_COOKIE['vai_tro'] ?? ""));

// Chỉ cho phép 'nhanvien' hoặc 'admin' vào. Nếu là 'user' hoặc trống thì đuổi ra.
if ($vai_tro !== 'nhanvien' && $vai_tro !== 'admin') {
    header("Location: ../public/login.php?error=no_access");
    exit();
}

// LẤY TÊN ADMIN/NHÂN VIÊN ĐANG ĐĂNG NHẬP
$ten_nguoi_dung = $_SESSION['ho_ten'] ?? $_SESSION['username'] ?? "Quản trị viên";

// 📊 2. Thống kê dữ liệu (Giữ nguyên)
$total_devices = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM thietbi"))['total'] ?? 0;
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM lichsuthue"))['total'] ?? 0;
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM lichsuthue WHERE status = 0"))['total'] ?? 0;

// 📦 3. Truy vấn danh sách (Giữ nguyên)
$orders = mysqli_query($conn, "SELECT * FROM lichsuthue ORDER BY id DESC LIMIT 5");
$low_devices = mysqli_query($conn, "SELECT * FROM thietbi WHERE so_luong <= 5 ORDER BY so_luong ASC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hệ Thống Kỹ Thuật - Tổng Quan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { 
            --main-color: #34C9A5; 
            --red-color: #ff7675; 
            --text-dark: #2c3e50; 
            --bg-light: #f4f7f6; 
        }
        
        body { 
            background-color: var(--bg-light); 
            font-family: 'Lexend', sans-serif; 
            margin: 0; 
            padding: 0;
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .dashboard-container { 
            width: 100%; 
            padding: 40px 50px; 
            box-sizing: border-box;
            flex: 1;
        }

        .page-header { margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center; }
        .page-header h1 { 
            font-size: 32px; 
            font-weight: 800; 
            display: flex; 
            align-items: center; 
            gap: 15px;
            letter-spacing: -1px;
            margin: 0;
        }
        .page-header h1 i { color: var(--main-color); }
        
        /* Style cho tên admin */
        .admin-name {
            font-size: 18px;
            font-weight: 600;
            color: #555;
            background: #fff;
            padding: 10px 20px;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .admin-name i { color: var(--main-color); margin-right: 8px; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr); 
            gap: 30px;
            margin-bottom: 45px;
        }
        .stat-card {
            background: #fff;
            padding: 50px 30px; 
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            display: flex;
            flex-direction: column;
            align-items: center;
            border: 1px solid #edf2f7;
            transition: all 0.4s;
        }
        .stat-card:hover { transform: translateY(-10px); }
        .stat-card .value { font-size: 56px; font-weight: 800; color: var(--text-dark); margin-bottom: 12px; }
        .stat-card .label { font-size: 18px; color: #7f8c8d; font-weight: 600; display: flex; align-items: center; gap: 10px; }

        .action-bar { display: flex; gap: 20px; margin-bottom: 45px; }
        .action-btn {
            flex: 1; 
            background: #fff;
            padding: 22px;
            border-radius: 18px;
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 700;
            text-align: center;
            border: 1px solid #e2e8f0;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
        .action-btn:hover { background: var(--main-color); color: #fff; }

        .section-box { 
            background: #fff; 
            border-radius: 24px; 
            padding: 40px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.03); 
            border: 1px solid #edf2f7;
            margin-bottom: 40px;
        }
        .section-title { font-size: 24px; font-weight: 800; margin-bottom: 30px; display: flex; align-items: center; gap: 15px; }

        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; padding: 22px; text-align: left; color: #94a3b8; font-size: 14px; text-transform: uppercase; border-bottom: 2px solid #f1f5f9; }
        td { padding: 22px; border-bottom: 1px solid #f1f5f9; font-size: 16px; }

        .badge { padding: 8px 18px; border-radius: 10px; font-weight: 700; font-size: 13px; display: inline-block; text-decoration: none; }
        
        .btn-sm { padding: 12px 24px; border-radius: 12px; font-weight: 700; text-decoration: none; display: inline-block; transition: 0.3s; font-size: 14px; border: none; cursor: pointer; }
        .btn-approve { background: #ebfbee; color: #2b8a3e; margin-right: 12px; }
        .btn-reject { background: #fff5f5; color: #e03131; }

        .blink { animation: blinker 1.5s linear infinite; color: #ef4444; font-weight: 900; }
        @keyframes blinker { 50% { opacity: 0.2; } }
    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="page-header">
        <h1><i class="fas fa-layer-group"></i> TỔNG QUAN HỆ THỐNG</h1>
        <div class="admin-name">
            <i class="fas fa-user-shield"></i> Chào, <?= htmlspecialchars($ten_nguoi_dung) ?>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="value"><?= $total_devices ?></div>
            <div class="label"><i class="fas fa-boxes"></i> Thiết bị trong kho</div>
        </div>
        <div class="stat-card" style="border-bottom: 6px solid var(--main-color);">
            <div class="value"><?= $total_orders ?></div>
            <div class="label"><i class="fas fa-file-invoice-dollar"></i> Tổng đơn thuê</div>
        </div>
        <div class="stat-card">
            <div class="value" style="color: #f08c00;"><?= $pending_orders ?></div>
            <div class="label"><i class="fas fa-hourglass-half"></i> Đơn chờ xử lý</div>
        </div>
    </div>

    <div class="action-bar">
        <a href="manage_donthue.php" class="action-btn"><i class="fas fa-tasks"></i> Quản lý đơn hàng</a>
        <a href="manage_hopdong.php" class="action-btn"><i class="fas fa-file-contract"></i> Hợp đồng thuê</a>
        <a href="manage_khachhang.php" class="action-btn"><i class="fas fa-users-cog"></i> Khách hàng</a>
        <a href="thietbi.php" class="action-btn"><i class="fas fa-tools"></i> Kho thiết bị</a>
    </div>

    <div class="section-box">
        <div class="section-title"><i class="fas fa-history" style="color: var(--main-color);"></i> Đơn thuê mới nhất</div>
        <table>
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Tên khách hàng</th>
                    <th>Tổng thanh toán</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($orders)): ?>
                <tr>
                    <td style="font-weight: 800; color: #34495e;">#<?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['ho_ten'] ?? $row['receiver_name'] ?? 'Khách hàng') ?></td>
                    <td style="font-weight: 800; font-size: 17px;"><?= number_format($row['tong_tien'] ?? $row['total'] ?? 0) ?>₫</td>
                    <td>
                        <?php
                            if ($row['status'] == 0) echo '<span class="badge" style="background:#fff9db; color:#f08c00;">Chờ phê duyệt</span>';
                            elseif ($row['status'] == 1) echo '<span class="badge" style="background:#ebfbee; color:#2b8a3e;">Đã duyệt</span>';
                            else echo '<span class="badge" style="background:#fff5f5; color:#e03131;">Đã hủy bỏ</span>';
                        ?>
                    </td>
                    <td>
                        <?php if ($row['status'] == 0): ?>
                            <a href="update_trangthai.php?id=<?= $row['id'] ?>&status=1" class="btn-sm btn-approve">Duyệt</a>
                            <a href="update_trangthai.php?id=<?= $row['id'] ?>&status=-1" class="btn-sm btn-reject" onclick="return confirm('Hủy đơn này?')">Hủy</a>
                        <?php else: ?>
                            <a href="chitiet_donthue.php?id=<?= $row['id'] ?>" style="color: #3498db; text-decoration: none; font-weight: 700;">Chi tiết</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <?php if (mysqli_num_rows($low_devices) > 0): ?>
    <div class="section-box" style="border-top: 5px solid var(--red-color);">
        <div class="section-title" style="color: var(--red-color);"><i class="fas fa-exclamation-circle"></i> Thiết bị sắp hết kho</div>
        <table>
            <thead>
                <tr>
                    <th>Tên thiết bị</th>
                    <th style="text-align: center;">Số lượng tồn</th>
                    <th style="text-align: right;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($low_devices)): ?>
                <tr>
                    <td style="font-weight: 600; color: #334155;"><?= htmlspecialchars($row['ten_thietbi']) ?></td>
                    
                    <td style="text-align: center;">
                        <span class="<?= ($row['so_luong'] == 0) ? 'blink' : '' ?>" style="font-size: 18px; font-weight: 800;">
                            <?= $row['so_luong'] ?>
                        </span>
                    </td>
                    
                    <td style="text-align: right;">
                        <a href="https://zalo.me/0900123456" target="_blank" class="badge" style="background:#fff5f5; color:#e03131; border: 1px solid #ff7675; cursor: pointer;">
                            <i class="fas fa-phone"></i> Liên hệ nhập hàng
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<div style="clear: both;"></div>

<?php include('../includes/footer.php'); ?>
</body>
</html>