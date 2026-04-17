<?php
include('../includes/db_connect.php');
include('../includes/header.php');

// Truy vấn lấy dữ liệu từ bảng sanphamthue (viết thường theo database của huynh)
// Lấy các cột: id, ten, mo_ta, gia, image, so_luong
$query = "SELECT id, ten, mo_ta, gia, image, so_luong FROM sanphamthue";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sản Phẩm - Thuê Thiết Bị</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <style>
        :root {
            --primary-grad: linear-gradient(135deg, #2EB292 0%, #1a9c7d 100%);
            --bg: #f0f7f6;
            --white: #ffffff;
            --dark: #121921;
            --shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        body { 
            background-color: var(--bg); 
            font-family: 'Lexend', sans-serif; 
            padding-top: 100px; /* Tránh bị header đè */
        }

        /* --- Tựa đề trang --- */
        .page-title {
            font-weight: 900;
            font-size: 3rem;
            color: var(--dark);
            margin-bottom: 10px;
        }
        .page-title span {
            background: var(--primary-grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* --- Card Sản Phẩm Luxury --- */
        .product-card {
            background: var(--white);
            border-radius: 24px;
            padding: 15px;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(255,255,255,0.8);
            box-shadow: var(--shadow);
        }

        .product-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(46, 178, 146, 0.15);
        }

        .img-box {
            width: 100%;
            height: 200px;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 20px;
            background: #eee;
        }

        .img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .product-card:hover .img-box img {
            transform: scale(1.1);
        }

        .content-box {
            padding: 10px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-name {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 8px;
            min-height: 3rem; /* Đảm bảo các card đều nhau */
        }

        .stock-badge {
            font-size: 0.8rem;
            color: #718096;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .price-tag {
            font-size: 1.5rem;
            font-weight: 900;
            color: #2EB292;
            margin-bottom: 20px;
        }

        /* --- Nút bấm --- */
        .btn-group-custom {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: auto;
        }

        .btn-custom {
            padding: 12px;
            border-radius: 15px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-outline {
            background: #f8fafc;
            color: var(--dark);
            border: 1px solid #e2e8f0;
        }

        .btn-outline:hover {
            background: #edf2f7;
            color: #2EB292;
        }

        .btn-solid {
            background: var(--primary-grad);
            color: white !important;
            box-shadow: 0 8px 15px rgba(46, 178, 146, 0.2);
        }

        .btn-solid:hover {
            opacity: 0.9;
            transform: scale(1.02);
        }
    </style>
</head>
<body>

<div class="container pb-5">
    <div class="text-center mb-5">
        <h1 class="page-title">Danh Mục <span>Thiết Bị</span></h1>
        <p class="text-muted">Hệ thống thiết bị sự kiện chuyên nghiệp, hiện đại hàng đầu.</p>
    </div>

    <div class="row g-4">
        <?php 
        // Kiểm tra nếu bảng có dữ liệu
        if ($result && mysqli_num_rows($result) > 0): 
            while ($row = mysqli_fetch_assoc($result)): 
        ?>
            <div class="col-lg-3 col-md-6">
                <div class="product-card">
                    <div class="img-box">
                        <img src="../assets/image/<?= htmlspecialchars($row['image']) ?>" 
                             onerror="this.src='https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=500'" 
                             alt="<?= htmlspecialchars($row['ten']) ?>">
                    </div>
                    
                    <div class="content-box">
                        <h3 class="product-name"><?= htmlspecialchars($row['ten']) ?></h3>
                        
                        <div class="stock-badge">
                            <i class="fa-solid fa-boxes-stacked"></i> 
                            Còn lại: <?= (int)$row['so_luong'] ?> thiết bị
                        </div>

                        <div class="price-tag">
                            <?= number_format($row['gia'], 0, ',', '.') ?> ₫
                            <small style="font-size: 0.8rem; color: #a0aec0; font-weight: 400;">/ngày</small>
                        </div>

                        <div class="btn-group-custom">
                            <a href="chitiet_thietbi.php?id=<?= $row['id'] ?>" class="btn-custom btn-outline">
                                <i class="fa-solid fa-eye me-2"></i>Chi tiết
                            </a>
                            <a href="checkout.php?id=<?= $row['id'] ?>" class="btn-custom btn-solid">
                                <i class="fa-solid fa-cart-shopping me-2"></i>Thuê ngay
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php 
            endwhile; 
        else: 
        ?>
            <div class="col-12 text-center py-5">
                <div style="background: white; padding: 50px; border-radius: 30px; box-shadow: var(--shadow);">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="100" class="mb-4 opacity-50">
                    <h4 class="text-muted">Chưa có thiết bị nào trong danh sách!</h4>
                    <p>Huynh hãy kiểm tra lại bảng <b>sanphamthue</b> trong database nhé.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
</body>
</html>