<h5 class = "text-primary fw-bold mb-3">TÌM NHANH NGƯỜI DÙNG</h5>
<form action = "index.php" method = "GET" class = "mb-3">
    <input type = "hidden" name = "page" value = "user_search">
    <input type = "text" name = "txtTuKhoa" class = "form-control form-control-sm mb-2" placeholder = "Nhập tên hoặc tài khoản...">
    <button type = "submit" class = "btn btn-sm btn-primary w-100">Tìm kiếm</button>
</form>
<hr>
<h6 class = "fw-bold">TRẠNG THÁI ĐĂNG NHẬP</h6>
<?php
    if (isset($_SESSION['username'])) {
        echo "<p class = 'mb-1 small'>Tài khoản: <b>{$_SESSION['username']}</b></p>";
        echo "<p class = 'mb-0 small'>Quyền hạn: <b>{$_SESSION['role']}</b></p>";
    } else {
        echo "<p class = 'small text-muted mb-0'>Chưa đăng nhập</p>";
    }
?>