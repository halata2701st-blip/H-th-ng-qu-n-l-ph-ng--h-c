<<<<<<< HEAD
<?php
    $thongBao = "";

    if (isset($_POST['btnUpdateUser'])) {
        $id = isset($_POST['txtId']) ? (int)$_POST['txtId'] : 0;
        $hoTen = isset($_POST['txtHoTen']) ? trim($_POST['txtHoTen']) : '';
        $vaiTro = isset($_POST['cboVaiTro']) ? trim($_POST['cboVaiTro']) : '';
        $donVi = isset($_POST['txtDonVi']) ? trim($_POST['txtDonVi']) : '';
        $email = isset($_POST['txtEmail']) ? trim($_POST['txtEmail']) : '';
        $matKhau = isset($_POST['txtMatKhau']) ? trim($_POST['txtMatKhau']) : '';

        $htEsc = mysqli_real_escape_string($conn, $hoTen);
        $vtEsc = mysqli_real_escape_string($conn, $vaiTro);
        $dvEsc = mysqli_real_escape_string($conn, $donVi);
        $emEsc = mysqli_real_escape_string($conn, $email);

        if ($matKhau !== '') {
            $mkEsc = mysqli_real_escape_string($conn, $matKhau);
            $sqlUpdate = "UPDATE nguoi_dung
                          SET ho_ten = '$htEsc',
                              vai_tro = '$vtEsc',
                              don_vi = '$dvEsc',
                              email = '$emEsc',
                              mat_khau = '$mkEsc'
                          WHERE id_nguoi_dung = $id";
        } else {
            $sqlUpdate = "UPDATE nguoi_dung
                          SET ho_ten = '$htEsc',
                              vai_tro = '$vtEsc',
                              don_vi = '$dvEsc',
                              email = '$emEsc'
                          WHERE id_nguoi_dung = $id";
        }

        if (mysqli_query($conn, $sqlUpdate)) {
            $thongBao = "<div class = 'alert alert-success'>Cập nhật tài khoản ID #$id thành công!</div>";
        } else {
            $thongBao = "<div class = 'alert alert-danger'>Lỗi cập nhật: " . mysqli_error($conn) . "</div>";
        }
    }

    $tuKhoa = isset($_GET['txtTuKhoa']) ? trim($_GET['txtTuKhoa']) : '';

    if ($tuKhoa !== '') {
        $kw = mysqli_real_escape_string($conn, $tuKhoa);
        $sql = "SELECT * FROM nguoi_dung
                WHERE ten_dang_nhap LIKE '%$kw%'
                   OR ho_ten LIKE '%$kw%'
                   OR vai_tro LIKE '%$kw%'
                   OR don_vi LIKE '%$kw%'
                   OR email LIKE '%$kw%'";
    } else {
        $sql = "SELECT * FROM nguoi_dung";
    }

    $result = mysqli_query($conn, $sql);
    $dsVaiTro = array("Quản lý", "Giảng viên", "Sinh viên");
?>
<h4 class = "text-primary fw-bold mb-3">CẬP NHẬT THÔNG TIN NGƯỜI DÙNG</h4>
<?php echo $thongBao; ?>
<form action = "index.php" method = "GET" class = "row g-2 mb-3">
    <input type = "hidden" name = "page" value = "user_update">
    <div class = "col-sm-8">
        <input type = "text" name = "txtTuKhoa" class = "form-control" value = "<?php echo htmlspecialchars($tuKhoa); ?>" placeholder = "Tìm kiếm người dùng để sửa...">
    </div>
    <div class = "col-sm-4 d-flex gap-2">
        <button type = "submit" class = "btn btn-primary w-100">Tìm kiếm</button>
        <a href = "index.php?page=user_update" class = "btn btn-outline-secondary">Tất cả</a>
    </div>
</form>

