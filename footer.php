<style type = "text/css">
    .footer-link {
        color: #adb5bd;
        text-decoration: none;
        transition: color 0.2s ease, padding-left 0.2s ease;
    }
    .footer-link:hover {
        color: #ffffff;
        padding-left: 4px;
    }
</style>
<div class = "row text-start py-2">
    <div class = "col-md-4 mb-3 mb-md-0">
        <p class = "mb-2 fw-bold text-uppercase">Hệ thống quản lý phòng học</p>
        <p class = "mb-0 small text-secondary">
            Quản lý tài khoản, tòa nhà, phòng học, thiết bị và lịch mượn phòng cho nhà trường.
        </p>
    </div>
    <div class = "col-md-4 mb-3 mb-md-0">
        <p class = "mb-2 fw-bold text-uppercase">Liên kết nhanh</p>
        <ul class = "list-unstyled mb-0 small">
            <li><a class = "footer-link" href = "index.php?page=trangchu">Trang chủ</a></li>
            <li><a class = "footer-link" href = "index.php?page=phong_search">Tra cứu phòng học</a></li>
            <?php if (isset($_SESSION['username'])) { ?>
            <li><a class = "footer-link" href = "index.php?page=lich_search">Lịch mượn phòng</a></li>
            <li><a class = "footer-link" href = "index.php?page=lich_insert">Đăng ký mượn phòng</a></li>
            <li><a class = "footer-link" href = "index.php?page=thongtin">Thông tin cá nhân</a></li>
            <?php } ?>
        </ul>
    </div>
    <div class = "col-md-4">
        <p class = "mb-2 fw-bold text-uppercase">Liên hệ</p>
        <ul class = "list-unstyled mb-0 small text-secondary">
            <li>Phòng Quản trị Cơ sở vật chất</li>
            <li>Email: admin@truonghoc.edu.vn</li>
            <li>Giờ làm việc: 7:30 - 17:00 (Thứ 2 - Thứ 6)</li>
        </ul>
    </div>
</div>
<hr class = "border-secondary my-2">
<p class = "mb-0 small text-secondary">
    &copy; <?php echo date('Y'); ?> Bài tập lớn Phát triển ứng dụng Web | PHP - MySQL - Bootstrap - JavaScript
</p>
