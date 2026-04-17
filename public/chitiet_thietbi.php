<?php
// 1. Khởi tạo session ở đầu file để quản lý giỏ hàng
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('../includes/db_connect.php'); 

// 2. LẤY ID AN TOÀN BẰNG PREPARED STATEMENT
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Huynh kiểm tra lại tên bảng trong DB là 'sanphamthue' hay 'thietbi' nhé
$stmt = $conn->prepare("SELECT * FROM sanphamthue WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

// Nếu không tìm thấy sản phẩm
if (!$product) {
    echo "<script>alert('Không tìm thấy thiết bị!'); window.location.href='thietbi.php';</script>";
    exit();
}

// Chỉnh lại header sau khi đã xử lý xong logic để tránh lỗi "headers already sent"
include('../includes/header.php'); 

// Xử lý đường dẫn ảnh - Thống nhất dùng thư mục ../assets/image/
$image_path = (!empty($product['image'])) ? "../assets/image/" . $product['image'] : "../assets/image/no-image.png";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['ten']); ?> - Chi tiết</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    
    <style>
        :root {
            --primary: #2EB292;
            --primary-dark: #1a9c7d;
            --bg: #f0f7f6;
            --white: #ffffff;
            --text: #2d3748;
        }

        body { 
            background-color: var(--bg); 
            font-family: 'Lexend', sans-serif;
            padding-top: 100px;
        }

        .detail-container {
            max-width: 1100px;
            margin: 40px auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            background: var(--white);
            padding: 40px;
            border-radius: 40px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.05);
        }

        .product-image-box {
            background: #f8fafc;
            border-radius: 30px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 480px;
            border: 1px solid #edf2f7;
        }
        .product-image-box img {
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
            transition: 0.5s ease;
        }
        .product-image-box:hover img { transform: scale(1.08); }

        .product-info h1 { font-size: 2.5rem; font-weight: 800; color: #1a202c; margin-bottom: 10px; }
        .price-tag { 
            font-size: 2rem; color: var(--primary); font-weight: 800; 
            margin-bottom: 25px; display: block;
        }
        .description { 
            color: #718096; line-height: 1.8; margin-bottom: 35px; font-size: 1.05rem; 
            padding-bottom: 20px; border-bottom: 1px solid #edf2f7;
        }

        .rent-form {
            background: #f8fafc;
            padding: 30px;
            border-radius: 25px;
            border: 1px solid #edf2f7;
        }

        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; font-weight: 600; margin-bottom: 10px; color: #4a5568; font-size: 0.95rem; }
        .input-group input {
            width: 100%; padding: 14px; border: 2px solid #e2e8f0;
            border-radius: 15px; outline: none; transition: 0.3s;
            font-family: inherit; font-size: 1rem;
        }
        .input-group input:focus { border-color: var(--primary); background: #fff; box-shadow: 0 0 0 4px rgba(46, 178, 146, 0.1); }

        .btn-submit {
            width: 100%; background: linear-gradient(135deg, #2EB292 0%, #1a9c7d 100%);
            color: white !important; border: none; padding: 18px; border-radius: 18px;
            font-weight: 800; font-size: 1.1rem; cursor: pointer;
            transition: 0.3s; box-shadow: 0 10px 20px rgba(46, 178, 146, 0.2);
            display: flex; align-items: center; justify-content: center; gap: 10px;
            margin-bottom: 10px; text-decoration: none;
        }
        .btn-buy-now {
            background: #FF6B6B !important;
            box-shadow: 0 10px 20px rgba(255, 107, 107, 0.2) !important;
        }
        .btn-submit:hover { transform: translateY(-3px); opacity: 0.95; }

        @media (max-width: 992px) { .detail-container { gap: 30px; } }
        @media (max-width: 768px) {
            .detail-container { grid-template-columns: 1fr; padding: 20px; margin: 20px auto; }
            .product-image-box { height: 350px; }
            body { padding-top: 80px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="detail-container">
        <div class="product-image-box">
            <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($product['ten']); ?>" onerror="this.src='../assets/image/no-image.png'">
        </div>

        <div class="product-info">
            <h1><?php echo htmlspecialchars($product['ten']); ?></h1>
            <span class="price-tag"><?php echo number_format($product['gia'], 0, ',', '.'); ?> <small>VND/ngày</small></span>
            
            <div class="description">
                <?php echo nl2br(htmlspecialchars($product['mo_ta'])); ?>
                <div style="margin-top: 20px;">
                    <span class="badge" style="background: rgba(46, 178, 146, 0.1); color: var(--primary); padding: 8px 15px; border-radius: 50px; font-weight: 600;">
                        <i class="fa-solid fa-check-circle"></i> Sẵn sàng: Còn <?php echo $product['so_luong']; ?> thiết bị
                    </span>
                </div>
            </div>

            <form class="rent-form" action="cart.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                
                <div class="input-group">
                    <label><i class="fa-solid fa-layer-group"></i> Số lượng cần thuê:</label>
                    <input type="number" name="so_luong" value="1" min="1" max="<?php echo $product['so_luong']; ?>" required>
                </div>

                <div class="input-group">
                    <label><i class="fa-solid fa-calendar-days"></i> Số ngày muốn thuê:</label>
                    <input type="number" name="so_ngay" value="1" min="1" required>
                </div>

                <button type="submit" name="add_to_cart" class="btn-submit">
                    THÊM VÀO GIỎ THUÊ <i class="fa-solid fa-cart-plus"></i>
                </button>

                <button type="submit" name="buy_now" class="btn-submit btn-buy-now">
                    THUÊ NGAY <i class="fa-solid fa-bolt"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
</body>
</html>