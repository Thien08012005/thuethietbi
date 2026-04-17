<?php
// CHỈNH 1: Đưa session và header lên đầu tuyệt đối để tránh lỗi "headers already sent"
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('../includes/db_connect.php');

// --- PHẦN 1: XỬ LÝ XÓA THIẾT BỊ ---
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_remove = intval($_GET['id']);
    if (isset($_SESSION['cart'][$id_to_remove])) {
        unset($_SESSION['cart'][$id_to_remove]);
    }
    header("Location: cart.php");
    exit();
}

// --- PHẦN 2: XỬ LÝ THÊM VÀO GIỎ ---
if (isset($_POST['add_to_cart']) || isset($_POST['buy_now'])) {
    $id = intval($_POST['id']);
    $so_luong = intval($_POST['so_luong'] ?? 1);
    $so_ngay = intval($_POST['so_ngay'] ?? 1);

    $sql = "SELECT ten, gia, image FROM sanphamthue WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if ($product) {
        // Nếu chọn Mua Ngay, xóa sạch giỏ cũ
        if (isset($_POST['buy_now'])) { 
            $_SESSION['cart'] = array(); 
        }
        
        // CHỈNH 2: Cộng dồn số lượng nếu sản phẩm đã tồn tại trong giỏ
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] += $so_luong;
            $_SESSION['cart'][$id]['days'] = $so_ngay; // Cập nhật lại số ngày thuê mới nhất
        } else {
            $_SESSION['cart'][$id] = [
                'ten'   => $product['ten'],
                'gia'   => (float)$product['gia'],
                'qty'   => $so_luong,
                'days'  => $so_ngay,
                'image' => $product['image']
            ];
        }
        
        header("Location: " . (isset($_POST['buy_now']) ? "checkout.php" : "cart.php"));
        exit();
    }
}

include('../includes/header.php');
$cart = $_SESSION['cart'] ?? [];
?>

<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="container" style="margin-top: 150px; margin-bottom: 50px; min-height: 600px; font-family: 'Lexend', sans-serif;">
    <div style="text-align: center; margin-bottom: 50px;">
        <h2 style="color: #2EB292; font-weight: 800; font-size: 2.5rem; margin-bottom: 10px;">GIỎ HÀNG CỦA BẠN</h2>
        <div style="width: 80px; height: 4px; background: #2EB292; margin: 0 auto; border-radius: 10px;"></div>
    </div>

    <?php if (empty($cart)): ?>
        <div style="text-align: center; padding: 50px; background: #f9fafb; border-radius: 20px;">
            <img src="https://cdn-icons-png.flaticon.com/512/11329/11329060.png" alt="Empty Cart" style="width: 150px; margin-bottom: 20px; opacity: 0.5;">
            <p style="color: #718096; font-size: 1.2rem;">Giỏ hàng của huynh đang trống trơn...</p>
            <a href="thietbi.php" style="display: inline-block; margin-top: 20px; padding: 12px 30px; background: #2EB292; color: white; text-decoration: none; border-radius: 12px; font-weight: 600; transition: 0.3s;">
                <i class="fas fa-arrow-left"></i> Quay lại thuê thiết bị
            </a>
        </div>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: separate; border-spacing: 0 15px; background: transparent;">
                <thead>
                    <tr style="color: #718096; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px;">
                        <th style="padding: 10px 20px; text-align: left;">Thiết bị</th>
                        <th style="text-align: center;">Đơn giá</th>
                        <th style="text-align: center;">Số lượng</th>
                        <th style="text-align: center;">Số ngày</th>
                        <th style="text-align: center;">Thành tiền</th>
                        <th style="text-align: center;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_all = 0;
                    foreach ($cart as $id => $item): 
                        $subtotal = $item['gia'] * $item['qty'] * $item['days'];
                        $total_all += $subtotal;
                        // CHỈNH 3: Kiểm tra đường dẫn ảnh cẩn thận
                        $image_path = (!empty($item['image'])) ? "../assets/image/" . $item['image'] : "../assets/image/default.jpg";
                    ?>
                    <tr class="cart-row" style="background: white; box-shadow: 0 5px 15px rgba(0,0,0,0.03); transition: 0.3s;">
                        <td style="padding: 20px; border-radius: 15px 0 0 15px; display: flex; align-items: center;">
                            <img src="<?= $image_path ?>" style="width: 70px; height: 70px; object-fit: cover; border-radius: 12px; margin-right: 15px; border: 1px solid #eee;" onerror="this.src='https://via.placeholder.com/70'">
                            <div>
                                <div style="font-weight: 700; color: #2d3748; font-size: 1.1rem;"><?= htmlspecialchars($item['ten']) ?></div>
                                <small style="color: #a0aec0;">ID: #<?= $id ?></small>
                            </div>
                        </td>
                        
                        <td style="text-align: center; font-weight: 500; color: #4a5568;">
                            <?= number_format($item['gia'], 0, ',', '.') ?>đ
                        </td>
                        
                        <td style="text-align: center;">
                            <span style="background: #edf2f7; padding: 5px 15px; border-radius: 8px; font-weight: 600;"><?= $item['qty'] ?></span>
                        </td>
                        
                        <td style="text-align: center;">
                            <span style="background: #edf2f7; padding: 5px 15px; border-radius: 8px; font-weight: 600;"><?= $item['days'] ?> ngày</span>
                        </td>
                        
                        <td style="text-align: center; font-weight: 800; color: #2EB292; font-size: 1.1rem;">
                            <?= number_format($subtotal, 0, ',', '.') ?>đ
                        </td>
                        
                        <td style="text-align: center; border-radius: 0 15px 15px 0;">
                            <a href="cart.php?action=delete&id=<?= $id ?>" 
                               onclick="return confirm('Huynh có chắc muốn xóa món này không?')"
                               style="color: #feb2b2; transition: 0.3s; font-size: 1.2rem;">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div style="margin-top: 40px; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
            <div>
                <a href="thietbi.php" style="text-decoration: none; color: #718096; font-weight: 600; transition: 0.3s;" onmouseover="this.style.color='#2EB292'" onmouseout="this.style.color='#718096'">
                    <i class="fas fa-chevron-left" style="font-size: 0.8rem;"></i> Tiếp tục thuê thêm
                </a>
            </div>
            
            <div style="text-align: right;">
                <p style="margin: 0; color: #718096; font-size: 1rem;">Tổng số tiền thanh toán:</p>
                <h3 style="margin: 5px 0 20px 0; color: #2EB292; font-weight: 800; font-size: 2.2rem;"><?= number_format($total_all, 0, ',', '.') ?> <span style="font-size: 1.2rem;">VND</span></h3>
                
                <a href="checkout.php" style="display: inline-block; background: linear-gradient(135deg, #2EB292 0%, #28a083 100%); color: white; padding: 18px 45px; border-radius: 15px; text-decoration: none; font-weight: 800; box-shadow: 0 10px 20px rgba(46, 178, 146, 0.3); transition: 0.3s; text-transform: uppercase; letter-spacing: 1px;">
                    Tiến hành thanh toán <i class="fas fa-credit-card" style="margin-left: 10px;"></i>
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    /* Hover hiệu ứng cho dòng bảng */
    .cart-row:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.08) !important;
    }
    .cart-row a:hover {
        color: #f56565 !important;
    }
    /* Responsive cho mobile */
    @media (max-width: 768px) {
        .container { margin-top: 100px !important; }
        h3 { font-size: 1.5rem !important; }
    }
</style>

<?php include('../includes/footer.php'); ?>