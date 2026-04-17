<?php
include('../includes/db_connect.php');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('../includes/header.php');

// 1. XỬ LÝ KHI CÓ ID TRÊN THANH ĐỊA CHỈ (Mua ngay 1 món)
if (isset($_GET['id'])) {
    $id_get = intval($_GET['id']);
    
    // Lấy thông tin chuẩn từ DB để tránh khách hàng can thiệp giá
    $sql_check = "SELECT id, ten, gia FROM sanphamthue WHERE id = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("i", $id_get);
    $stmt_check->execute();
    $res_check = $stmt_check->get_result();
    $prod_check = $res_check->fetch_assoc();

    if ($prod_check) {
        // Xóa giỏ cũ, chỉ đặt món này
        $_SESSION['cart'] = array(); 
        $_SESSION['cart'][$id_get] = [
            'id'   => $prod_check['id'],
            'ten'  => $prod_check['ten'],
            'gia'  => (float)$prod_check['gia'],
            'qty'  => 1,
            'days' => 1
        ];
    }
}

// 2. TÍNH TỔNG TIỀN GIỎ HÀNG
$cart = $_SESSION['cart'] ?? [];
$total_all = 0;
if (!empty($cart)) {
    foreach ($cart as $item) {
        $total_all += (float)$item['gia'] * (int)$item['qty'] * (int)$item['days'];
    }
}

// 3. XỬ LÝ LƯU DATABASE KHI BẤM NÚT
if (isset($_POST['confirm_checkout'])) {
    if ($total_all <= 0 || empty($cart)) {
        echo "<script>alert('Giỏ hàng trống hoặc không hợp lệ!'); window.location.href='thietbi.php';</script>";
        exit();
    }

    $user_id = $_SESSION['user_id'] ?? 0;
    $name    = mysqli_real_escape_string($conn, $_POST['receiver_name']);
    $phone   = mysqli_real_escape_string($conn, $_POST['receiver_phone']);
    $addr    = mysqli_real_escape_string($conn, $_POST['receiver_address']);
    $method  = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $code    = 'ORD' . time(); // Tạo mã đơn hàng ngẫu nhiên
    $status  = 0; // 0: Chờ duyệt, 1: Đã duyệt

    // BƯỚC A: LƯU VÀO BẢNG CHÍNH (lichsuthue)
    // Cột 'total' là cột tổng tiền trong DB của huynh
    $sql = "INSERT INTO lichsuthue (user_id, receiver_name, receiver_phone, receiver_address, payment_method, order_time, order_code, total, status) 
            VALUES (?, ?, ?, ?, ?, NOW(), ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssssds", $user_id, $name, $phone, $addr, $method, $code, $total_all, $status);

    if ($stmt->execute()) {
        // Lấy ID tự tăng của đơn hàng vừa chèn thành công
        $order_id = $conn->insert_id; 

        // BƯỚC B: LƯU CHI TIẾT TỪNG THIẾT BỊ (lichsuthuechitiet)
        $sql_detail = "INSERT INTO lichsuthuechitiet (order_id, thietbi_id, ten_thiet_bi, so_luong, gia_thue, so_ngay) 
                       VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_detail = $conn->prepare($sql_detail);

        foreach ($cart as $item_id => $item) {
            $thietbi_id = $item['id'] ?? $item_id;
            $ten_tb     = $item['ten'];
            $sl         = (int)$item['qty'];
            $gia_thue   = (float)$item['gia'];
            $so_ngay    = (int)$item['days'];

            $stmt_detail->bind_param("iissdi", $order_id, $thietbi_id, $ten_tb, $sl, $gia_thue, $so_ngay);
            $stmt_detail->execute();
        }

        // Xóa giỏ hàng sau khi đặt thành công
        unset($_SESSION['cart']); 
        echo "<script>alert('Đặt hàng thành công! Vui lòng chờ nhân viên duyệt đơn.'); window.location.href='donhang.php';</script>";
        exit();
    } else {
        echo "Lỗi hệ thống: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xác nhận thanh toán</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f0f7f6; font-family: 'Lexend', sans-serif; padding-top: 50px; }
        .checkout-container { background: #fff; max-width: 600px; margin: auto; padding: 40px; border-radius: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .form-control { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 12px; box-sizing: border-box; }
        .btn-pay { width: 100%; background: #2EB292; color: white; border: none; padding: 15px; border-radius: 15px; font-weight: 800; cursor: pointer; font-size: 1.1rem; transition: 0.3s; }
        .btn-pay:hover { background: #248f75; }
        .total-box { color: #2EB292; font-size: 1.6rem; font-weight: 800; margin: 20px 0; border-top: 2px dashed #eee; padding-top: 20px; display: flex; justify-content: space-between; align-items: center; }
        .item-list { font-size: 0.9rem; color: #666; margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="container">
    <div class="checkout-container">
        <h2 style="color: #2EB292; text-align: center; margin-bottom: 30px; font-weight: 800;">Xác Nhận Thanh Toán</h2>
        
        <div class="item-list">
            <p><b>Sản phẩm đang chọn:</b></p>
            <?php foreach ($cart as $item): ?>
                <div class="d-flex justify-content-between">
                    <span>- <?= $item['ten'] ?> (x<?= $item['qty'] ?>)</span>
                    <span><?= number_format($item['gia'] * $item['qty'] * $item['days'], 0, ',', '.') ?>đ</span>
                </div>
            <?php endforeach; ?>
        </div>

        <form method="POST">
            <label>Thông tin người nhận:</label>
            <input type="text" name="receiver_name" class="form-control" placeholder="Họ tên người nhận" required>
            <input type="text" name="receiver_phone" class="form-control" placeholder="Số điện thoại" required>
            <textarea name="receiver_address" class="form-control" placeholder="Địa chỉ bàn giao" rows="3" required></textarea>
            
            <label>Phương thức thanh toán:</label>
            <select name="payment_method" class="form-control">
                <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                <option value="bank">Chuyển khoản / QR</option>
            </select>

            <div class="total-box">
                <span style="font-size: 1rem; color: #718096; font-weight: 400;">Tổng tiền thanh toán:</span>
                <span><?= number_format($total_all, 0, ',', '.') ?> ₫</span>
            </div>
            <button type="submit" name="confirm_checkout" class="btn-pay">XÁC NHẬN ĐẶT THUÊ</button>
        </form>
    </div>
</div>
<?php include('../includes/footer.php'); ?>
</body>
</html>