<<<<<<< HEAD
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($conn)) {
    include_once 'ketnoi.php';
}
function thongKe($conn, $sql) {
    $kq = mysqli_query($conn, $sql);
    if ($kq && $row = mysqli_fetch_row($kq)) {
        return (int)$row[0];
    }
    return 0;
}

$soNguoiDung = thongKe($conn, "SELECT COUNT(*) FROM nguoi_dung");
$soToaNha    = thongKe($conn, "SELECT COUNT(*) FROM toa_nha");
$soPhong     = thongKe($conn, "SELECT COUNT(*) FROM phong_hoc");
$soLoaiTB    = thongKe($conn, "SELECT COUNT(*) FROM thiet_bi");
$tongSLTB    = thongKe($conn, "SELECT COALESCE(SUM(so_luong),0) FROM thiet_bi");
$soTBHong    = thongKe($conn, "SELECT COUNT(*) FROM thiet_bi WHERE tinh_trang = 'Hỏng'");
$soLichMuon  = thongKe($conn, "SELECT COUNT(*) FROM lich_muon_phong");
?>
<h5 class="text-primary fw-bold mb-3">TÌM NHANH THIẾT BỊ</h5>
<form action="index.php" method="GET" class="mb-3">
    <input type="hidden" name="page" value="thietbi_search">
    <input type="text" name="txtTuKhoa" class="form-control form-control-sm mb-2"
           placeholder="Nhập mã hoặc tên thiết bị...">
    <button type="submit" class="btn btn-sm btn-primary w-100">Tìm kiếm</button>
</form>

<h5 class="text-primary fw-bold mb-3">TÌM NHANH NGƯỜI DÙNG</h5>
<form action="index.php" method="GET" class="mb-3">
    <input type="hidden" name="page" value="user_search">
    <input type="text" name="txtTuKhoa" class="form-control form-control-sm mb-2"
           placeholder="Nhập tên hoặc tài khoản...">
    <button type="submit" class="btn btn-sm btn-primary w-100">Tìm kiếm</button>
</form>
<hr>
<h6 class="fw-bold">TRẠNG THÁI ĐĂNG NHẬP</h6>
<?php
if (isset($_SESSION['username'])) {
    $ten  = htmlspecialchars($_SESSION['username']);
    $quyen = htmlspecialchars($_SESSION['role'] ?? 'Không xác định');
    echo "<p class='mb-1 small'>Tài khoản: <b>{$ten}</b></p>";
    echo "<p class='mb-2 small'>Quyền hạn: <b>{$quyen}</b></p>";
    echo "<a href='logout.php' class='btn btn-sm btn-outline-danger w-100'>Đăng xuất</a>";
} else {
    echo "<p class='small text-muted mb-2'>Chưa đăng nhập</p>";
    echo "<a href='login.php' class='btn btn-sm btn-outline-primary w-100'>Đăng nhập</a>";
}
?>
<hr>
<h6 class="fw-bold">THỐNG KÊ NHANH</h6>
<ul class="list-group list-group-flush small">
    <li class="list-group-item d-flex justify-content-between px-0">
        Người dùng <span class="badge bg-primary"><?= $soNguoiDung ?></span>
    </li>
    <li class="list-group-item d-flex justify-content-between px-0">
        Tòa nhà <span class="badge bg-primary"><?= $soToaNha ?></span>
    </li>
    <li class="list-group-item d-flex justify-content-between px-0">
        Phòng học <span class="badge bg-primary"><?= $soPhong ?></span>
    </li>
    <li class="list-group-item d-flex justify-content-between px-0">
        Loại thiết bị <span class="badge bg-success"><?= $soLoaiTB ?></span>
    </li>
    <li class="list-group-item d-flex justify-content-between px-0">
        Tổng số thiết bị <span class="badge bg-success"><?= $tongSLTB ?></span>
    </li>
    <li class="list-group-item d-flex justify-content-between px-0">
        Thiết bị hỏng <span class="badge bg-danger"><?= $soTBHong ?></span>
    </li>
    <li class="list-group-item d-flex justify-content-between px-0">
        Lịch mượn phòng <span class="badge bg-warning text-dark"><?= $soLichMuon ?></span>
    </li>
</ul>
=======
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
>>>>>>> master