<?php
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
?>
<div class = "card p-3 mb-3 bg-light">
    <form action = "" method = "POST">
        <input type = "hidden" name = "txtId" value = "<?php echo $row['id_nguoi_dung']; ?>">
        <div class = "row g-2">
            <div class = "col-md-4">
                <label class = "form-label small fw-bold">Tên đăng nhập</label>
                <input type = "text" class = "form-control form-control-sm" value = "<?php echo htmlspecialchars($row['ten_dang_nhap']); ?>" readonly>
            </div>
            <div class = "col-md-4">
                <label class = "form-label small fw-bold">Họ và tên</label>
                <input type = "text" name = "txtHoTen" class = "form-control form-control-sm" value = "<?php echo htmlspecialchars($row['ho_ten']); ?>">
            </div>
            <div class = "col-md-4">
                <label class = "form-label small fw-bold">Vai trò</label>
                <select name = "cboVaiTro" class = "form-select form-select-sm">
                    <?php
                        foreach ($dsVaiTro as $vt) {
                            $selected = ($vt === $row['vai_tro']) ? "selected" : "";
                            echo "<option value = '$vt' $selected>$vt</option>";
                        }
                    ?>
                </select>
            </div>
            <div class = "col-md-4">
                <label class = "form-label small fw-bold">Đơn vị / Khoa</label>
                <input type = "text" name = "txtDonVi" class = "form-control form-control-sm" value = "<?php echo htmlspecialchars($row['don_vi']); ?>">
            </div>
            <div class = "col-md-4">
                <label class = "form-label small fw-bold">Email</label>
                <input type = "email" name = "txtEmail" class = "form-control form-control-sm" value = "<?php echo htmlspecialchars($row['email']); ?>">
            </div>
            <div class = "col-md-4">
                <label class = "form-label small fw-bold">Đổi mật khẩu (bỏ trống nếu giữ nguyên)</label>
                <input type = "password" name = "txtMatKhau" class = "form-control form-control-sm" placeholder = "Nhập mật khẩu mới">
            </div>
        </div>
        <div class = "mt-2 text-end">
            <button type = "submit" name = "btnUpdateUser" class = "btn btn-sm btn-success">Cập nhật</button>
            <a href = "index.php?page=user_delete&id=<?php echo $row['id_nguoi_dung']; ?>" class = "btn btn-sm btn-danger" onclick = "return confirm('Bạn có chắc chắn muốn xóa tài khoản <?php echo htmlspecialchars($row['ten_dang_nhap']); ?>?');">Xóa</a>
        </div>
    </form>
</div>
<?php
        }
    } else {
        echo "<div class = 'alert alert-secondary text-center'>Không tìm thấy bản ghi người dùng nào!</div>";
    }
=======
<?php
    $thongBao = "";

    if (isset($_POST['btnUpdateUser'])) {
        $id = isset($_POST['txtId']) ? (int)$_POST['txtId'] : 0;
        $hoTen = isset($_POST['txtHoTen']) ? trim($_POST['txtHoTen']) : '';
        $vaiTro = isset($_POST['cboVaiTro']) ? trim($_POST['cboVaiTro']) : '';
        $donVi = isset($_POST['txtDonVi']) ? trim($_POST['txtDonVi']) : '';
        $email = isset($_POST['txtEmail']) ? trim($_POST['txtEmail']) : '';
        $matKhau = isset($_POST['txtMatKhau']) ? trim($_POST['txtMatKhau']) : '';

        $htEsc = mysqli_real_escape_string($conn, $hoTen);
        $vtEsc = mysqli_real_escape_string($conn, $vaiTro);
        $dvEsc = mysqli_real_escape_string($conn, $donVi);
        $emEsc = mysqli_real_escape_string($conn, $email);

        if ($matKhau !== '') {
            $mkEsc = mysqli_real_escape_string($conn, $matKhau);
            $sqlUpdate = "UPDATE nguoi_dung
                          SET ho_ten = '$htEsc',
                              vai_tro = '$vtEsc',
                              don_vi = '$dvEsc',
                              email = '$emEsc',
                              mat_khau = '$mkEsc'
                          WHERE id_nguoi_dung = $id";
        } else {
            $sqlUpdate = "UPDATE nguoi_dung
                          SET ho_ten = '$htEsc',
                              vai_tro = '$vtEsc',
                              don_vi = '$dvEsc',
                              email = '$emEsc'
                          WHERE id_nguoi_dung = $id";
        }

        if (mysqli_query($conn, $sqlUpdate)) {
            $thongBao = "<div class = 'alert alert-success'>Cập nhật tài khoản ID #$id thành công!</div>";
        } else {
            $thongBao = "<div class = 'alert alert-danger'>Lỗi cập nhật: " . mysqli_error($conn) . "</div>";
        }
    }

    $tuKhoa = isset($_GET['txtTuKhoa']) ? trim($_GET['txtTuKhoa']) : '';

    if ($tuKhoa !== '') {
        $kw = mysqli_real_escape_string($conn, $tuKhoa);
        $sql = "SELECT * FROM nguoi_dung
                WHERE ten_dang_nhap LIKE '%$kw%'
                   OR ho_ten LIKE '%$kw%'
                   OR vai_tro LIKE '%$kw%'
                   OR don_vi LIKE '%$kw%'
                   OR email LIKE '%$kw%'";
    } else {
        $sql = "SELECT * FROM nguoi_dung";
    }

    $result = mysqli_query($conn, $sql);
    $dsVaiTro = array("Quản lý", "Giảng viên", "Sinh viên");
