<<<<<<< HEAD
<?php
    $page = isset($_GET['page']) ? $_GET['page'] : 'trangchu';

    if ($page === 'user_insert') {
        include("user_insert.php");
    } elseif ($page === 'user_search') {
        include("user_search.php");
    } elseif ($page === 'user_update') {
        include("user_update.php");
    } elseif ($page === 'user_delete') {
        include("user_delete.php");
    } elseif ($page === 'thongtin' || ($page === 'trangchu' && isset($_SESSION['username']))) {
        if (isset($_SESSION['username'])) {
?>
<h4 class = "text-primary fw-bold mb-3">THÔNG TIN NGƯỜI DÙNG ĐĂNG NHẬP</h4>
<table class = "table table-bordered">
    <tr>
        <th width = "35%">Mã người dùng</th>
        <td><?php echo $_SESSION['id_nguoi_dung']; ?></td>
    </tr>
    <tr>
        <th>Tên đăng nhập</th>
        <td><?php echo $_SESSION['username']; ?></td>
    </tr>
    <tr>
        <th>Họ và tên</th>
        <td><?php echo $_SESSION['fullname']; ?></td>
    </tr>
    <tr>
        <th>Chức vụ / Vai trò</th>
        <td><span class = "badge bg-primary"><?php echo $_SESSION['role']; ?></span></td>
    </tr>
    <tr>
        <th>Đơn vị / Khoa</th>
        <td><?php echo $_SESSION['department']; ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?php echo $_SESSION['email']; ?></td>
    </tr>
</table>
<a href = "logout.php" class = "btn btn-danger btn-sm">Đăng xuất</a>
<?php
        } else {
?>
<div class = "alert alert-warning">Bạn chưa đăng nhập. Vui lòng đăng nhập ở góc trên bên phải để xem thông tin tài khoản!</div>
<?php
        }
    } else {
?>
<h4 class = "text-primary fw-bold mb-3">CHÀO MỪNG ĐẾN VỚI HỆ THỐNG QUẢN LÝ PHÒNG HỌC</h4>
<p>Hệ thống hỗ trợ quản lý tài khoản người dùng, thông tin tòa nhà, phòng học, thiết bị và lịch mượn phòng.</p>
<div class = "card bg-light p-3 mt-3">
    <h6 class = "fw-bold">Tài khoản thử nghiệm (khởi tạo từ <code>create.php</code>):</h6>
    <ul class = "mb-0">
        <li>Quản lý: <b>Admin</b> / Mật khẩu: <b>Admin@123</b></li>
        <li>Giảng viên: <b>giangvien</b> / Mật khẩu: <b>1234567</b></li>
        <li>Sinh viên: <b>sinhvien</b> / Mật khẩu: <b>1234567</b></li>
    </ul>
</div>
<?php
    }
=======
<?php
    $page = isset($_GET['page']) ? $_GET['page'] : 'trangchu';
    $daDangNhap = isset($_SESSION['username']);
    $isQuanLy = ($daDangNhap && $_SESSION['role'] === 'Quản lý');
    $adminPages = array('user_insert', 'user_search', 'user_update', 'user_delete', 'phong_insert', 'phong_update', 'phong_delete');

    if (in_array($page, $adminPages)) {
        if ($isQuanLy) {
            include($page . ".php");
        } else {
            echo "<div class = 'alert alert-danger'>";
            echo "<h5 class = 'fw-bold'>TRUY CẬP BỊ TỪ CHỐI!</h5>";
            echo "<p class = 'mb-2'>Chức năng này chỉ dành cho tài khoản <b>Quản lý (Admin)</b>.</p>";
            echo "<a href = 'index.php' class = 'btn btn-sm btn-outline-danger'>Quay lại Trang chủ</a>";
            echo "</div>";
        }
    } elseif ($page === 'phong_search') {
        include("phong_search.php");
    } elseif ($page === 'thongtin' || ($page === 'trangchu' && $daDangNhap)) {
        if ($daDangNhap) {
?>
<h4 class = "text-primary fw-bold mb-3">THÔNG TIN NGƯỜI DÙNG ĐĂNG NHẬP</h4>
<table class = "table table-bordered">
    <tr>
        <th width = "35%">Mã người dùng</th>
        <td><?php echo $_SESSION['id_nguoi_dung']; ?></td>
    </tr>
    <tr>
        <th>Tên đăng nhập</th>
        <td><?php echo $_SESSION['username']; ?></td>
    </tr>
    <tr>
        <th>Họ và tên</th>
        <td><?php echo $_SESSION['fullname']; ?></td>
    </tr>
    <tr>
        <th>Chức vụ / Vai trò</th>
        <td><span class = "badge bg-primary"><?php echo $_SESSION['role']; ?></span></td>
    </tr>
    <tr>
        <th>Đơn vị / Khoa</th>
        <td><?php echo $_SESSION['department']; ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?php echo $_SESSION['email']; ?></td>
    </tr>
</table>

<div class = "card bg-light p-3 mb-3">
    <h6 class = "fw-bold text-primary mb-2">Quyền hạn hiện tại của bạn:</h6>
    <?php
        if ($_SESSION['role'] === 'Quản lý') {
            echo "<p class = 'mb-0 small'>• Toàn quyền Thêm, Tìm kiếm, Cập nhật, Xóa tài khoản người dùng, tòa nhà và phòng học.</p>";
        } elseif ($_SESSION['role'] === 'Giảng viên') {
            echo "<p class = 'mb-0 small'>• Tra cứu phòng học, phòng trống, phòng thực hành, hội trường theo tòa nhà (không có quyền thêm/sửa/xóa dữ liệu quản trị).</p>";
        } else {
            echo "<p class = 'mb-0 small'>• Xem và tìm kiếm danh sách phòng học, phòng đang trống, phòng lý thuyết theo tòa nhà (không có quyền quản trị hệ thống).</p>";
        }
    ?>
</div>

<a href = "logout.php" class = "btn btn-danger btn-sm">Đăng xuất</a>
<?php
        } else {
?>
<div class = "alert alert-warning">Bạn chưa đăng nhập. Vui lòng đăng nhập ở góc trên bên phải để xem thông tin tài khoản!</div>
<?php
        }
    } else {
?>
<h4 class = "text-primary fw-bold mb-3">CHÀO MỪNG ĐẾN VỚI HỆ THỐNG QUẢN LÝ PHÒNG HỌC</h4>
<p>Hệ thống hỗ trợ quản lý tài khoản người dùng, thông tin tòa nhà, phòng học, thiết bị và lịch mượn phòng.</p>
<div class = "card bg-light p-3 mt-3">
    <h6 class = "fw-bold">Tài khoản thử nghiệm (khởi tạo từ <code>create.php</code>):</h6>
    <ul class = "mb-0">
        <li>Quản lý: <b>Admin</b> / Mật khẩu: <b>Admin@123</b></li>
        <li>Giảng viên: <b>giangvien</b> / Mật khẩu: <b>1234567</b></li>
        <li>Sinh viên: <b>sinhvien</b> / Mật khẩu: <b>1234567</b></li>
    </ul>
</div>
<?php
    }
>>>>>>> master
?>