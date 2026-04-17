<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
$current_page = basename($_SERVER['PHP_SELF']);

// SỬA LỖI ĐĂNG XUẤT: Chỉ lấy tên từ Session. 
// Khi logout.php hủy Session, $name sẽ rỗng và nút Đăng nhập sẽ hiện ra ngay.
$name = isset($_SESSION["user_name"]) ? $_SESSION["user_name"] : "";
$vai_tro = isset($_SESSION["vai_tro"]) ? $_SESSION["vai_tro"] : "";

$canAccessAdmin = ($vai_tro == 'Admin' || $vai_tro == 'NhanVien');
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root { --main-color: #2EB292; --dark-blue: #2c3e50; }
    
    body { padding-top: 80px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

    .header {
        background: #fff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        position: fixed; top: 0; left: 0; width: 100%; z-index: 1000;
        padding: 15px 0;
    }

    .logo a {
        font-size: 22px; font-weight: bold; color: var(--main-color);
        text-decoration: none; display: flex; align-items: center; gap: 10px;
    }
    .logo img { height: 45px; object-fit: contain; }

    .nav-custom ul { list-style: none; margin: 0; padding: 0; display: flex; gap: 25px; align-items: center; }
    .nav-custom ul li a {
        text-decoration: none; color: #555; font-weight: 500;
        transition: 0.3s; position: relative;
    }
    .nav-custom ul li a:hover, .nav-custom ul li a.active { color: var(--main-color); }
    .nav-custom ul li a.active::after {
        content: ''; position: absolute; bottom: -5px; left: 0;
        width: 100%; height: 2px; background: var(--main-color);
    }

    /* User Dropdown */
    .user-dropdown { position: relative; }
    .user-name {
        background: #f0fdfa; color: var(--main-color);
        padding: 8px 15px; border-radius: 20px; cursor: pointer; font-weight: 600;
        display: flex; align-items: center; gap: 8px;
    }
    
    .status-online {
        height: 10px; width: 10px; background-color: #2ecc71;
        border-radius: 50%; display: inline-block;
        box-shadow: 0 0 8px #2ecc71;
        animation: pulse-dot 2s infinite;
    }
    @keyframes pulse-dot {
        0% { transform: scale(0.9); opacity: 1; }
        50% { transform: scale(1.2); opacity: 0.7; }
        100% { transform: scale(0.9); opacity: 1; }
    }

    .user-menu {
        position: absolute; top: 125%; right: 0; background: white;
        min-width: 200px; border-radius: 8px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        display: none; overflow: hidden; z-index: 1001;
    }
    .user-menu a {
        display: block; padding: 12px 20px; color: #333; text-decoration: none; transition: 0.2s;
        font-size: 14px;
    }
    .user-menu a:hover { background: #f8f9fa; color: var(--main-color); }

    .menu-toggle { display: none; font-size: 24px; cursor: pointer; color: var(--dark-blue); }
    
    @media (max-width: 992px) {
        .nav-custom { display: none; }
        .menu-toggle { display: block; }
    }
</style>

<header class="header">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="logo">
            <a href="index.php">
                <img src="../assets/image/logo.png" alt="Logo" onerror="this.src='https://via.placeholder.com/45?text=TB'">
                <span>Thuê Thiết Bị</span>
            </a>
        </div>

        <div class="menu-toggle"><i class="fa-solid fa-bars"></i></div>

        <nav class="nav-custom">
            <ul>
                <li><a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Trang chủ</a></li>
                <li><a href="thietbi.php" class="<?= $current_page == 'thietbi.php' ? 'active' : '' ?>">Sản phẩm</a></li>
                <li>
                    <a href="cart.php" class="<?= $current_page == 'cart.php' ? 'active' : '' ?>">
                        <i class="fa-solid fa-cart-shopping"></i> Giỏ thuê
                    </a>
                </li>

                <?php if (!empty($name)): ?>
                    <li><a href="donhang.php" class="<?= $current_page == 'donhang.php' ? 'active' : '' ?>">Đơn của tôi</a></li>
                <?php endif; ?>

                <li><a href="contact.php" class="<?= $current_page == 'contact.php' ? 'active' : '' ?>">Liên hệ</a></li>

                <?php if (!empty($name)) { ?>
                    <li class="user-dropdown">
                        <div class="user-name" id="userToggle">
                            <span class="status-online"></span>
                            <i class="fa-solid fa-circle-user"></i> <?= htmlspecialchars($name) ?>
                        </div>
                        <div class="user-menu" id="userMenu">
                            <a href="donhang.php"><i class="fa-solid fa-clock-history me-2"></i> Lịch sử thuê</a>
                            <?php if ($canAccessAdmin) { ?>
                                <a href="../admin/index.php" class="text-danger fw-bold"><i class="fa-solid fa-user-shield me-2"></i> Quản trị</a>
                            <?php } ?>
                            <a href="logout.php" onclick="return confirm('Bạn có chắc chắn muốn đăng xuất?')">
                                <i class="fa-solid fa-sign-out-alt me-2"></i> Đăng xuất
                            </a>
                        </div>
                    </li>
                <?php } else { ?>
                    <li><a href="login.php" class="btn btn-outline-success rounded-pill px-4">Đăng nhập</a></li>
                <?php } ?>
            </ul>
        </nav>
    </div>
</header>

<script>
    const userToggle = document.getElementById('userToggle');
    const userMenu = document.getElementById('userMenu');

    if (userToggle) {
        userToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            const isVisible = userMenu.style.display === 'block';
            userMenu.style.display = isVisible ? 'none' : 'block';
        });
    }

    window.addEventListener('click', function() {
        if (userMenu) userMenu.style.display = 'none';
    });
</script>