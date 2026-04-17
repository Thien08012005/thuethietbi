<?php
session_start();
include('../includes/db_connect.php');
include('../includes/header.php');

$id_hd = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT h.*, n.ho_ten, n.email 
        FROM hopdong h
        LEFT JOIN nguoidung n ON h.id_khach_hang = n.id 
        WHERE h.id = $id_hd";

$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

if (!$data) { die("<div class='container mt-5 alert alert-danger'>Không tìm thấy hợp đồng!</div>"); }
?>

<div class="container mt-4">
    <div class="card shadow border-0 p-5" style="border-radius: 20px;">
        <h2 class="fw-bold text-primary mb-4">CHI TIẾT HỢP ĐỒNG</h2>
        <div class="row">
            <div class="col-md-6">
                <p><strong>Mã HĐ:</strong> <?= $data['ma_hop_dong'] ?></p>
                <p><strong>Ngày tạo:</strong> <?= date('d/m/Y H:i', strtotime($data['ngay_tao'])) ?></p>
                <p><strong>Tổng tiền:</strong> <span class="text-danger fw-bold"><?= number_format($data['tong_tien'], 0, '', '.') ?>₫</span></p>
            </div>
            <div class="col-md-6">
                <p><strong>Khách hàng:</strong> <?= htmlspecialchars($data['ho_ten']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($data['email']) ?></p>
                <p><strong>Trạng thái:</strong> <?= $data['trang_thai'] ?></p>
            </div>
        </div>
        <hr>
        <button onclick="window.print()" class="btn btn-dark">In hợp đồng</button>
        <a href="manage_hopdong.php" class="btn btn-secondary">Quay lại</a>
    </div>
</div>
<?php include('../includes/footer.php'); ?>