<style>
    /* Đảm bảo toàn bộ trang có cấu trúc để đẩy footer xuống dưới cùng */
    html, body {
        height: 100%;
        margin: 0;
        display: flex;
        flex-direction: column;
    }

    /* Footer với màu xanh xám nhẹ nhàng của huynh */
    .footer { 
        background: #2c3e50; 
        color: #ecf0f1; 
        padding: 60px 0 20px; 
        margin-top: auto; /* Tự động đẩy xuống đáy trang */
        font-family: 'Lexend', sans-serif;
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        display: flex; /* Dùng Flexbox thay vì Row/Col để tránh lỗi Grid */
        flex-wrap: wrap;
        justify-content: space-between;
    }

    .footer-col {
        flex: 1;
        min-width: 200px;
        margin-bottom: 30px;
        padding: 0 15px;
    }

    .footer-col-large { flex: 1.5; }

    .footer h3 { color: #34C9A5; font-size: 18px; margin-bottom: 25px; font-weight: 600; }
    .footer p { color: #bdc3c7; line-height: 1.8; font-size: 14px; }
    .footer ul { list-style: none; padding: 0; margin: 0; }
    .footer ul li { margin-bottom: 12px; }
    .footer ul li a { color: #bdc3c7; text-decoration: none; transition: 0.3s; font-size: 14px; }
    .footer ul li a:hover { color: #34C9A5; padding-left: 5px; }

    .footer-bottom { 
        border-top: 1px solid rgba(255,255,255,0.1); 
        margin-top: 40px; 
        padding-top: 20px; 
        text-align: center; 
        font-size: 14px; 
        color: #7f8c8d; 
    }

    .footer-logo img { 
        height: 50px; 
        margin-bottom: 20px; 
        filter: brightness(0) invert(1); /* Logo trắng trên nền tối */
    }

    .social-icons a {
        display: inline-block;
        width: 32px;
        height: 32px;
        border: 1px solid #ecf0f1;
        color: #ecf0f1;
        text-align: center;
        line-height: 30px;
        border-radius: 4px;
        margin-right: 8px;
        transition: 0.3s;
        text-decoration: none;
    }
    .social-icons a:hover { background: #34C9A5; border-color: #34C9A5; color: #fff; }

    /* Responsive cho điện thoại */
    @media (max-width: 768px) {
        .footer-col { flex: 100%; text-align: center; }
        .footer-col ul li a:hover { padding-left: 0; }
    }
</style>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-col footer-col-large">
            <div class="footer-logo">
                <img src="../assets/image/logo.png" alt="Logo">
            </div>
            <p>Hệ thống cung cấp thiết bị sự kiện, máy ảnh, laptop hàng đầu. Cam kết chất lượng dịch vụ và hỗ trợ kỹ thuật 24/7.</p>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
        </div>

        <div class="footer-col">
            <h3>Dịch vụ</h3>
            <ul>
                <li><a href="thietbi.php">Máy ảnh & Lens</a></li>
                <li><a href="thietbi.php">Laptop chuyên dụng</a></li>
                <li><a href="thietbi.php">Âm thanh - Ánh sáng</a></li>
                <li><a href="thietbi.php">Thiết bị Livestream</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Liên kết</h3>
            <ul>
                <li><a href="thietbi.php">Danh sách thiết bị</a></li>
                <li><a href="create_donthue.php">Thuê thiết bị</a></li>
                <li><a href="contact.php">Hỗ trợ khách hàng</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Liên hệ</h3>
            <p><i class="fa-solid fa-location-dot me-2"></i> 123 Đường Công Nghệ, TP.HCM</p>
            <p><i class="fa-solid fa-phone me-2"></i> 0900 123 456</p>
            <p><i class="fa-solid fa-envelope me-2"></i> support@thietbi.com</p>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 Hệ thống Thuê Thiết Bị. Thiết kế bởi Admin Team.</p>
    </div>
</footer>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">