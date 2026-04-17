<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// 1. XỬ LÝ ĐĂNG XUẤT
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_unset();
    session_destroy();
    if (isset($_COOKIE['vai_tro'])) {
        setcookie('vai_tro', '', time() - 3600, '/');
    }
    header("Location: ../public/login.php");
    exit();
}

// 2. KIỂM TRA QUYỀN
$role = strtolower(trim($_SESSION['vai_tro'] ?? $_COOKIE['vai_tro'] ?? ""));
if ($role !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}

// 3. LẤY TÊN ADMIN (Thêm dòng này)
$ten_admin = $_SESSION['ho_ten'] ?? $_SESSION['username'] ?? "Admin";

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --side-bg: #1c1c1e; --item-active: #323234; --accent: #0a84ff; }
        body { background-color: #f5f5f7; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        #sidebar { width: 260px; height: 100vh; background: var(--side-bg); position: fixed; left: 0; top: 0; z-index: 1050; padding: 20px 10px; }
        .nav-title { color: #8e8e93; font-size: 11px; font-weight: 700; padding: 10px 15px; text-transform: uppercase; letter-spacing: 1px; }
        .nav-item-custom { display: flex; align-items: center; padding: 12px 15px; color: #ffffff; text-decoration: none; border-radius: 10px; margin-bottom: 4px; transition: 0.2s; font-size: 14px; font-weight: 500; }
        .nav-item-custom:hover { background: var(--item-active); color: #fff; }
        .nav-item-custom.active { background: var(--accent); color: #fff; }
        .nav-item-custom i { width: 28px; font-size: 16px; opacity: 0.9; }
        #content { margin-left: 260px; padding: 30px; min-height: 100vh; }
        
        /* CSS cho phần hiển thị tên */
        .admin-profile { padding: 15px; border-bottom: 1px solid #333; margin-bottom: 15px; }
        .admin-profile small { color: #8e8e93; font-size: 10px; display: block; }
        .admin-profile span { color: #fff; font-size: 14px; font-weight: 600; }
    </style>
</head>
<body>

<nav id="sidebar">
    <div class="px-3 mb-2 mt-2">
        <h5 class="text-white fw-bold mb-0 text-uppercase">
            <i class="fas fa-microchip text-primary me-2"></i>THUÊ THIẾT BỊ
        </h5>
    </div>

    <div class="admin-profile">
        <small>ĐANG ĐĂNG NHẬP:</small>
        <span><i class="fas fa-circle text-success me-1" style="font-size: 8px;"></i> <?= htmlspecialchars($ten_admin) ?></span>
    </div>

    <div class="nav-title">Menu chính</div>
    <a href="index.php" class="nav-item-custom <?= $current_page=='index.php'?'active':'' ?>">
        <i class="fas fa-chart-pie"></i> Tổng quan
    </a>

    <div class="nav-title">Quản lý kho</div>
    <a href="manage_thietbi.php" class="nav-item-custom <?= $current_page=='manage_thietbi.php'?'active':'' ?>">
        <i class="fas fa-laptop-code"></i> Danh sách thiết bị
    </a>
    <a href="add_thietbi.php" class="nav-item-custom <?= $current_page=='add_thietbi.php'?'active':'' ?>">
        <i class="fas fa-plus-square"></i> Thêm thiết bị mới
    </a>

    <div class="nav-title">Hệ thống</div>
    <a href="manage_user.php" class="nav-item-custom <?= $current_page=='manage_user.php'?'active':'' ?>">
        <i class="fas fa-user-friends"></i> Danh sách người dùng
    </a>
    <a href="add_nguoidung.php" class="nav-item-custom <?= $current_page=='add_nguoidung.php'?'active':'' ?>">
        <i class="fas fa-user-plus"></i> Thêm người dùng
    </a>

    <div style="position: absolute; bottom: 20px; width: calc(100% - 20px);">
        <a href="?action=logout" class="nav-item-custom text-danger">
            <i class="fas fa-power-off"></i> Đăng xuất
        </a>
    </div>
</nav>

<div id="content">