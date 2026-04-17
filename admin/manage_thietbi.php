<?php
ob_start();
session_start();
include('../includes/db_connect.php');

/**
 * 🔐 BẢO MẬT: KIỂM TRA QUYỀN ADMIN
 * Chuyển về chữ thường để so sánh chính xác tuyệt đối
 */
$vai_tro = strtolower(trim($_SESSION['vai_tro'] ?? $_COOKIE['vai_tro'] ?? ""));

if ($vai_tro !== 'admin') {
    // Nếu không phải admin, vẫn nạp Header để giao diện không bị vỡ (Sidebar vẫn hiện)
    include "../includes/admin_header.php";
    echo "
        <div class='container-fluid mt-5 text-center'>
            <div class='alert alert-danger shadow-sm border-0 rounded-4 p-5'>
                <h1 class='display-1 text-danger'><i class='fa-solid fa-lock'></i></h1>
                <h3 class='fw-bold'>Khu vực cấm địa!</h3>
                <p class='text-secondary'>Huynh không có lệnh bài Quản trị viên!</p>
                <a href='index.php' class='btn btn-danger mt-3 rounded-pill px-4'>Quay lại Dashboard</a>
            </div>
        </div>
    </div> </body></html>";
    exit();
}

// 2. Xử lý xóa thiết bị (Sửa lại header chuyển hướng đúng tên file manager_thietbi.php)
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM thietbi WHERE id = $id");
    header("Location: manager_thietbi.php?status=success&message=Đã tiễn thiết bị lên đường!");
    exit();
}

// 3. Truy vấn dữ liệu thiết bị
$search = trim($_GET['search'] ?? "");
$where_clause = $search ? " WHERE ten_thietbi LIKE '%".mysqli_real_escape_string($conn, $search)."%'" : "";
$sql = "SELECT * FROM thietbi" . $where_clause . " ORDER BY id DESC";
$result = $conn->query($sql);

// Nạp Header Admin (Sidebar và các thẻ mở)
include "../includes/admin_header.php";
?>

<style>
    .card-custom { border-radius: 15px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.05); overflow: hidden; background: white; }
    .btn-pet { background: #2EB292; color: white; transition: 0.3s; border-radius: 50px; border: none; }
    .btn-pet:hover { background: #258f76; color: white; }
    .table thead th { background: #f8f9fa; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; padding: 15px; border-bottom: 2px solid #eee; }
    .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
    .available { background: #dcfce7; color: #166534; }
    .rented { background: #fee2e2; color: #991b1b; }
    .table-responsive { min-height: 400px; }
</style>

<div class="container-fluid">
    <?php if (isset($_GET['message'])): ?>
        <div class="alert alert-success border-0 shadow-sm mb-4 alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-check-circle me-2"></i><?= htmlspecialchars($_GET['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row align-items-center mb-4">
        <div class="col-md-5">
            <h2 class="fw-bold m-0 text-dark"><i class="fa-solid fa-toolbox me-2 text-primary"></i>Kho thiết bị</h2>
            <p class="text-muted mb-0">Quản lý và điều chỉnh danh sách thiết bị cho thuê.</p>
        </div>
        <div class="col-md-7 d-flex gap-2 justify-content-md-end mt-3 mt-md-0">
            <form method="get" class="d-flex shadow-sm rounded-pill bg-white overflow-hidden border" style="max-width: 350px;">
                <input type="text" name="search" class="form-control border-0 px-4" placeholder="Tìm tên thiết bị..." value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-pet px-3" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
            <a href="add_thietbi.php" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-plus me-2"></i>Thêm mới
            </a>
        </div>
    </div>

    <div class="card card-custom shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Tên thiết bị</th>
                            <th>Loại</th>
                            <th>Giá thuê / ngày</th>
                            <th>Trạng thái</th>
                            <th class="text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="ps-4 text-muted">#<?= $row['id'] ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($row['ten_thietbi']) ?></div>
                                        <small class="text-muted">Mô tả: <?= mb_strimwidth(htmlspecialchars($row['mo_ta'] ?? ''), 0, 40, "...") ?></small>
                                    </td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['loai'] ?? 'Khác') ?></span></td>
                                    <td class="text-success fw-bold"><?= number_format($row['gia_thue'] ?? 0, 0, ',', '.') ?>₫</td>
                                    <td>
                                        <?php 
                                            $tt = $row['tinh_trang'] ?? 'Co san'; 
                                            $is_available = (in_array($tt, ['Có sẵn', 'Co san', 'Sẵn sàng']));
                                        ?>
                                        <span class="status-badge <?= $is_available ? 'available' : 'rented' ?>">
                                            <i class="fa-solid fa-circle me-1" style="font-size: 0.5rem;"></i>
                                            <?= $is_available ? 'Sẵn sàng' : 'Đang thuê' ?>
                                        </span>
                                    </td>
                                    <td class="text-center pe-3">
                                        <div class="btn-group">
                                            <a href="edit_thietbi.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary border-0 rounded-circle me-1" title="Sửa">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <button onclick="if(confirm('Huynh chắc chắn muốn xóa thiết bị này?')) window.location.href='manager_thietbi.php?delete_id=<?= $row['id'] ?>'" 
                                                    class="btn btn-sm btn-outline-danger border-0 rounded-circle" title="Xóa">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="opacity-25 mb-3">
                                    <p class="text-muted">Không tìm thấy thiết bị nào rứa!</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</div> 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>