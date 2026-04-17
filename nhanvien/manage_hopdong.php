<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('../includes/db_connect.php');
include('../includes/header_nhanvien.php');

// 1. Lấy từ khóa tìm kiếm và bộ lọc
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";
$filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : "";

// 2. Xây dựng câu lệnh SQL
$sql = "SELECT h.*, n.ho_ten 
        FROM hopdong h
        LEFT JOIN nguoidung n ON h.id_khach_hang = n.id 
        WHERE 1=1";

if ($search !== "") {
    $sql .= " AND (h.ma_hop_dong LIKE '%$search%' OR n.ho_ten LIKE '%$search%')";
}

if ($filter !== "") {
    $sql .= " AND h.trang_thai = '$filter'";
}

$sql .= " ORDER BY h.id DESC";
$result = mysqli_query($conn, $sql);
?>

<style>
    :root { 
        --main-color: #34C9A5; 
        --warning-color: #f1c40f;
        --text-dark: #2c3e50; 
        --bg-light: #f4f7f6; 
    }

    body { background-color: var(--bg-light); font-family: 'Lexend', sans-serif; }

    /* Container tràn màn hình đồng bộ với Index */
    .manage-container { 
        width: 100%; 
        padding: 40px 50px; 
        box-sizing: border-box; 
    }

    /* Header & Thanh tìm kiếm */
    .page-title { font-size: 28px; font-weight: 800; margin-bottom: 30px; display: flex; align-items: center; gap: 12px; }
    
    .search-section {
        background: #fff;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        border: 1px solid #edf2f7;
    }

    .search-box { flex: 1; display: flex; gap: 10px; }
    .search-box input {
        flex: 1;
        padding: 12px 20px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        outline: none;
        transition: 0.3s;
    }
    .search-box input:focus { border-color: var(--main-color); box-shadow: 0 0 0 3px rgba(52, 201, 165, 0.1); }

    .btn-main { background: var(--main-color); color: #fff; border: none; padding: 12px 25px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s; }
    .btn-main:hover { opacity: 0.9; transform: translateY(-2px); }

    /* Bộ lọc Status */
    .filter-group { display: flex; gap: 10px; }
    .filter-btn {
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 700;
        font-size: 14px;
        border: 1px solid #e2e8f0;
        color: #7f8c8d;
        background: #fff;
        transition: 0.3s;
    }
    .filter-btn.active { background: var(--main-color); color: #fff; border-color: var(--main-color); }
    .filter-btn.active.warning { background: var(--warning-color); border-color: var(--warning-color); }

    /* Bảng dữ liệu */
    .table-box {
        background: #fff;
        border-radius: 24px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        border: 1px solid #edf2f7;
    }

    table { width: 100%; border-collapse: collapse; }
    th { background: #f8fafc; padding: 20px; text-align: center; color: #94a3b8; font-size: 13px; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #f1f5f9; }
    td { padding: 20px; text-align: center; border-bottom: 1px solid #f1f5f9; font-size: 15px; color: var(--text-dark); }

    .hd-code { font-weight: 800; color: var(--main-color); }
    .price { font-weight: 800; color: #e74c3c; }

    /* Badge & Button */
    .status-badge { padding: 6px 14px; border-radius: 8px; font-size: 12px; font-weight: 700; }
    .bg-dangthue { background: #fff9db; color: #f08c00; }
    .bg-hoanthanh { background: #ebfbee; color: #2b8a3e; }

    .btn-view {
        background: rgba(52, 201, 165, 0.1);
        color: var(--main-color);
        padding: 8px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 700;
        font-size: 13px;
        transition: 0.3s;
    }
    .btn-view:hover { background: var(--main-color); color: #fff; }
</style>

<div class="manage-container">
    <div class="page-title">
        <i class="fas fa-file-contract" style="color: var(--main-color);"></i> 
        QUẢN LÝ HỢP ĐỒNG THUÊ
    </div>

    <div class="search-section">
        <form action="" method="GET" class="search-box">
            <input type="text" name="search" placeholder="Tìm theo mã hợp đồng hoặc tên khách hàng..." value="<?= htmlspecialchars($search) ?>">
            <?php if($filter): ?> <input type="hidden" name="status" value="<?= $filter ?>"> <?php endif; ?>
            <button type="submit" class="btn-main">Tìm kiếm</button>
            <?php if($search !== ""): ?>
                <a href="manage_hopdong.php" class="filter-btn" style="display: flex; align-items: center;">Xóa bộ lọc</a>
            <?php endif; ?>
        </form>

        <div class="filter-group">
            <a href="manage_hopdong.php?status=DangThue&search=<?= $search ?>" class="filter-btn <?= $filter == 'DangThue' ? 'active warning' : '' ?>">Đang thuê</a>
            <a href="manage_hopdong.php?status=HoanThanh&search=<?= $search ?>" class="filter-btn <?= $filter == 'HoanThanh' ? 'active' : '' ?>">Hoàn thành</a>
            <a href="manage_hopdong.php?search=<?= $search ?>" class="filter-btn <?= $filter == '' ? 'active' : '' ?>">Tất cả</a>
        </div>
    </div>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>Mã Hợp Đồng</th>
                    <th>Khách hàng</th>
                    <th>Ngày tạo</th>
                    <th>Tổng giá trị</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td class="hd-code"><?= !empty($row['ma_hop_dong']) ? $row['ma_hop_dong'] : 'HĐ-'.sprintf("%04d", $row['id']) ?></td>
                        <td style="font-weight: 600;"><?= htmlspecialchars($row['ho_ten'] ?? 'Khách lẻ') ?></td>
                        <td><i class="far fa-calendar-alt me-1"></i> <?= date('d/m/Y', strtotime($row['ngay_tao'])) ?></td>
                        <td class="price"><?= number_format($row['tong_tien'], 0, '', '.') ?>₫</td>
                        <td>
                            <?php if($row['trang_thai'] == 'DangThue'): ?>
                                <span class="status-badge bg-dangthue">Đang thuê</span>
                            <?php else: ?>
                                <span class="status-badge bg-hoanthanh">Hoàn thành</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="chitiet_hopdong.php?id=<?= $row['id'] ?>" class="btn-view">
                                <i class="fas fa-eye me-1"></i> Chi tiết
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="padding: 100px 0; color: #94a3b8;">
                            <i class="fas fa-folder-open fa-3x mb-3" style="display:block; opacity: 0.3;"></i>
                            Không tìm thấy hợp đồng nào phù hợp.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('../includes/footer.php'); ?>