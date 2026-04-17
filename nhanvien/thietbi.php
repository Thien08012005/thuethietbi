<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('../includes/db_connect.php');
include('../includes/header_nhanvien.php');

// Truy vấn dữ liệu từ bảng thietbi
$query = "SELECT id, ten_thietbi, so_luong, image FROM thietbi ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<div class="main-wrapper" style="width: 100%; clear: both; display: block; overflow: visible;">
    <div class="dashboard-container" style="padding: 30px 50px; background: #f8fafc; min-height: 100vh;">
        
        <h1 style="font-weight: 800; color: #1e293b; margin-bottom: 25px;">KHO THIẾT BỊ HỆ THỐNG</h1>

        <div class="section-box" style="background: #fff; border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid #f1f5f9; overflow: hidden;">
            <table style="width: 100%; border-collapse: separate; border-spacing: 0 12px;">
                <thead>
                    <tr style="text-align: left;">
                        <th style="color: #94a3b8; font-size: 13px; text-transform: uppercase; padding: 10px 20px;">Mã</th>
                        <th style="color: #94a3b8; font-size: 13px; text-transform: uppercase; padding: 10px 20px;">Hình ảnh</th>
                        <th style="color: #94a3b8; font-size: 13px; text-transform: uppercase; padding: 10px 20px;">Tên thiết bị</th>
                        <th style="color: #94a3b8; font-size: 13px; text-transform: uppercase; padding: 10px 20px; text-align: center;">Tồn</th>
                        <th style="color: #94a3b8; font-size: 13px; text-transform: uppercase; padding: 10px 20px;">Trạng thái</th>
                        <th style="color: #94a3b8; font-size: 13px; text-transform: uppercase; padding: 10px 20px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr style="background: #ffffff;">
                        <td style="padding: 15px 20px; border-radius: 15px 0 0 15px; font-weight: 800; color: #94a3b8;">#<?= $row['id'] ?></td>
                        <td style="padding: 15px 20px;">
                            <div style="width: 60px; height: 60px; border-radius: 12px; overflow: hidden; border: 1px solid #eee; background: #f1f5f9; display: flex; align-items: center; justify-content: center;">
                                <?php 
                                $anh = $row['image'];
                                $path = "../assets/image/" . $anh;
                                // Nếu không có ảnh thực tế thì hiện ảnh mặc định
                                if(empty($anh) || !file_exists($path)) { $path = "../assets/image/no-image.png"; }
                                ?>
                                <img src="<?= $path ?>" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='../assets/image/no-image.png'">
                            </div>
                        </td>
                        <td style="padding: 15px 20px; font-weight: 700; color: #334155;"><?= htmlspecialchars($row['ten_thietbi']) ?></td>
                        <td style="padding: 15px 20px; text-align: center; font-weight: 800;"><?= $row['so_luong'] ?></td>
                        <td style="padding: 15px 20px;">
                            <?php if($row['so_luong'] > 0): ?>
                                <span style="padding: 8px 15px; border-radius: 10px; font-weight: 700; font-size: 11px; background: #e6fcf5; color: #099268;">Còn hàng</span>
                            <?php else: ?>
                                <span style="padding: 8px 15px; border-radius: 10px; font-weight: 700; font-size: 11px; background: #fff5f5; color: #fa5252;">Hết hàng</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 15px 20px; border-radius: 0 15px 15px 0;">
                            <a href="receive_thietbi.php?id=<?= $row['id'] ?>" style="background: #34C9A5; color: #fff; padding: 10px 18px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 13px;">Chi tiết</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div style="clear: both;"></div> <?php include('../includes/footer.php'); ?>