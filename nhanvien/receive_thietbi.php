<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('../includes/db_connect.php');
include('../includes/header_nhanvien.php');

// 1. Lấy ID từ URL
$id_thietbi = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;

// 2. Truy vấn lấy thông tin chi tiết
$query = "SELECT * FROM thietbi WHERE id = '$id_thietbi'";
$result = mysqli_query($conn, $query);
$item = mysqli_fetch_assoc($result);

// Nếu không tìm thấy máy nào trùng ID
if (!$item) {
    echo "<div style='padding:100px; text-align:center;'><h3>⚠️ Không tìm thấy thiết bị này!</h3><a href='thietbi.php'>Quay lại kho</a></div>";
    include('../includes/footer.php');
    exit;
}
?>

<div class="dashboard-container" style="padding: 30px 50px; background: #f8fafc; min-height: 80vh;">
    <div class="section-box" style="background: #fff; padding: 40px; border-radius: 20px; display: flex; gap: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
        
        <div style="flex: 1; text-align: center;">
            <?php 
            $anh = $item['image'];
            $path = "../assets/image/" . $anh;
            if(empty($anh) || !file_exists($path)) { $path = "../assets/image/no-image.png"; }
            ?>
            <img src="<?= $path ?>" style="width: 100%; max-width: 450px; border-radius: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.1);" onerror="this.src='../assets/image/no-image.png'">
        </div>

        <div style="flex: 1;">
            <h2 style="color: #1e293b; font-size: 32px; margin-top: 0; font-weight: 800;"><?= htmlspecialchars($item['ten_thietbi']) ?></h2>
            <hr style="border: 0; border-top: 1px solid #f1f5f9; margin: 25px 0;">
            
            <div style="font-size: 16px; color: #475569; line-height: 1.8;">
                <p><strong>Mã số định danh:</strong> <span style="color: #94a3b8;">#<?= $item['id'] ?></span></p>
                <p><strong>Số lượng hiện có:</strong> <span style="font-size: 22px; color: #34C9A5; font-weight: 800;"><?= $item['so_luong'] ?></span></p>
                <p><strong>Giá thuê tham khảo:</strong> <span style="color: #e11d48; font-weight: 700;"><?= number_format($item['gia_thue']) ?> VNĐ/ngày</span></p>
                <p><strong>Tình trạng máy:</strong> <span style="background: #f1f5f9; padding: 4px 12px; border-radius: 6px; font-weight: 600;"><?= htmlspecialchars($item['tinh_trang']) ?></span></p>
                <div style="margin-top: 15px;">
                    <strong>Mô tả chi tiết:</strong>
                    <div style="background: #f8fafc; padding: 15px; border-radius: 12px; margin-top: 8px; border: 1px dashed #cbd5e1;">
                        <?= nl2br(htmlspecialchars($item['mo_ta'])) ?>
                    </div>
                </div>
            </div>
            
            <form action="process_request.php" method="POST" style="margin-top: 40px;">
                <input type="hidden" name="id_thietbi" value="<?= $item['id'] ?>">
                
                <a href="thietbi.php" style="padding: 15px 30px; background: #94a3b8; color: white; border-radius: 12px; text-decoration: none; font-weight: bold; display: inline-block;">
                    QUAY LẠI KHO
                </a>

                <?php if($item['so_luong'] > 0): ?>
                    <button type="submit" name="submit_request" style="padding: 15px 35px; background: #34C9A5; color: white; border-radius: 12px; border: none; font-weight: 800; margin-left: 15px; cursor: pointer; transition: 0.3s;">
                        YÊU CẦU SỬ DỤNG
                    </button>
                <?php else: ?>
                    <button type="button" disabled style="padding: 15px 35px; background: #cbd5e1; color: #fff; border-radius: 12px; border: none; font-weight: bold; margin-left: 15px; cursor: not-allowed;">
                        TẠM HẾT HÀNG
                    </button>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>