<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('../includes/db_connect.php');

// SỬA: Kiểm tra cả POST (từ trang chi tiết) và GET (từ nút thuê nhanh)
$id = 0;
$qty = 1;
$days = 1;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $qty = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    $days = isset($_POST['days']) ? intval($_POST['days']) : 1;
} elseif (isset($_GET['id'])) {
    $id = intval($_GET['id']);
}

if ($id > 0) {
    // Lấy thông tin sản phẩm từ database
    $stmt = $conn->prepare("SELECT * FROM sanphamthue WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if ($product) {
        // Nếu chưa có giỏ hàng thì tạo mới
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Nếu sản phẩm đã có trong giỏ thì cộng dồn số lượng
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] += $qty;
            // Cập nhật lại số ngày thuê mới nhất
            $_SESSION['cart'][$id]['days'] = $days; 
        } else {
            // Thêm mới kèm theo đầy đủ thông tin để hiển thị ở cart.php
            $_SESSION['cart'][$id] = [
                'id'    => $product['id'],
                'ten'   => $product['ten'],
                'gia'   => $product['gia'],
                'image' => $product['image'],
                'qty'   => $qty,
                'days'  => $days // Lưu thêm số ngày thuê
            ];
        }
    }
}

// Chuyển hướng về trang giỏ hàng để kiểm tra kết quả
header('Location: cart.php');
exit();
?>