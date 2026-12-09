<<<<<<< HEAD
<h5 class = "text-primary fw-bold mb-3">DANH MỤC HỆ THỐNG</h5>
<ul class = "nav flex-column">
    <li class = "nav-item">
        <a class = "nav-link menu-link-hover" href = "index.php?page=trangchu">Trang chủ</a>
    </li>
    <li class = "nav-item">
        <a class = "nav-link menu-link-hover" href = "index.php?page=thongtin">Thông tin cá nhân</a>
    </li>
    <li class = "nav-item mt-2 fw-bold text-secondary small px-3">QUẢN LÝ NGƯỜI DÙNG (TV1)</li>
    <li class = "nav-item">
        <a class = "nav-link menu-link-hover" href = "index.php?page=user_search">Danh sách & Tìm kiếm</a>
    </li>
    <li class = "nav-item">
        <a class = "nav-link menu-link-hover" href = "index.php?page=user_insert">Thêm người dùng mới</a>
    </li>
    <li class = "nav-item">
        <a class = "nav-link menu-link-hover" href = "index.php?page=user_update">Cập nhật thông tin</a>
    </li>
    <li class = "nav-item">
        <a class = "nav-link menu-link-hover" href = "index.php?page=user_delete">Xóa người dùng</a>
    </li>
</ul>
=======
<style type = "text/css">
    .menu-left-item {
        transition: all 0.25s ease;
        border-radius: 6px;
        color: #212529;
        text-decoration: none;
        display: block;
        padding: 8px 12px;
    }
    .menu-left-item:hover {
        background-color: #0d6efd;
        color: #ffffff;
        padding-left: 18px;
    }
    .toa-badge-link {
        transition: transform 0.2s ease, background-color 0.2s ease;
        display: inline-block;
        text-decoration: none;
    }
    .toa-badge-link:hover {
        transform: translateY(-2px);
        opacity: 0.9;
    }
</style>

<?php
    $roleHienTai = isset($_SESSION['role']) ? $_SESSION['role'] : '';
?>

<h5 class = "text-primary fw-bold mb-3">DANH MỤC HỆ THỐNG</h5>
<ul class = "nav flex-column mb-3">
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=trangchu">Trang chủ</a>
    </li>
    <?php
        if (isset($_SESSION['username'])) {
    ?>
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=thongtin">Thông tin cá nhân</a>
    </li>
    <?php
        }
    ?>

    <?php
        if ($roleHienTai === 'Quản lý') {
    ?>
    <li class = "nav-item mt-3 fw-bold text-secondary small px-2">QUẢN LÝ NGƯỜI DÙNG (ADMIN)</li>
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=user_search">Danh sách & Tìm kiếm</a>
    </li>
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=user_insert">Thêm người dùng mới</a>
    </li>
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=user_update">Cập nhật người dùng</a>
    </li>
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=user_delete">Xóa người dùng</a>
    </li>

    <li class = "nav-item mt-3 fw-bold text-secondary small px-2">QUẢN LÝ TÒA NHÀ & PHÒNG HỌC</li>
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=phong_search">Tìm kiếm & DS phòng học</a>
    </li>
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=phong_insert">Thêm tòa nhà & Phòng học</a>
    </li>
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=phong_update">Cập nhật tòa nhà & Phòng</a>
    </li>
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=phong_delete">Xóa tòa nhà & Phòng học</a>
    </li>
    <?php
        } elseif ($roleHienTai === 'Giảng viên') {
    ?>
    <li class = "nav-item mt-3 fw-bold text-secondary small px-2">CHỨC NĂNG GIẢNG VIÊN</li>
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=phong_search">Tra cứu tất cả phòng học</a>
    </li>
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=phong_search&cboTrangThai=Đang+trống">Tìm phòng đang trống</a>
    </li>
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=phong_search&cboLoaiPhong=Phòng+thực+hành">Tìm phòng thực hành</a>
    </li>
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=phong_search&cboLoaiPhong=Hội+trường">Tìm hội trường</a>
    </li>
    <?php
        } elseif ($roleHienTai === 'Sinh viên') {
    ?>
    <li class = "nav-item mt-3 fw-bold text-secondary small px-2">CHỨC NĂNG SINH VIÊN</li>
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=phong_search">Xem danh sách phòng học</a>
    </li>
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=phong_search&cboTrangThai=Đang+trống">Xem phòng đang trống</a>
    </li>
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=phong_search&cboLoaiPhong=Phòng+lý+thuyết">Xem phòng lý thuyết</a>
    </li>
    <?php
        } else {
    ?>
    <li class = "nav-item mt-3 fw-bold text-secondary small px-2">TRA CỨU CÔNG KHAI</li>
    <li class = "nav-item">
        <a class = "menu-left-item" href = "index.php?page=phong_search">Xem danh sách phòng học</a>
    </li>
    <?php
        }
    ?>
</ul>

<hr>
<h6 class = "fw-bold text-primary mb-2">LỌC PHÒNG THEO TÒA NHÀ</h6>
<div class = "d-flex flex-wrap gap-2">
    <a href = "index.php?page=phong_search" class = "badge bg-secondary p-2 toa-badge-link">Tất cả</a>
    <?php
        $resMenuToa = mysqli_query($conn, "SELECT * FROM toa_nha ORDER BY ma_toa ASC");
        if ($resMenuToa && mysqli_num_rows($resMenuToa) > 0) {
            while ($mToa = mysqli_fetch_assoc($resMenuToa)) {
                $maT = urlencode($mToa['ma_toa']);
                $tenT = htmlspecialchars($mToa['ma_toa']);
                echo "<a href = 'index.php?page=phong_search&cboMaToa=$maT' class = 'badge bg-primary p-2 toa-badge-link'>Tòa $tenT</a>";
            }
        }
    ?>
</div>
>>>>>>> master
