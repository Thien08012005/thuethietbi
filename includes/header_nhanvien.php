<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// 1. FIX LOGOUT: Xử lý đăng xuất trực tiếp bằng PHP
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_unset();
    session_destroy();
    // Xóa cookie để đảm bảo thoát hẳn
    setcookie("user_name", "", time() - 3600, "/");
    setcookie("vai_tro", "", time() - 3600, "/");
    header("Location: ../public/login.php");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);
$name = $_SESSION['ho_ten'] ?? $_COOKIE["user_name"] ?? "Nhân viên";
?>

<link rel="shortcut icon" type="image/x-icon" href="../assets/image/logo.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;600;800&display=swap" rel="stylesheet">

<style>
/* CSS Giữ nguyên phong cách sang trọng của huynh */
.header-nhanvien {
    background-color: #ffffff; padding: 12px 0; position: fixed;
    top: 0; left: 0; width: 100%; z-index: 9999;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05); font-family: 'Lexend', sans-serif;
    border-bottom: 1px solid #f1f1f1;
}
.header-nhanvien .header-container {
    max-width: 100%; margin: 0 auto; display: flex;
    justify-content: space-between; align-items: center; padding: 0 50px;
}
.header-nhanvien .header-logo a {
    font-size: 20px; font-weight: 800; text-decoration: none;
    color: #2c3e50; display: flex; align-items: center; gap: 12px;
}
.header-nhanvien .header-logo span { color: #34C9A5; }
.header-nhanvien .header-logo img { 
    height: 42px; width: 42px; border-radius: 10px; 
    border: 2px solid #34C9A5; object-fit: contain; background: #fff;
}
.header-nhanvien .header-nav ul { list-style: none; display: flex; gap: 10px; margin: 0; padding: 0; }
.header-nhanvien .header-nav ul li a {
    text-decoration: none; color: #636e72; font-weight: 600; font-size: 14px;
    padding: 10px 18px; border-radius: 12px; display: flex; align-items: center; gap: 8px;
}
.header-nhanvien .header-nav ul li a.active { color: #34C9A5; background: rgba(52, 201, 165, 0.12); }
.header-nhanvien .header-user { display: flex; align-items: center; gap: 15px; }
.header-nhanvien .header-user-info {
    display: flex; align-items: center; gap: 10px; background: #f8fafc;
    padding: 8px 16px; border-radius: 12px; border: 1px solid #edf2f7;
    font-weight: 700; font-size: 13px; color: #2c3e50;
}
.header-nhanvien .header-logout {
    color: #ff7675; background: #fff5f5; border: 1px solid #ffebeb;
    padding: 9px 20px; border-radius: 12px; font-weight: 800; cursor: pointer;
    transition: 0.3s;
}
.header-nhanvien .header-logout:hover { background: #ff7675; color: #fff; }

body { padding-top: 85px !important; background-color: #f4f7f6; margin: 0; }
</style>

<header class="header-nhanvien">
    <div class="header-container">
        <div class="header-logo">
            <a href="index.php">
                <img src="../assets/image/logo.png" alt="Logo" onerror="this.src='https://via.placeholder.com/42?text=Log';"> 
                <span>HỆ THỐNG</span> KỸ THUẬT
            </a>
        </div>
        <nav class="header-nav">
            <ul>
                <li><a href="index.php" class="<?= ($current_page=='index.php')?'active':'' ?>"><i class="fas fa-chart-line"></i> Tổng quan</a></li>
                <li><a href="manage_donthue.php" class="<?= ($current_page=='manage_donthue.php')?'active':'' ?>"><i class="fas fa-shopping-cart"></i> Đơn thuê</a></li>
                <li><a href="manage_hopdong.php" class="<?= ($current_page=='manage_hopdong.php')?'active':'' ?>"><i class="fas fa-file-contract"></i> Hợp đồng</a></li>
                <li><a href="manage_khachhang.php" class="<?= ($current_page=='manage_khachhang.php')?'active':'' ?>"><i class="fas fa-user-friends"></i> Khách hàng</a></li>
                <li><a href="thietbi.php" class="<?= ($current_page=='thietbi.php')?'active':'' ?>"><i class="fas fa-tools"></i> Kho thiết bị</a></li>
            </ul>
        </nav>
        <div class="header-user">
            <div class="header-user-info"><i class="fas fa-user-shield"></i> <?= htmlspecialchars($name) ?></div>
            <button onclick="logoutSystem()" class="header-logout"><i class="fas fa-sign-out-alt"></i> Đăng xuất</button>
        </div>
    </div>
</header>

<script>
function logoutSystem(){
    if(confirm('Huynh chắc chắn muốn đăng xuất chứ?')){
        // Gửi lệnh logout trực tiếp cho PHP xử lý ở đầu trang
        window.location.href = "?action=logout"; 
    }
}
</script>