?>
<h4 class = "text-primary fw-bold mb-3">CẬP NHẬT THÔNG TIN NGƯỜI DÙNG</h4>
<?php echo $thongBao; ?>
<form action = "index.php" method = "GET" class = "row g-2 mb-3">
    <input type = "hidden" name = "page" value = "user_update">
    <div class = "col-sm-8">
        <input type = "text" name = "txtTuKhoa" class = "form-control" value = "<?php echo htmlspecialchars($tuKhoa); ?>" placeholder = "Tìm kiếm người dùng để sửa...">
    </div>
    <div class = "col-sm-4 d-flex gap-2">
        <button type = "submit" class = "btn btn-primary w-100">Tìm kiếm</button>
        <a href = "index.php?page=user_update" class = "btn btn-outline-secondary">Tất cả</a>
    </div>
</form>

<?php
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
?>
<div class = "card p-3 mb-3 bg-light">
    <form action = "" method = "POST">
        <input type = "hidden" name = "txtId" value = "<?php echo $row['id_nguoi_dung']; ?>">
        <div class = "row g-2">
            <div class = "col-md-4">
                <label class = "form-label small fw-bold">Tên đăng nhập</label>
                <input type = "text" class = "form-control form-control-sm" value = "<?php echo htmlspecialchars($row['ten_dang_nhap']); ?>" readonly>
            </div>
            <div class = "col-md-4">
                <label class = "form-label small fw-bold">Họ và tên</label>
                <input type = "text" name = "txtHoTen" class = "form-control form-control-sm" value = "<?php echo htmlspecialchars($row['ho_ten']); ?>">
            </div>
            <div class = "col-md-4">
                <label class = "form-label small fw-bold">Vai trò</label>
                <select name = "cboVaiTro" class = "form-select form-select-sm">
                    <?php
                        foreach ($dsVaiTro as $vt) {
                            $selected = ($vt === $row['vai_tro']) ? "selected" : "";
                            echo "<option value = '$vt' $selected>$vt</option>";
                        }
                    ?>
                </select>
            </div>
            <div class = "col-md-4">
                <label class = "form-label small fw-bold">Đơn vị / Khoa</label>
                <input type = "text" name = "txtDonVi" class = "form-control form-control-sm" value = "<?php echo htmlspecialchars($row['don_vi']); ?>">
            </div>
            <div class = "col-md-4">
                <label class = "form-label small fw-bold">Email</label>
                <input type = "email" name = "txtEmail" class = "form-control form-control-sm" value = "<?php echo htmlspecialchars($row['email']); ?>">
            </div>
            <div class = "col-md-4">
                <label class = "form-label small fw-bold">Đổi mật khẩu (bỏ trống nếu giữ nguyên)</label>
                <input type = "password" name = "txtMatKhau" class = "form-control form-control-sm" placeholder = "Nhập mật khẩu mới">
            </div>
        </div>
        <div class = "mt-2 text-end">
            <button type = "submit" name = "btnUpdateUser" class = "btn btn-sm btn-success">Cập nhật</button>
            <a href = "index.php?page=user_delete&id=<?php echo $row['id_nguoi_dung']; ?>" class = "btn btn-sm btn-danger" onclick = "return confirm('Bạn có chắc chắn muốn xóa tài khoản <?php echo htmlspecialchars($row['ten_dang_nhap']); ?>?');">Xóa</a>
        </div>
    </form>
</div>
<?php
        }
    } else {
        echo "<div class = 'alert alert-secondary text-center'>Không tìm thấy bản ghi người dùng nào!</div>";
    }
>>>>>>> master
?>