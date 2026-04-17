<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('../includes/db_connect.php');

// Truy vấn lấy sản phẩm (Giữ nguyên cấu trúc của huynh)
$querysp = "SELECT id, ten, mo_ta, gia, image FROM sanphamthue LIMIT 4";
$resultSP = mysqli_query($conn, $querysp);
$isloggedin = isset($_COOKIE['user_id']);

include('../includes/header.php');
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thuê Thiết Bị - Nâng Tầm Sự Kiện</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <style>
        :root {
            --primary-grad: linear-gradient(135deg, #2EB292 0%, #1a9c7d 100%);
            --secondary-grad: linear-gradient(135deg, #FF6B6B 0%, #ee5253 100%);
            --dark: #0f172a;
            --text-muted: #64748b;
            --bg: #f8fafc;
            --white: #ffffff;
            --card-radius: 24px;
        }

        body { 
            background-color: var(--bg); 
            color: var(--dark); 
            font-family: 'Lexend', sans-serif; 
            overflow-x: hidden;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        /* --- HERO SECTION --- */
        .hero-luxury {
            padding: 160px 0 100px 0;
            background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.6)), 
                        url('https://images.unsplash.com/photo-1470225620780-dba8ba36b745?q=80&w=2000&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            text-align: center;
            margin-top: -85px; 
            clip-path: ellipse(150% 100% at 50% 0%);
        }
        
        .hero-luxury h1 {
            font-size: clamp(2.5rem, 6vw, 4rem);
            font-weight: 900;
            color: #ffffff;
            margin-bottom: 25px;
            line-height: 1.2;
        }
        
        .hero-luxury h1 span {
            background: linear-gradient(135deg, #4ade80 0%, #2EB292 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-description {
            color: #e2e8f0;
            font-size: 1.1rem;
            margin-bottom: 40px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        section { padding: 80px 0; }

        .section-header { margin-bottom: 60px; text-align: center; } 
        .section-header h2 { font-size: 2.5rem; font-weight: 800; color: var(--dark); position: relative; }
        .section-header h2::after {
            content: ''; width: 80px; height: 6px; background: #2EB292; 
            position: absolute; bottom: -15px; left: 50%; transform: translateX(-50%); border-radius: 10px;
        }

        /* --- CARD STYLE --- */
        .card-neumorphic {
            background: var(--white);
            border-radius: var(--card-radius);
            padding: 15px;
            border: 1px solid rgba(226, 232, 240, 0.7);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            position: relative;
            z-index: 1;
            margin-bottom: 20px;
        }

        .card-neumorphic:hover {
            transform: scale(1.05) translateY(-15px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.12);
            z-index: 10;
        }

        .img-container {
            width: 100%;
            height: 220px;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            margin-bottom: 20px;
        }
        .img-container img { width: 100%; height: 100%; object-fit: cover; }

        /* --- BADGE STATUS (Dành cho phần nổi bật) --- */
        .badge-status {
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 5;
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 800;
            color: #fff;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .badge-hot { background: var(--secondary-grad); }
        .badge-popular { background: var(--primary-grad); }

        .card-body-content h3 { font-size: 1.4rem; font-weight: 800; margin-bottom: 12px; color: var(--dark); }
        .card-body-content h4 { font-size: 1.1rem; font-weight: 700; }
        .card-body-content p { color: var(--text-muted); font-size: 0.95rem; margin-bottom: 20px; line-height: 1.6; }

        .btn-premier {
            background: var(--primary-grad); 
            color: var(--white) !important;
            padding: 15px 30px; 
            border-radius: 16px; 
            font-weight: 700;
            text-decoration: none; 
            display: inline-flex; 
            align-items: center; 
            gap: 10px;
            transition: 0.3s ease;
            border: none;
            box-shadow: 0 10px 20px rgba(46, 178, 146, 0.2);
        }

        .btn-view-all {
            background: #fff; color: #2EB292; padding: 12px; border-radius: 14px;
            font-weight: 700; text-decoration: none; border: 2px solid #2EB292;
            transition: 0.3s; display: block; width: 100%;
        }
        .btn-view-all:hover { background: #2EB292; color: #fff; }

        .price-tag { 
            font-size: 1.6rem; 
            font-weight: 900; 
            color: #2EB292; 
            margin: 15px 0; 
        }
    </style>
</head>
<body>

<section class="hero-luxury">
    <div class="container">
        <div class="hero-content">
            <h1>Nâng Tầm Sự Kiện<br>Với <span>Thiết Bị Đẳng Cấp</span></h1>
            <p class="hero-description">Chúng tôi cung cấp giải pháp âm thanh, ánh sáng và trình chiếu chuyên nghiệp tiêu chuẩn quốc tế cho mọi sự kiện của huynh rứa!</p>
            <a href="#featured" class="btn-premier">Bắt Đầu Trải Nghiệm <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section id="featured">
    <div class="container">
        <div class="section-header">
            <h2>Thiết Bị Nổi Bật</h2>
        </div>
        
        <div class="row g-4">
            <?php
            $mock_data = [
                ['ten' => 'Hệ Thống Loa Array', 'desc' => 'Dàn loa RCF công suất cực lớn, mang đến âm thanh bùng nổ cho không gian ngoài trời.', 'img' => '../assets/image/loa.jpg', 'type' => 'hot'],
                ['ten' => 'Bàn Ghế Luxury', 'desc' => 'Bộ sưu tập bàn ghế Banquet tiêu chuẩn 5 sao, tinh tế trong từng đường nét.', 'img' => '../assets/image/ban-ghe.jpg', 'type' => 'popular'],
                ['ten' => 'Màn Hình LED P2.5', 'desc' => 'Giải pháp hiển thị 4K siêu sắc nét, tần số quét cao, phù hợp hội nghị cấp cao.', 'img' => '../assets/image/led.jpg', 'type' => 'hot']
            ];

            foreach ($mock_data as $item): ?>
            <div class="col-md-4">
                <div class="card-neumorphic">
                    <div class="img-container">
                        <?php if ($item['type'] == 'hot'): ?>
                            <span class="badge-status badge-hot">Bán chạy</span>
                        <?php else: ?>
                            <span class="badge-status badge-popular">Phổ biến</span>
                        <?php endif; ?>
                        
                        <img src="<?= $item['img'] ?>" onerror="this.src='https://images.unsplash.com/photo-1594122230689-45899d9e6f69?w=500'">
                    </div>
                    <div class="card-body-content">
                        <h3><?= $item['ten'] ?></h3>
                        <p><?= $item['desc'] ?></p>
                        <a href="thietbi.php" class="btn-premier w-100 justify-content-center">Thuê Ngay</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section style="background-color: #fff;">
    <div class="container">
        <div class="section-header">
            <h2>Kho Hàng Hiện Có</h2>
        </div>

        <div class="row g-4">
            <?php if ($resultSP && mysqli_num_rows($resultSP) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($resultSP)): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="card-neumorphic">
                        <div class="img-container" style="height: 180px;">
                            <img src="../assets/image/<?= $row['image'] ?>" onerror="this.src='https://via.placeholder.com/400x300?text=San+Pham'">
                        </div>
                        <div class="card-body-content">
                            <h4 class="fw-bold mb-2"><?= htmlspecialchars($row['ten']) ?></h4>
                            <div class="price-tag"><?= number_format($row['gia'],0,',','.') ?> ₫</div>
                            <a href="chitiet_thietbi.php?id=<?= $row['id'] ?>" class="btn-view-all text-center">Chi Tiết</a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
                
                <div class="col-12 text-center mt-5">
                    <a href="thietbi.php" class="btn-premier">
                        Xem Tất Cả Sản Phẩm <i class="fa-solid fa-circle-arrow-right"></i>
                    </a>
                </div>

            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Đang cập nhật kho hàng...</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include('../includes/footer.php'); ?>
</body>
</html>