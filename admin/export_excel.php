<?php
include "../includes/db_connect.php";

// Tên file tải về
$filename = "Danh_Sach_Don_Thue_" . date('d-m-Y') . ".xls";

// Thiết lập header để trình duyệt hiểu đây là file Excel
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Content-Type: application/vnd.ms-excel; charset=utf-8");

echo "<table border='1'>";
echo "<tr>
        <th style='background-color: #4CAF50; color: white;'>ID</th>
        <th style='background-color: #4CAF50; color: white;'>Thiet Bi</th>
        <th style='background-color: #4CAF50; color: white;'>Ngay Thue</th>
        <th style='background-color: #4CAF50; color: white;'>Tong Tien</th>
        <th style='background-color: #4CAF50; color: white;'>Trang Thai</th>
      </tr>";

// Truy vấn dữ liệu từ bảng donthue
$sql = "SELECT dt.*, tb.ten_thietbi 
        FROM donthue dt 
        LEFT JOIN thietbi tb ON dt.thietbi_id = tb.id 
        ORDER BY dt.id DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['ten_thietbi'] . "</td>";
        echo "<td>" . date('d/m/Y', strtotime($row['ngayThue'])) . "</td>";
        echo "<td>" . number_format($row['tongTien']) . "</td>";
        echo "<td>" . $row['trang_thai'] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>Khong co du lieu</td></tr>";
}
echo "</table>";
exit;
?>