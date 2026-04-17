<?php
ob_start();
session_start();
include('../includes/db_connect.php');

// 1. KIỂM TRA QUYỀN TRUY CẬP (Chỉ cho nhân viên và admin)
$vai_tro = strtolower(trim($_SESSION['vai_tro'] ?? $_COOKIE['vai_tro'] ?? ""));
if ($vai_tro !== 'nhanvien' && $vai_tro !== 'admin') {
    header("Location: ../public/login.php?error=access_denied");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 2. LẤY THÔNG TIN CHUNG TỪ BẢNG LICHSUTHUE
$order_sql = "SELECT d.*, n.ho_ten FROM lichsuthue d 
              LEFT JOIN nguoidung n ON d.user_id = n.id 
              WHERE d.id = $id";
$order_res = mysqli_query($conn, $order_sql);
$order = mysqli_fetch_assoc($order_res);

if (!$order) { 
    die("<div style='padding:50px; text-align:center; font-family:sans-serif;'>
            <h2>Lỗi: Không tìm thấy đơn hàng!</h2>
            <a href='manage_donthue.php'>Quay lại danh sách</a>
         </div>"); 
}

include('../includes/header_nhanvien.php'); 
?>

<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;600;700;800&display=swap" rel="stylesheet">

<style>
    /* ĐỒNG BỘ GIAO DIỆN FULL MÀN HÌNH */
    body { 
        background-color: #f8fafc; 
        font-family: 'Lexend', sans-serif; 
        padding-top: 90px !important; 
    }

    .detail-wrapper { 
        padding: 0 40px 50px 40px; 
        width: 100%; 
        box-sizing: border-box; 
    }

    /* TIÊU ĐỀ TRANG */
    .detail-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        padding: 60px;
        border-radius: 35px;
        color: white;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
    }
    .detail-hero::after {
        content: ''; position: absolute; top: -10%; right: -5%;
        width: 300px; height: 300px; background: rgba(52, 201, 165, 0.05);
        border-radius: 50%;
    }

    .detail-hero h4 { font-weight: 800; font-size: 32px; margin-bottom: 8px; letter-spacing: -1px; }
    .detail-hero p { opacity: 0.7; font-weight: 300; font-size: 16px; margin: 0; }

    /* CARD NỘI DUNG */
    .content-card {
        background: white;
        border-radius: 35px;
        padding: 45px;
        box-shadow: 0 10px 50px rgba(0,0,0,0.02);
        border: 1px solid #f1f5f9;
    }

    /* BẢNG CHI TIẾT */
    .table thead th {
        background: #f8fafc;
        border: none;
        color: #94a3b8;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 2px;
        padding: 25px;
        font-weight: 800;
    }
    .table tbody td {
        padding: 25px;
        border-bottom: 1px solid #f8fafc;
        vertical-align: middle;
    }

    /* THÀNH PHẦN UI */
    .price-total {
        color: #34C9A5;
        font-weight: 800;
        font-size: 36px;
        letter-spacing: -1.5px;
    }
    .badge-status {
        padding: 8px 16px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .status-0 { background: #fff7ed; color: #c2410c; }
    .status-1 { background: #f0fdf4; color: #15803d; }

    .btn-back {
        background: #f1f5f9;
        color: #475569;
        padding: 15px 35px;
        border-radius: 18px;
        font-weight: 700;
        transition: 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 12px;
    }
    .btn-back:hover { 
        background: #1e293b; 
        color: white; 
        transform: translateX(-5px);
    }
</style>

<div class="detail-wrapper">
    <div class="detail-hero shadow-lg">
        <div>
            <div class="d-flex align-items-center gap-3 mb-3">
                <span class="badge rounded-pill bg-success px-3 py-2" style="font-size: 10px; letter-spacing: 1px;">STAFF CONTROL</span>
                <?php if ($order['status'] == 0): ?>
                    <span class="badge-status status-0">Chờ duyệt</span>
                <?php else: ?>
                    <span class="badge-status status-1">Hoàn tất</span>
                <?php endif; ?>
            </div>
            <h4>🔍 Chi tiết đơn #<?= $id ?></h4>
            <p><i class="far fa-user-circle me-2"></i> Khách hàng: <b><?= htmlspecialchars($order['ho_ten'] ?? 'Khách lẻ') ?></b></p>
        </div>
        <div class="text-end">
            <p class="mb-0 text-uppercase" style="font-size: 12px; letter-spacing: 2px; opacity: 0.6;">Giá trị đơn hàng</p>
            <div class="price-total"><?= number_format($order['total'] ?? 0, 0, '', '.') ?>₫</div>
            <small class="opacity-75"><i class="far fa-clock me-1"></i> Ngày tạo: <?= date('d/m/Y H:i', strtotime($order['order_time'])) ?></small>
        </div>
    </div>

    <div class="content-card">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h5 class="fw-800 m-0" style="color: #1e293b; font-size: 22px;">Danh mục thiết bị kỹ thuật</h5>
            <div class="text-muted small">Mã ORD: <span class="font-monospace fw-bold text-dark"><?= $order['order_code'] ?? 'N/A' ?></span></div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-center">
                        <th class="text-start">Tên thiết bị</th>
                        <th>Số lượng</th>
                        <th>Thời gian thuê</th>
                        <th class="text-end">Đơn giá / Ngày</th>
                        <th class="text-end">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $detail_sql = "SELECT * FROM lichsuthuechitiet WHERE order_id = $id";
                    $detail_res = mysqli_query($conn, $detail_sql);
                    
                    if ($detail_res && mysqli_num_rows($detail_res) > 0):
                        while ($item = mysqli_fetch_assoc($detail_res)):
                            $so_ngay = ($item['so_ngay'] > 0) ? $item['so_ngay'] : 1;
                            $thanh_tien = $item['so_luong'] * $item['gia_thue'] * $so_ngay;
                    ?>
                    <tr>
                        <td class="text-start">
                            <div class="fw-800 text-dark fs-6"><?= htmlspecialchars($item['ten_thiet_bi']) ?></div>
                            <small class="text-muted">Mã TB: #<?= $item['thietbi_id'] ?? '?' ?></small>
                        </td>
                        <td class="text-center">
                            <span class="fw-bold fs-6"><?= $item['so_luong'] ?></span> <small class="text-muted">cái</small>
                        </td>
                        <td class="text-center fw-600 text-dark">
                             <i class="far fa-calendar-check text-success me-1"></i> <?= $so_ngay ?> ngày
                        </td>
                        <td class="text-end text-muted fw-bold"><?= number_format($item['gia_thue'], 0, '', '.') ?>₫</td>
                        <td class="text-end fw-800 text-primary fs-5"><?= number_format($thanh_tien, 0, '', '.') ?>₫</td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="py-4">
                                <i class="fas fa-search-minus fa-4x mb-3 text-light"></i>
                                <p class="text-muted fs-5">Không tìm thấy dữ liệu chi tiết cho đơn này rứa huynh!</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-5 pt-4 border-top d-flex justify-content-between align-items-center">
            <a href="manage_donthue.php" class="btn-back">
                <i class="fas fa-chevron-left"></i> Trở về danh sách đơn
            </a>
            
            <?php if ($order['status'] == 0): ?>
                <div class="d-flex gap-3">
                    <a href="update_trangthai.php?id=<?= $id ?>&status=1" 
                       class="btn btn-success px-5 py-3 fw-bold rounded-pill shadow-sm"
                       onclick="return confirm('Xác nhận phê duyệt đơn hàng này?')">
                        <i class="fas fa-check-circle me-2"></i> PHÊ DUYỆT ĐƠN
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ob_end_flush(); ?>