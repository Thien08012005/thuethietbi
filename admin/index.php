<?php
ob_start();
session_start();
include "../includes/db_connect.php";

/**
 * 🔐 BẢO MẬT: KIỂM TRA QUYỀN ADMIN
 */
$session_role = $_SESSION['vai_tro'] ?? $_COOKIE['vai_tro'] ?? "";
$vai_tro_chuan = strtolower(trim($session_role));

if ($vai_tro_chuan !== 'admin') {
    header("Location: ../public/login.php?error=access_denied");
    exit();
}

include "../includes/admin_header.php"; 

// --- 1. TRUY VẤN DỮ LIỆU THỐNG KÊ ---
$totalRentals = $conn->query("SELECT COUNT(*) as count FROM donthue")->fetch_assoc()['count'] ?? 0;
$totalDevices = $conn->query("SELECT COUNT(*) as count FROM thietbi")->fetch_assoc()['count'] ?? 0;
$totalCustomers = $conn->query("SELECT COUNT(*) as count FROM nguoidung WHERE LOWER(vai_tro) NOT IN ('admin', 'nhanvien')")->fetch_assoc()['count'] ?? 0;

$res_month = $conn->query("SELECT SUM(tongTien) AS revenue_month FROM donthue WHERE MONTH(ngayThue) = MONTH(NOW()) AND YEAR(ngayThue) = YEAR(NOW()) AND trang_thai != 'Đã hủy'");
$revenue_month = $res_month->fetch_assoc()['revenue_month'] ?? 0;

// --- 2. DỮ LIỆU BIỂU ĐỒ DOANH THU ---
$query_revenue = "SELECT DATE_FORMAT(ngayThue, '%m/%Y') AS month_label, SUM(tongTien) AS monthly_revenue 
                  FROM donthue WHERE ngayThue >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH) 
                  AND trang_thai != 'Đã hủy' GROUP BY month_label ORDER BY MIN(ngayThue) ASC";
$result_revenue = $conn->query($query_revenue);
$months_labels = []; $revenue_values = [];
while ($row = $result_revenue->fetch_assoc()) {
    $months_labels[] = $row['month_label'];
    $revenue_values[] = (float) $row['monthly_revenue'];
}

// --- 3. TRẠNG THÁI KHO ---
$totalDevicesAvailable = $conn->query("SELECT COUNT(*) as count FROM thietbi WHERE tinh_trang LIKE '%Co san%' OR tinh_trang LIKE '%Sẵn%'")->fetch_assoc()['count'] ?? 0;
$totalDevicesRented = $conn->query("SELECT COUNT(*) as count FROM thietbi WHERE tinh_trang LIKE '%Dang cho thue%' OR tinh_trang LIKE '%Đang%'")->fetch_assoc()['count'] ?? 0;

