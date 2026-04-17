<?php
// Kết nối CSDL
include('db_connect.php'); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy dữ liệu từ form
    $ten = $_POST['ten'];
    $email = $_POST['email'];
    $dien_thoai = $_POST['dien_thoai'];
    $tieu_de = $_POST['tieu_de'];
    $noi_dung = $_POST['noi_dung'];

    // Kiểm tra dữ liệu
    if (empty($ten) || empty($email) || empty($dien_thoai) || empty($tieu_de) || empty($noi_dung)) {
        echo "Vui lòng nhập đầy đủ thông tin.";
    } else {

        // Lưu vào bảng lien_he (cho thuê thiết bị)
        $stmt = $conn->prepare("
            INSERT INTO lien_he (ten, email, dien_thoai, tieu_de, noi_dung) 
            VALUES (?, ?, ?, ?, ?)
        ");

        if ($stmt) {
            $stmt->bind_param("sssss", $ten, $email, $dien_thoai, $tieu_de, $noi_dung);

            if ($stmt->execute()) {
                echo "Gửi liên hệ thành công! Chúng tôi sẽ phản hồi sớm.";
            } else {
                echo "Lỗi khi lưu dữ liệu: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "Lỗi chuẩn bị truy vấn: " . $conn->error;
        }
    }
}
?>