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
?>