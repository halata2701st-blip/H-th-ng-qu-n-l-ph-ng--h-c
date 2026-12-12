<?php
    // Khung hiển thị trung tâm: điều phối trang theo tham số GET ?page=
    $page = isset($_GET['page']) ? trim($_GET['page']) : 'trangchu';
    $daDangNhap = isset($_SESSION['username']);
    $isQuanLy = ($daDangNhap && $_SESSION['role'] === 'Quản lý');

    // Danh sách trang hợp lệ: tên trang => mức truy cập (public | login | admin)
    // Chỉ include các trang nằm trong danh sách này (tránh include file tùy ý).
    $dsTrang = array(
        'phong_search' => 'public',
        'lich_search'  => 'login',
        'lich_insert'  => 'login',
        'lich_update'  => 'login',
        'lich_delete'  => 'login',
        'user_search'  => 'admin',
        'user_insert'  => 'admin',
        'user_update'  => 'admin',
        'user_delete'  => 'admin',
        'phong_insert' => 'admin',
        'phong_update' => 'admin',
        'phong_delete' => 'admin'
    );

    if (isset($dsTrang[$page])) {
        $quyenCan = $dsTrang[$page];

        if ($quyenCan === 'login' && !$daDangNhap) {
            echo "<div class = 'alert alert-warning'>";
            echo "<h5 class = 'fw-bold'>CHƯA ĐĂNG NHẬP</h5>";
            echo "<p class = 'mb-0'>Vui lòng đăng nhập ở góc trên bên phải để sử dụng chức năng này.</p>";
            echo "</div>";
        } elseif ($quyenCan === 'admin' && !$isQuanLy) {
            echo "<div class = 'alert alert-danger'>";
            echo "<h5 class = 'fw-bold'>TRUY CẬP BỊ TỪ CHỐI!</h5>";
            echo "<p class = 'mb-2'>Chức năng này chỉ dành cho tài khoản <b>Quản lý (Admin)</b>.</p>";
            echo "<a href = 'index.php' class = 'btn btn-sm btn-outline-danger'>Quay lại Trang chủ</a>";
            echo "</div>";
        } else {
            include($page . ".php");
        }
    } elseif ($page === 'thongtin' || ($page === 'trangchu' && $daDangNhap)) {
        if ($daDangNhap) {
?>
<h4 class = "text-primary fw-bold mb-3">THÔNG TIN NGƯỜI DÙNG ĐĂNG NHẬP</h4>
<table class = "table table-bordered">
    <tr>
        <th width = "35%">Mã người dùng</th>
        <td><?php echo htmlspecialchars($_SESSION['id_nguoi_dung']); ?></td>
    </tr>
    <tr>
        <th>Tên đăng nhập</th>
        <td><?php echo htmlspecialchars($_SESSION['username']); ?></td>
    </tr>
    <tr>
        <th>Họ và tên</th>
        <td><?php echo htmlspecialchars($_SESSION['fullname']); ?></td>
    </tr>
    <tr>
        <th>Chức vụ / Vai trò</th>
        <td><span class = "badge bg-primary"><?php echo htmlspecialchars($_SESSION['role']); ?></span></td>
    </tr>
    <tr>
        <th>Đơn vị / Khoa</th>
        <td><?php echo htmlspecialchars($_SESSION['department']); ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?php echo htmlspecialchars($_SESSION['email']); ?></td>
    </tr>
</table>

<div class = "card bg-light p-3 mb-3">
    <h6 class = "fw-bold text-primary mb-2">Quyền hạn hiện tại của bạn:</h6>
    <?php
        if ($_SESSION['role'] === 'Quản lý') {
            echo "<p class = 'mb-1 small'>• Toàn quyền Thêm, Tìm kiếm, Cập nhật, Xóa tài khoản người dùng, tòa nhà và phòng học.</p>";
            echo "<p class = 'mb-0 small'>• Xem toàn bộ lịch mượn phòng; <b>duyệt / từ chối</b> đăng ký; sửa, xóa mọi lịch mượn.</p>";
        } elseif ($_SESSION['role'] === 'Giảng viên') {
            echo "<p class = 'mb-1 small'>• Tra cứu phòng học, phòng trống, phòng thực hành, hội trường theo tòa nhà.</p>";
            echo "<p class = 'mb-0 small'>• Đăng ký mượn phòng; xem, sửa, xóa các lịch của mình khi còn ở trạng thái <b>Chờ duyệt</b>.</p>";
        } else {
            echo "<p class = 'mb-1 small'>• Xem và tìm kiếm danh sách phòng học, phòng đang trống, phòng lý thuyết theo tòa nhà.</p>";
            echo "<p class = 'mb-0 small'>• Đăng ký mượn phòng; xem, sửa, xóa các lịch của mình khi còn ở trạng thái <b>Chờ duyệt</b>.</p>";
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
    } elseif ($page === 'trangchu') {
?>
<h4 class = "text-primary fw-bold mb-3">CHÀO MỪNG ĐẾN VỚI HỆ THỐNG QUẢN LÝ PHÒNG HỌC</h4>
<p>Hệ thống hỗ trợ quản lý tài khoản người dùng, thông tin tòa nhà, phòng học, thiết bị và lịch mượn phòng.</p>
<div class = "row g-3 mt-1">
    <div class = "col-md-6">
        <div class = "card h-100 p-3">
            <h6 class = "fw-bold text-primary">Tra cứu phòng học</h6>
            <p class = "small text-muted mb-2">Tìm phòng theo tòa nhà, loại phòng, trạng thái.</p>
            <a href = "index.php?page=phong_search" class = "btn btn-sm btn-outline-primary mt-auto">Tra cứu ngay</a>
        </div>
    </div>
    <div class = "col-md-6">
        <div class = "card h-100 p-3">
            <h6 class = "fw-bold text-primary">Lịch mượn phòng</h6>
            <p class = "small text-muted mb-2">Đăng ký mượn phòng và theo dõi trạng thái duyệt.</p>
            <a href = "index.php?page=lich_search" class = "btn btn-sm btn-outline-primary mt-auto">Xem lịch mượn</a>
        </div>
    </div>
</div>
<?php if (!$daDangNhap) { ?>
<div class = "alert alert-info mt-3 mb-0 small">Đăng nhập để đăng ký mượn phòng và xem thông tin cá nhân.</div>
<?php } ?>
<?php
    } else {
        echo "<div class = 'alert alert-secondary'>";
        echo "<h5 class = 'fw-bold'>KHÔNG TÌM THẤY TRANG</h5>";
        echo "<p class = 'mb-2'>Trang bạn yêu cầu không tồn tại hoặc đã bị di chuyển.</p>";
        echo "<a href = 'index.php' class = 'btn btn-sm btn-outline-secondary'>Quay lại Trang chủ</a>";
        echo "</div>";
    }
?>