// --- 4. ĐƠN HÀNG MỚI NHẤT ---
$recent_rentals = $conn->query("SELECT dt.*, tb.ten_thietbi, nd.ho_ten as ten_khach_hang 
                                FROM donthue dt LEFT JOIN thietbi tb ON dt.thietbi_id = tb.id 
                                LEFT JOIN nguoidung nd ON dt.maNguoiDung = nd.id 
                                ORDER BY dt.id DESC LIMIT 6");
?>

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        --success-gradient: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        --info-gradient: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
        --warning-gradient: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);
        --surface: #ffffff;
        --bg-body: #f8f9fc;
    }

    body { background-color: var(--bg-body); font-family: 'Inter', sans-serif; }

    /* Glassmorphism Stat Cards */
    .stat-card {
        border-radius: 20px;
        border: none;
        padding: 1.5rem;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .stat-card:hover { transform: scale(1.03); }
    .stat-card .icon-box {
        width: 50px; height: 50px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(5px);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; margin-bottom: 1rem;
    }
    .stat-card .bg-decoration {
        position: absolute; right: -20px; bottom: -20px;
        font-size: 8rem; opacity: 0.1; transform: rotate(-15deg);
    }

    /* Card Customization */
    .card-panel {
        background: var(--surface);
        border-radius: 24px;
        border: none;
        padding: 1.8rem;
        box-shadow: 0 4px 24px rgba(62, 73, 84, 0.05);
        height: 100%;
    }

    /* Table Styling */
    .table-modern thead th {
        background: #f1f4f9;
        border: none;
        color: #4e5e7a;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        padding: 15px;
        letter-spacing: 0.5px;
    }
    .table-modern tbody td {
        padding: 18px 15px;
        border-bottom: 1px solid #f1f4f9;
        color: #2c3e50;
        font-weight: 500;
    }
    .table-modern tr:last-child td { border-bottom: none; }
    
    .status-badge {
        padding: 8px 14px;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 700;
    }

    /* Scrollbar */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-thumb { background: #d1d9e6; border-radius: 10px; }
</style>

<div class="container-fluid py-4 px-md-4">
    <div class="row mb-5">
        <div class="col-lg-8">
            <h2 class="fw-black text-dark mb-1" style="letter-spacing: -1px;">Hệ Thống Quản Trị</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none fw-bold">Admin</a></li>
                    <li class="breadcrumb-item active">Bảng điều khiển</li>
                </ol>
            </nav>
        </div>
        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
            <button class="btn btn-white bg-white shadow-sm rounded-pill px-4 fw-bold me-2">
                <i class="fas fa-calendar-alt text-primary me-2"></i> <?= date('d/m/Y') ?>
            </button>
            <a href="export_excel.php" class="btn btn-dark shadow-sm rounded-pill px-4 fw-bold">
                <i class="fas fa-file-export me-2"></i> Báo cáo
            </a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="stat-card" style="background: var(--primary-gradient);">
                <div class="icon-box"><i class="fas fa-shopping-basket"></i></div>
                <div class="small fw-bold opacity-75">TỔNG ĐƠN THUÊ</div>
                <h3 class="fw-black mt-1 mb-0"><?= number_format($totalRentals) ?></h3>
                <i class="fas fa-shopping-basket bg-decoration"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: var(--success-gradient);">
                <div class="icon-box"><i class="fas fa-coins"></i></div>
                <div class="small fw-bold opacity-75">DOANH THU THÁNG</div>
                <h3 class="fw-black mt-1 mb-0"><?= number_format($revenue_month) ?>₫</h3>
                <i class="fas fa-coins bg-decoration"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: var(--info-gradient);">
                <div class="icon-box"><i class="fas fa-microchip"></i></div>
                <div class="small fw-bold opacity-75">KHO THIẾT BỊ</div>
                <h3 class="fw-black mt-1 mb-0"><?= number_format($totalDevices) ?></h3>
                <i class="fas fa-microchip bg-decoration"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: var(--warning-gradient);">
                <div class="icon-box"><i class="fas fa-user-check"></i></div>
                <div class="small fw-bold opacity-75">KHÁCH HÀNG</div>
                <h3 class="fw-black mt-1 mb-0"><?= number_format($totalCustomers) ?></h3>
                <i class="fas fa-user-check bg-decoration"></i>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="card-panel">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-black m-0">Biểu đồ tăng trưởng</h5>
                    <span class="badge bg-primary-subtle text-primary fw-bold">6 Tháng Gần Nhất</span>
                </div>
                <div style="height: 350px;"><canvas id="revenueChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card-panel">
                <h5 class="fw-black mb-4">Trạng thái kho hàng</h5>
                <div style="height: 250px;"><canvas id="categoryChart"></canvas></div>
                <div class="row g-3 mt-4">
                    <div class="col-6">
                        <div class="p-3 rounded-4 bg-success bg-opacity-10 text-center">
                            <div class="small fw-bold text-success mb-1">Sẵn sàng</div>
                            <h4 class="fw-black text-success m-0"><?= $totalDevicesAvailable ?></h4>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-4 bg-danger bg-opacity-10 text-center">
                            <div class="small fw-bold text-danger mb-1">Đang thuê</div>
                            <h4 class="fw-black text-danger m-0"><?= $totalDevicesRented ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-panel">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-black m-0">Hoạt động thuê gần đây</h5>
            <a href="manage_donthue.php" class="btn btn-light btn-sm fw-bold rounded-pill px-3">Xem tất cả</a>
        </div>
        <div class="table-responsive">
            <table class="table table-modern align-middle">
                <thead>
                    <tr>
                        <th>Khách hàng</th>
                        <th>Thiết bị</th>
                        <th>Ngày đặt</th>
                        <th class="text-center">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($r = $recent_rentals->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; font-size: 0.8rem;">
                                    <?= strtoupper(substr($r['ten_khach_hang'] ?? 'A', 0, 1)) ?>
                                </div>
                                <span class="fw-bold"><?= htmlspecialchars($r['ten_khach_hang'] ?? 'Ẩn danh') ?></span>
                            </div>
                        </td>
                        <td class="text-muted fw-bold"><?= htmlspecialchars($r['ten_thietbi'] ?? 'Thiết bị cũ') ?></td>
                        <td><?= date('d/m/Y', strtotime($r['ngayThue'])) ?></td>
                        <td class="text-center">
                            <?php
                            $st = $r['trang_thai'];
                            $color = ($st == 'Đã duyệt' || $st == 'Hoàn thành') ? 'success' : (($st == 'Đã hủy') ? 'danger' : 'warning');
                            ?>
                            <span class="status-badge bg-<?= $color ?>-subtle text-<?= $color ?>">
                                <i class="fas fa-circle fs-xs me-1"></i> <?= $st ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // 1. Line Chart Styling
    const ctx1 = document.getElementById('revenueChart').getContext('2d');
    const gradient = ctx1.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(78, 115, 223, 0.4)');
    gradient.addColorStop(1, 'rgba(78, 115, 223, 0)');

    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: <?= json_encode($months_labels) ?>,
            datasets: [{
                label: 'Doanh thu (₫)',
                data: <?= json_encode($revenue_values) ?>,
                borderColor: '#4e73df',
                borderWidth: 4,
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                pointRadius: 6,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#4e73df',
                pointBorderWidth: 3
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { grid: { borderDash: [5, 5], drawBorder: false }, ticks: { font: { weight: 'bold' } } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Doughnut Chart Styling
    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: ['Sẵn sàng', 'Đang thuê'],
            datasets: [{
                data: [<?= $totalDevicesAvailable ?>, <?= $totalDevicesRented ?>],
                backgroundColor: ['#1cc88a', '#e74a3b'],
                hoverOffset: 10,
                borderWidth: 8,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            cutout: '80%',
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20, font: { weight: 'bold' } } } }
        }
    });
</script>