<?php
session_start();
include('../includes/db_connect.php');
include('../includes/header.php');

// 🔐 kiểm tra nhân viên
if (!isset($_COOKIE['vai_tro']) || $_COOKIE['vai_tro'] != 'NhanVien') {
    header("Location: ../pages/login.php");
    exit();
}

// 🔹 lấy khách hàng
$customers = mysqli_query($conn, "SELECT id, ho_ten FROM nguoidung WHERE vai_tro='user'");

// 🔹 lấy thiết bị
$devices = mysqli_query($conn, "SELECT * FROM thietbi WHERE so_luong > 0");

// 🔥 xử lý submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user_id = $_POST['user_id'];
    $payment = "offline";
    $time = date("Y-m-d H:i:s");
    $order_code = "NV" . date("YmdHis") . rand(10,99);
    $status = 0;

    $total = 0;

    // lấy dữ liệu mảng
    $device_ids = $_POST['device_id'];
    $quantities = $_POST['so_luong'];
    $days = $_POST['so_ngay'];

    // tính tổng tiền
    for ($i = 0; $i < count($device_ids); $i++) {
        $id = $device_ids[$i];
        $qty = $quantities[$i];
        $day = $days[$i];

        $q = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gia_thue FROM thietbi WHERE id = $id"));
        $total += $q['gia_thue'] * $qty * $day;
    }

    // 🔥 insert đơn
    $stmt = $conn->prepare("
        INSERT INTO lichsuthue 
        (user_id, payment_method, order_time, order_code, total, status)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param("isssii", $user_id, $payment, $time, $order_code, $total, $status);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // 🔥 insert chi tiết
    for ($i = 0; $i < count($device_ids); $i++) {

        $id = $device_ids[$i];
        $qty = $quantities[$i];
        $day = $days[$i];

        $device = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM thietbi WHERE id = $id"));

        $stmt = $conn->prepare("
            INSERT INTO lichsuthuechitiet
            (order_id, thietbi_id, ten_thiet_bi, so_luong, gia_thue, so_ngay)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "iisiii",
            $order_id,
            $id,
            $device['ten'],
            $qty,
            $device['gia_thue'],
            $day
        );

        $stmt->execute();

        // trừ kho
        $conn->query("
            UPDATE thietbi 
            SET so_luong = GREATEST(so_luong - $qty,0)
            WHERE id = $id
        ");
    }

    echo "<script>alert('Tạo đơn thành công'); window.location='manage_donthue.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Tạo đơn thuê</title>
<link rel="stylesheet" href="../assets/css/create_donthue.css">
<link rel="stylesheet" href="../assets/css/style.css">

<style>
.form-box { max-width:1000px; margin:auto; }
.row { display:flex; gap:10px; margin-bottom:10px; }
input, select { padding:8px; width:100%; }
button { padding:10px; cursor:pointer; }
.add-btn { background:#2EB292; color:white; }
.remove-btn { background:red; color:white; }
</style>
</head>

<body>

<div class="form-box box">
<h1>📝 Tạo đơn thuê</h1>

<form method="post">

<!-- chọn khách -->
<label>Khách hàng</label>
<select name="user_id" required>
    <option value="">-- chọn khách --</option>
    <?php while($c = mysqli_fetch_assoc($customers)): ?>
        <option value="<?php echo $c['id']; ?>">
            <?php echo $c['ho_ten']; ?>
        </option>
    <?php endwhile; ?>
</select>

<hr>

<div id="items">

<div class="row">
    <select name="device_id[]">
        <?php mysqli_data_seek($devices, 0); ?>
        <?php while($d = mysqli_fetch_assoc($devices)): ?>
            <option value="<?php echo $d['id']; ?>">
                <?php echo $d['ten']; ?> (<?php echo number_format($d['gia_thue']); ?>đ)
            </option>
        <?php endwhile; ?>
    </select>

    <input type="number" name="so_luong[]" placeholder="Số lượng" min="1" required>
    <input type="number" name="so_ngay[]" placeholder="Số ngày" min="1" required>

    <button type="button" class="remove-btn" onclick="removeRow(this)">X</button>
</div>

</div>

<button type="button" class="add-btn" onclick="addRow()">+ Thêm thiết bị</button>

<br><br>

<button type="submit">Tạo đơn</button>

</form>
</div>

<script>
function addRow() {
    let html = document.querySelector(".row").outerHTML;
    document.getElementById("items").insertAdjacentHTML("beforeend", html);
}

function removeRow(btn) {
    btn.parentElement.remove();
}
</script>

</body>
</html>

<?php include('../includes/footer.php'); ?>