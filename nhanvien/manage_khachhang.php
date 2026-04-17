<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('../includes/db_connect.php');

/** * 🔐 1. KIỂM TRA QUYỀN TRUY CẬP
 * Đã sửa strtolower để khớp với session 'nhanvien' hoặc 'NhanVien'
 */
$vaitro_check = strtolower(trim($_SESSION['vai_tro'] ?? $_COOKIE['vai_tro'] ?? ''));
if ($vaitro_check !== 'nhanvien' && $vaitro_check !== 'admin') {
    header("Location: ../index.php?error=access_denied");
    exit();
}

include('../includes/header_nhanvien.php');

// 🔍 2. XỬ LÝ TÌM KIẾM
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : "";

$sql = "SELECT * FROM nguoidung WHERE vai_tro = 'KhachHang'";
if ($keyword != "") {
    $sql .= " AND (ho_ten LIKE '%$keyword%' 
                OR email LIKE '%$keyword%' 
                OR sdt LIKE '%$keyword%')";
}
$sql .= " ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hệ Thống - Quản Lý Khách Hàng</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { 
            --main-color: #34C9A5; 
            --text-dark: #1e293b; 
            --bg-light: #f8fafc; 
            --danger: #ff7675;
        }

        body { 
            background-color: var(--bg-light); 
            font-family: 'Lexend', sans-serif; 
            margin: 0;
            color: var(--text-dark);
            /* ✅ CHỐNG DÍNH MENU TRẮNG */
            padding-top: 100px !important; 
        }

        .manage-wrapper { 
            width: 100%; 
            padding: 20px 50px 50px 50px; 
            box-sizing: border-box; 
        }

        /* TIÊU ĐỀ TRANG */
        .page-header { margin-bottom: 30px; }
        .btn-back { 
            text-decoration: none; 
            color: #64748b; 
            font-weight: 600; 
            display: inline-flex; 
            align-items: center; 
            gap: 8px;
            margin-bottom: 15px;
            transition: 0.3s;
            font-size: 14px;
        }
        .btn-back:hover { color: var(--main-color); transform: translateX(-5px); }
        
        .page-header h1 { 
            font-size: 32px; 
            font-weight: 800; 
            margin: 0;
            display: flex;
            align-items: center;
            gap: 15px;
            letter-spacing: -1px;
        }
        .page-header h1 i { color: var(--main-color); }

        /* THANH TÌM KIẾM */
        .search-card {
            background: #fff;
            padding: 30px;
            border-radius: 25px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.02);
            margin-bottom: 30px;
            border: 1px solid #f1f5f9;
        }
        .search-form {
            display: grid;
            grid-template-columns: 1fr auto auto; 
            gap: 15px;
        }
        .search-form input {
            padding: 15px 25px;
            border-radius: 15px;
            border: 1px solid #e2e8f0;
            font-size: 15px;
            outline: none;
            transition: 0.3s;
            background: #f8fafc;
        }
        .search-form input:focus { border-color: var(--main-color); background: #fff; }

        .btn-search { background: var(--main-color); color: white; border: none; padding: 0 35px; border-radius: 15px; font-weight: 700; cursor: pointer; transition: 0.3s; }
        .btn-clear { background: #fff; color: #64748b; border: 1px solid #e2e8f0; padding: 12px 25px; border-radius: 15px; font-weight: 700; text-decoration: none; display: flex; align-items: center; }

        /* BẢNG DỮ LIỆU FULL WIDTH */
        .table-box {
            background: #fff;
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.02);
            border: 1px solid #f1f5f9;
        }
        table { width: 100%; border-collapse: collapse; }
        th { 
            background: #f8fafc; 
            padding: 20px; 
            text-align: left; 
            color: #94a3b8; 
            font-size: 12px; 
            text-transform: uppercase; 
            letter-spacing: 0.15em; 
            font-weight: 800;
        }
        td { padding: 25px 20px; border-bottom: 1px solid #f8fafc; font-size: 15px; vertical-align: middle; }

        .user-name { font-weight: 800; color: var(--text-dark); font-size: 16px; }
        .user-info { font-size: 13px; color: #94a3b8; }

        /* NÚT HÀNH ĐỘNG */
        .action-group { display: flex; gap: 12px; }
        .btn-action { 
            padding: 12px 20px; 
            border-radius: 12px; 
            font-weight: 700; 
            text-decoration: none; 
            font-size: 13px; 
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-history { background: #f0fdfa; color: var(--main-color); }
        .btn-del { background: #fff1f2; color: #e11d48; }
        .btn-history:hover { background: var(--main-color); color: #fff; }
        .btn-del:hover { background: #e11d48; color: #fff; }

        .empty-state { text-align: center; padding: 100px 0; color: #94a3b8; }
    </style>
</head>
<body>

<div class="manage-wrapper">
    <div class="page-header">
        <a href="index.php" class="btn-back"><i class="fas fa-chevron-left"></i> Quay lại Dashboard</a>
        <h1><i class="fas fa-user-friends"></i> QUẢN LÝ KHÁCH HÀNG</h1>
    </div>

    <div class="search-card">
        <form method="get" class="search-form">
            <input type="text" name="keyword" placeholder="Nhập tên khách hàng, email hoặc SĐT..." value="<?php echo htmlspecialchars($keyword); ?>">
            <button type="submit" class="btn-search">Tìm kiếm</button>
            <?php if($keyword != ""): ?>
                <a href="manage_khachhang.php" class="btn-clear">Xóa lọc</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Khách hàng</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th style="width: 300px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result && mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td style="color: #cbd5e0; font-weight: 800;">#<?php echo $row['id']; ?></td>
                        <td>
                            <div class="user-name"><?php echo htmlspecialchars($row['ho_ten']); ?></div>
                            <div class="user-info">Thành viên hệ thống</div>
                        </td>
                        <td class="text-muted"><?php echo htmlspecialchars($row['email']); ?></td>
                        <td style="font-weight: 700; color: #64748b;">
                            <?php echo htmlspecialchars($row['sdt'] ?? $row['so_dien_thoai'] ?? 'Chưa cập nhật'); ?>
                        </td>
                        <td>
                            <div class="action-group">
                                <a href="lichsu_khachhang.php?id=<?php echo $row['id']; ?>" class="btn-action btn-history">
                                    <i class="fas fa-history"></i> Lịch sử
                                </a>
                                <a href="delete_khachhang.php?id=<?php echo $row['id']; ?>" class="btn-action btn-del" onclick="return confirm('Xóa khách hàng này?')">
                                    <i class="far fa-trash-alt"></i> Xóa
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="empty-state">
                            <i class="fas fa-users-slash" style="font-size: 40px; opacity: 0.2;"></i><br>
                            Không tìm thấy khách hàng nào.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
</body>
</html>