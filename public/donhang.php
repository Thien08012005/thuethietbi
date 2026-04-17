<?php
include('../includes/db_connect.php');

// 1. Kiểm tra session ngay lập tức
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Nếu chưa đăng nhập thì không cho xem đơn (tránh chạy vòng vòng hoặc lỗi query)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 3. Truy vấn lấy đơn hàng từ bảng 'lichsuthue'
$sql = "SELECT * FROM lichsuthue WHERE user_id = ? ORDER BY order_time DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

include('../includes/header.php');
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đơn hàng của tôi - Thuê Thiết Bị</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <style>
        :root {
            --primary: #2EB292;
            --bg: #f4f7f6;
            --white: #ffffff;
            --dark: #1a202c;
        }
        body { background-color: var(--bg); font-family: 'Lexend', sans-serif; padding-top: 140px; }
        
        .order-wrapper {
            background: var(--white);
            max-width: 1100px;
            margin: 0 auto 50px auto;
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.03);
        }

        .order-table { width: 100%; border-collapse: separate; border-spacing: 0 15px; }
        .order-table th { color: #718096; font-weight: 600; padding: 10px 20px; text-align: left; border: none; }
        
        .order-row { 
            background: #fff; 
            transition: 0.3s; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }
        .order-row td { 
            padding: 20px; 
            border-top: 1px solid #edf2f7; 
            border-bottom: 1px solid #edf2f7;
        }
        .order-row td:first-child { border-left: 1px solid #edf2f7; border-radius: 15px 0 0 15px; }
        .order-row td:last-child { border-right: 1px solid #edf2f7; border-radius: 0 15px 15px 0; }
        .order-row:hover { transform: scale(1.01); box-shadow: 0 8px 15px rgba(0,0,0,0.05); }

        .order-code { font-weight: 800; color: var(--dark); }
        .price-tag { color: var(--primary); font-weight: 800; font-size: 1.1rem; }
        
        /* Badge trạng thái dựa trên DB status = 0 */
        .badge-status {
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .status-waiting { background: #fff3cd; color: #856404; }
        
        .empty-box { text-align: center; padding: 60px 0; }
        .btn-discover {
            background: var(--primary);
            color: white !important;
            padding: 12px 30px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="order-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 style="font-weight: 900; color: var(--dark);">
                <i class="fa-solid fa-receipt text-success me-2"></i> Lịch sử thuê đồ
            </h2>
            <span class="text-muted small">Tài khoản ID: <strong><?= $user_id ?></strong></span>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>MÃ ĐƠN</th>
                            <th>NGÀY ĐẶT</th>
                            <th>NGƯỜI NHẬN</th>
                            <th>TỔNG TIỀN</th>
                            <th>TRẠNG THÁI</th>
                            <th>THAO TÁC</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr class="order-row">
                                <td><span class="order-code"><?= $row['order_code'] ?></span></td>
                                <td>
                                    <div class="small text-muted">
                                        <?= date('d/m/Y', strtotime($row['order_time'])) ?><br>
                                        <?= date('H:i', strtotime($row['order_time'])) ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 600;"><?= htmlspecialchars($row['receiver_name']) ?></div>
                                    <div class="small text-muted" style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <?= htmlspecialchars($row['receiver_address']) ?>
                                    </div>
                                </td>
                                <td><span class="price-tag"><?= number_format($row['total'], 0, ',', '.') ?> ₫</span></td>
                                <td>
                                    <span class="badge-status status-waiting">
                                        <?= ($row['status'] == '0') ? 'Chờ xác nhận' : $row['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="chitiet_donhang.php?order_code=<?= $row['order_code'] ?>" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px;"> Chi tiết</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-box">
                <img src="https://cdn-icons-png.flaticon.com/512/11329/11329060.png" width="120" style="opacity: 0.3;">
                <h4 class="mt-4 text-muted">Huynh chưa có đơn thuê nào cả!</h4>
                <a href="thietbi.php" class="btn-discover">Đi chọn thiết bị ngay</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
</body>
</html>