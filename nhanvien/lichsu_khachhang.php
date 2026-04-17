<?php
// 1. CHỐNG LỖI HEADERS ALREADY SENT & QUẢN LÝ BỘ ĐỆM
ob_start(); 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('../includes/db_connect.php');

// 🔐 2. KIỂM TRA QUYỀN NHÂN VIÊN (Đưa lên trên cùng)
// Kiểm tra cả Session và Cookie để tránh lỗi 404/Redirect lỗi
$vaitro_check = strtolower(trim($_SESSION['vai_tro'] ?? $_COOKIE['vai_tro'] ?? ''));
if ($vaitro_check !== 'nhanvien' && $vaitro_check !== 'admin') {
    header("Location: ../index.php?error=access_denied");
    exit();
}

$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Lấy tên khách hàng
$user_sql = "SELECT ho_ten FROM nguoidung WHERE id = $user_id";
$user_res = mysqli_query($conn, $user_sql);
$user = mysqli_fetch_assoc($user_res);

// 3. SAU KHI CHECK QUYỀN XONG MỚI INCLUDE HEADER GIAO DIỆN
include('../includes/header_nhanvien.php'); 
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch sử thuê - <?= htmlspecialchars($user['ho_ten'] ?? 'Khách hàng') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { 
            --main-color: #34C9A5; 
            --text-dark: #1e293b; 
            --bg-light: #f8fafc; 
        }

        body { 
            background-color: var(--bg-light); 
            font-family: 'Lexend', sans-serif; 
            padding-top: 100px !important; /* Chống dính menu trắng */
        }

        .manage-wrapper { 
            width: 100%; 
            padding: 20px 50px 50px 50px; 
            box-sizing: border-box; 
        }

        .page-header { margin-bottom: 30px; }
        .btn-back { 
            text-decoration: none; 
            color: #64748b; 
            font-weight: 600; 
            display: inline-flex; 
            align-items: center; 
            gap: 8px;
            margin-bottom: 15px;
            transition: 0.3s;
        }
        .btn-back:hover { color: var(--main-color); transform: translateX(-5px); }

        .table-box {
            background: #fff;
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.02);
            border: 1px solid #f1f5f9;
        }

        table { width: 100%; border-collapse: collapse; }
        th { 
            background: #f8fafc; 
            padding: 20px; 
            text-align: center; 
            color: #94a3b8; 
            font-size: 12px; 
            text-transform: uppercase; 
            letter-spacing: 0.15em; 
            font-weight: 800;
        }
        td { padding: 25px 20px; border-bottom: 1px solid #f8fafc; text-align: center; font-size: 15px; }

        .order-code { background: #f1f5f9; padding: 5px 12px; border-radius: 8px; font-family: monospace; font-weight: bold; color: #475569; }
        .price-text { color: #e11d48; font-weight: 800; }
        
        /* Trạng thái đơn hàng */
        .badge-status { padding: 6px 12px; border-radius: 10px; font-size: 12px; font-weight: 700; }
        .status-0 { background: #fff7ed; color: #c2410c; } /* Chờ duyệt */
        .status-1 { background: #f0fdf4; color: #15803d; } /* Đã duyệt */

        .btn-view {
            background: rgba(52, 201, 165, 0.1);
            color: var(--main-color);
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-view:hover { background: var(--main-color); color: #fff; }
    </style>
</head>
<body>

<div class="manage-wrapper">
    <div class="page-header">
        <a href="manage_khachhang.php" class="btn-back"><i class="fas fa-chevron-left"></i> Quay lại quản lý khách hàng</a>
        <h1 style="font-weight: 800; letter-spacing: -1px;">📜 Lịch sử thuê: <span style="color: var(--main-color);"><?= htmlspecialchars($user['ho_ten'] ?? 'Ẩn danh'); ?></span></h1>
    </div>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ngày đặt đơn</th>
                    <th>Mã định danh</th>
                    <th>Tổng giá trị</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = "SELECT * FROM lichsuthue WHERE user_id = $user_id ORDER BY id DESC";
            $result = mysqli_query($conn, $sql);

            if($result && mysqli_num_rows($result) > 0): 
                while($row = mysqli_fetch_assoc($result)): 
            ?>
                <tr>
                    <td style="color: #cbd5e0; font-weight: 800;">#<?= $row['id']; ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['order_time'])); ?></td>
                    <td><span class="order-code"><?= $row['order_code']; ?></span></td>
                    <td><span class="price-text"><?= number_format($row['total'], 0, '', '.'); ?>₫</span></td>
                    <td>
                        <?php if($row['status'] == 1): ?>
                            <span class="badge-status status-1">Đã duyệt đơn</span>
                        <?php else: ?>
                            <span class="badge-status status-0">Đang chờ duyệt</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="chitiet_donthue.php?id=<?= $row['id']; ?>" class="btn-view">
                            <i class="far fa-eye me-1"></i> Chi tiết
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="padding: 100px 0; color: #94a3b8;">
                        <i class="fas fa-folder-open" style="font-size: 40px; opacity: 0.2; margin-bottom: 15px;"></i><br>
                        Khách hàng này chưa có lịch sử giao dịch rứa huynh!
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
include('../includes/footer.php'); 
ob_end_flush(); // Giải phóng bộ đệm để xuất dữ liệu
?>
</body>
</html>