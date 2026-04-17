<?php
include('../includes/db_connect.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('../includes/header.php');

// Lấy mã đơn hàng từ thanh địa chỉ (URL)
$order_code = isset($_GET['order_code']) ? $_GET['order_code'] : '';

// Truy vấn thông tin đơn hàng từ bảng lichsuthue
$sql = "SELECT * FROM lichsuthue WHERE order_code = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $order_code);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) {
    echo "<div class='container' style='padding-top:150px;'><div class='alert alert-danger'>Không tìm thấy đơn hàng này!</div></div>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn hàng - <?= $order_code ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Lexend', sans-serif; padding-top: 140px; }
        .detail-wrapper { background: #fff; max-width: 800px; margin: auto; padding: 40px; border-radius: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .info-group { margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #eee; }
        .label { color: #718096; font-size: 0.9rem; margin-bottom: 5px; }
        .value { font-weight: 600; color: #2d3748; font-size: 1.1rem; }
    </style>
</head>
<body>

<div class="container">
    <div class="detail-wrapper">
        <h2 style="font-weight: 800; color: #2EB292; margin-bottom: 30px;">
            <i class="fa-solid fa-circle-info me-2"></i> Thông tin đơn hàng
        </h2>

        <div class="row">
            <div class="col-md-6 info-group">
                <div class="label">Mã đơn hàng</div>
                <div class="value"><?= $order['order_code'] ?></div>
            </div>
            <div class="col-md-6 info-group">
                <div class="label">Trạng thái</div>
                <div class="value text-warning"><?= ($order['status'] == '0') ? 'Chờ xác nhận' : $order['status'] ?></div>
            </div>
            <div class="col-md-6 info-group">
                <div class="label">Người nhận</div>
                <div class="value"><?= htmlspecialchars($order['receiver_name']) ?></div>
            </div>
            <div class="col-md-6 info-group">
                <div class="label">Số điện thoại</div>
                <div class="value"><?= htmlspecialchars($order['receiver_phone']) ?></div>
            </div>
            <div class="col-12 info-group">
                <div class="label">Địa chỉ nhận hàng</div>
                <div class="value"><?= htmlspecialchars($order['receiver_address']) ?></div>
            </div>
            <div class="col-md-6 info-group">
                <div class="label">Phương thức thanh toán</div>
                <div class="value"><?= strtoupper($order['payment_method']) ?></div>
            </div>
            <div class="col-md-6 info-group">
                <div class="label">Tổng tiền thanh toán</div>
                <div class="value" style="color: #2EB292; font-size: 1.5rem;"><?= number_format($order['total'], 0, ',', '.') ?> ₫</div>
            </div>
        </div>

        <div class="mt-4">
            <a href="donhang.php" class="btn btn-secondary w-100" style="border-radius: 15px; padding: 12px;">Quay lại danh sách</a>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
</body>
</html>