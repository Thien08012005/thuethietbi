<?php
include('../includes/db_connect.php'); 
include('../includes/header.php'); 
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ - Thuê Thiết Bị Sự Kiện</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <style>
        :root {
            --primary: #2EB292;
            --primary-dark: #1a9c7d;
            --bg: #f0f7f6;
            --text-dark: #121921;
        }

        /* ✅ FIX LỖI DÍNH: Đẩy toàn bộ trang xuống dưới Header cố định */
        body { 
            font-family: 'Lexend', sans-serif; 
            background-color: var(--bg); 
            color: var(--text-dark); 
            margin: 0; 
            /* Tăng từ 70px lên 110px để không bị menu trắng che mất chữ */
            padding-top: 110px !important; 
        }

        /* Hero Section - Chỉnh lại để khít và cân đối */
        .contact-hero {
            height: 400px;
            background: linear-gradient(rgba(18, 25, 33, 0.75), rgba(18, 25, 33, 0.75)), 
                        url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=2070') no-repeat center center;
            background-size: cover;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            /* ✅ Xóa margin-top cũ, dùng padding-top để căn giữa nội dung */
            margin: 0; 
            padding-top: 20px;
        }

        .contact-hero h1 { font-size: 3rem; font-weight: 800; margin-bottom: 15px; text-transform: uppercase; letter-spacing: -1px; }
        .contact-hero h1 span { color: var(--primary); }
        .contact-hero p { font-size: 1.1rem; max-width: 650px; margin: 0 auto; opacity: 0.9; line-height: 1.6; }

        /* Khối nội dung đè lên Hero */
        .contact-section { margin-top: -60px; padding-bottom: 60px; position: relative; z-index: 10; }
        
        .main-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
        }

        /* Sidebar thông tin */
        .info-sidebar {
            flex: 1;
            min-width: 350px;
            background: linear-gradient(135deg, #2EB292 0%, #1a9c7d 100%);
            padding: 45px;
            color: white;
        }

        .info-sidebar h2 { font-weight: 800; margin-bottom: 35px; font-size: 1.8rem; }
        
        .detail-item { display: flex; align-items: center; margin-bottom: 25px; }
        .detail-item i { 
            width: 40px; height: 40px; background: rgba(255,255,255,0.15); 
            border-radius: 10px; display: flex; align-items: center; 
            justify-content: center; margin-right: 15px; font-size: 1.1rem;
        }
        .detail-item h4 { margin: 0; font-size: 1rem; font-weight: 600; opacity: 0.8; }
        .detail-item p { margin: 2px 0 0; font-size: 1.05rem; font-weight: 400; }

        .emergency-box {
            background: rgba(0,0,0,0.15);
            padding: 20px;
            border-radius: 15px;
            margin-top: 30px;
            text-align: center;
        }
        .emergency-btn {
            display: inline-block; padding: 10px 25px;
            background: white; color: var(--primary-dark);
            border-radius: 50px; text-decoration: none;
            font-weight: 800; margin-top: 10px; transition: 0.3s;
        }
        .emergency-btn:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }

        /* Form nhập liệu */
        .form-content { flex: 1.5; min-width: 400px; padding: 45px; }
        .form-content h2 { font-weight: 800; margin-bottom: 25px; color: var(--text-dark); }

        .input-group { margin-bottom: 18px; }
        .input-group label { display: block; margin-bottom: 6px; font-weight: 600; color: #555; }
        .input-group input, .input-group textarea {
            width: 100%; padding: 12px 15px; border: 1.5px solid #e2e8f0;
            border-radius: 10px; font-family: inherit; transition: 0.3s;
        }
        .input-group input:focus, .input-group textarea:focus {
            border-color: var(--primary); outline: none; box-shadow: 0 0 0 3px rgba(46, 178, 146, 0.1);
        }

        .submit-btn {
            background: var(--primary); color: white; border: none;
            padding: 14px; border-radius: 10px; font-weight: 800;
            cursor: pointer; width: 100%; font-size: 1rem;
            transition: 0.3s; box-shadow: 0 8px 15px rgba(46, 178, 146, 0.2);
        }
        .submit-btn:hover { background: var(--primary-dark); transform: translateY(-2px); }

        /* Bản đồ */
        .map-section { padding-bottom: 60px; }
        .map-section h2 { text-align: center; font-weight: 800; margin-bottom: 30px; }
        .map-frame { border-radius: 20px; overflow: hidden; border: 8px solid white; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }

        @media (max-width: 768px) {
            body { padding-top: 90px !important; }
            .contact-hero h1 { font-size: 2.2rem; }
            .main-card { flex-direction: column; }
            .info-sidebar, .form-content { min-width: 100%; padding: 30px; }
        }
    </style>
</head>
<body>

    <section class="contact-hero">
        <div class="container">
            <h1>Liên hệ với <span>chúng tôi</span></h1>
            <p>Giải pháp âm thanh, ánh sáng và màn hình LED chuyên nghiệp cho mọi sự kiện tại TP.HCM. Đội ngũ kỹ thuật hỗ trợ 24/7.</p>
        </div>
    </section>

    <div class="container contact-section">
        <div class="main-card">
            <div class="info-sidebar">
                <h2>Thông tin</h2>
                <div class="detail-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <div>
                        <h4>Văn phòng</h4>
                        <p>123 Đường Sự Kiện, Quận 1, TP.HCM</p>
                    </div>
                </div>
                <div class="detail-item">
                    <i class="fa-solid fa-phone"></i>
                    <div>
                        <h4>Hotline báo giá</h4>
                        <p>0123 456 789</p>
                    </div>
                </div>
                <div class="detail-item">
                    <i class="fa-solid fa-envelope"></i>
                    <div>
                        <h4>Email</h4>
                        <p>lienhe@thietbisu.kien</p>
                    </div>
                </div>
                <div class="emergency-box">
                    <p style="margin:0; font-weight: 600;">Hỗ trợ kỹ thuật 24/7</p>
                    <a href="tel:0123456789" class="emergency-btn">0123 456 789</a>
                </div>
            </div>

            <div class="form-content">
                <h2>Gửi yêu cầu thuê đồ</h2>
                <form id="contact_form" method="post" action="../includes/send_contact_thue.php">
                    <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                        <div style="flex: 1;" class="input-group">
                            <label>Họ tên</label>
                            <input type="text" name="name" placeholder="Nguyễn Văn A" required>
                        </div>
                        <div style="flex: 1;" class="input-group">
                            <label>Số điện thoại</label>
                            <input type="tel" name="phone" placeholder="0901234567" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label>Chủ đề / Thiết bị quan tâm</label>
                        <input type="text" name="subject" placeholder="VD: Thuê loa Line Array sự kiện..." required>
                    </div>
                    <div class="input-group">
                        <label>Yêu cầu cụ thể</label>
                        <textarea name="message" rows="4" placeholder="Nhập yêu cầu của huynh tại đây..." required></textarea>
                    </div>
                    <button type="submit" class="submit-btn">GỬI NGAY CHO ĐỆ</button>
                    <div id="message-container"></div>
                </form>
            </div>
        </div>
    </div>

    <section class="container map-section">
        <h2>Vị trí của <span>bạn </span></h2>
        <div class="map-frame">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.4602324283984!2d106.6647942!3d10.7760194!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752ed942861c8b%3A0xc07474431e285a86!2zMTIzIMSQxrDhu51uZyBT4buxIEtp4buHbiwgUXXhuq1uIDEsIFRQLkhDTQ!5e0!3m2!1svi!2s!4v1712710000000!5m2!1svi!2s" 
                width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </section>

    <script src="../assets/js/formContact.js"></script>
</body>
</html>

<?php include('../includes/footer.php'); ?>