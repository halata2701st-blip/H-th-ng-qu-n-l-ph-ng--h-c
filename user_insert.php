<<<<<<< HEAD
<?php
    $thongBao = "";

    if (isset($_POST['btnInsertUser'])) {
        $tenDangNhap = isset($_POST['txtTenDangNhap']) ? trim($_POST['txtTenDangNhap']) : '';
        $matKhau = isset($_POST['txtMatKhau']) ? $_POST['txtMatKhau'] : '';
        $nhapLaiMatKhau = isset($_POST['txtNhapLaiMatKhau']) ? $_POST['txtNhapLaiMatKhau'] : '';
        $hoTen = isset($_POST['txtHoTen']) ? trim($_POST['txtHoTen']) : '';
        $vaiTro = isset($_POST['cboVaiTro']) ? trim($_POST['cboVaiTro']) : '';
        $donVi = isset($_POST['txtDonVi']) ? trim($_POST['txtDonVi']) : '';
        $email = isset($_POST['txtEmail']) ? trim($_POST['txtEmail']) : '';

        if ($tenDangNhap === '' || $matKhau === '' || $nhapLaiMatKhau === '' || $hoTen === '' || $donVi === '' || $email === '') {
            $thongBao = "<div class = 'alert alert-danger'>Vui lòng nhập đầy đủ toàn bộ các trường!</div>";
        } elseif (strlen($matKhau) <= 6) {
            $thongBao = "<div class = 'alert alert-danger'>Mật khẩu phải có nhiều hơn 6 ký tự!</div>";
        } elseif ($matKhau !== $nhapLaiMatKhau) {
            $thongBao = "<div class = 'alert alert-danger'>Mật khẩu và nhập lại mật khẩu không trùng nhau!</div>";
        } else {
            $tdnEsc = mysqli_real_escape_string($conn, $tenDangNhap);
            $mkEsc = mysqli_real_escape_string($conn, $matKhau);
            $htEsc = mysqli_real_escape_string($conn, $hoTen);
            $vtEsc = mysqli_real_escape_string($conn, $vaiTro);
            $dvEsc = mysqli_real_escape_string($conn, $donVi);
            $emEsc = mysqli_real_escape_string($conn, $email);

            $sqlInsert = "INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, ho_ten, vai_tro, don_vi, email)
                          VALUES ('$tdnEsc', '$mkEsc', '$htEsc', '$vtEsc', '$dvEsc', '$emEsc')";

            if (mysqli_query($conn, $sqlInsert)) {
                $thongBao = "<div class = 'alert alert-success'>Thêm tài khoản '$tenDangNhap' thành công!</div>";
            } else {
                $thongBao = "<div class = 'alert alert-danger'>Lỗi thêm người dùng: " . mysqli_error($conn) . "</div>";
            }
        }
    }
?>
<h4 class = "text-primary fw-bold mb-3">THÊM / ĐĂNG KÝ NGƯỜI DÙNG MỚI</h4>
<?php echo $thongBao; ?>
<form action = "" method = "POST" onsubmit = "return kiemTraUserForm()">
    <div class = "mb-3">
        <label class = "form-label">Tên đăng nhập <span class = "text-danger">*</span></label>
        <input type = "text" name = "txtTenDangNhap" id = "txtTenDangNhap" class = "form-control">
    </div>
    <div class = "mb-3">
        <label class = "form-label">Họ và tên <span class = "text-danger">*</span></label>
        <input type = "text" name = "txtHoTen" id = "txtHoTen" class = "form-control">
    </div>
    <div class = "row mb-3">
        <div class = "col-md-6">
            <label class = "form-label">Vai trò <span class = "text-danger">*</span></label>
            <select name = "cboVaiTro" id = "cboVaiTro" class = "form-select">
                <option value = "Sinh viên">Sinh viên</option>
                <option value = "Giảng viên">Giảng viên</option>
                <option value = "Quản lý">Quản lý</option>
            </select>
        </div>
        <div class = "col-md-6">
            <label class = "form-label">Đơn vị / Khoa / Lớp <span class = "text-danger">*</span></label>
            <input type = "text" name = "txtDonVi" id = "txtDonVi" class = "form-control">
        </div>
    </div>
    <div class = "mb-3">
        <label class = "form-label">Email <span class = "text-danger">*</span></label>
        <input type = "email" name = "txtEmail" id = "txtEmail" class = "form-control">
    </div>
    <div class = "row mb-3">
        <div class = "col-md-6">
            <label class = "form-label">Mật khẩu (> 6 ký tự) <span class = "text-danger">*</span></label>
            <input type = "password" name = "txtMatKhau" id = "txtMatKhau" class = "form-control">
        </div>
        <div class = "col-md-6">
            <label class = "form-label">Nhập lại mật khẩu <span class = "text-danger">*</span></label>
            <input type = "password" name = "txtNhapLaiMatKhau" id = "txtNhapLaiMatKhau" class = "form-control">
        </div>
    </div>
    <button type = "submit" name = "btnInsertUser" class = "btn btn-primary">Thêm người dùng</button>
    <button type = "reset" class = "btn btn-outline-secondary">Làm lại</button>
</form>

<script type = "text/javascript">
    function kiemTraUserForm() {
        let tenDangNhap = document.getElementById("txtTenDangNhap").value.trim();
        let hoTen = document.getElementById("txtHoTen").value.trim();
        let donVi = document.getElementById("txtDonVi").value.trim();
        let email = document.getElementById("txtEmail").value.trim();
        let matKhau = document.getElementById("txtMatKhau").value;
        let nhapLaiMatKhau = document.getElementById("txtNhapLaiMatKhau").value;

        if (tenDangNhap === "" || hoTen === "" || donVi === "" || email === "" || matKhau === "" || nhapLaiMatKhau === "") {
            alert("Vui lòng nhập đầy đủ toàn bộ các trường!");
            return false;
        }

        if (matKhau.length <= 6) {
            alert("Mật khẩu phải có nhiều hơn 6 ký tự!");
            return false;
        }

        if (matKhau !== nhapLaiMatKhau) {
            alert("Mật khẩu và nhập lại mật khẩu phải trùng nhau!");
            return false;
        }

        return true;
    }
=======
<?php
    $thongBao = "";

    if (isset($_POST['btnInsertUser'])) {
        $tenDangNhap = isset($_POST['txtTenDangNhap']) ? trim($_POST['txtTenDangNhap']) : '';
        $matKhau = isset($_POST['txtMatKhau']) ? $_POST['txtMatKhau'] : '';
        $nhapLaiMatKhau = isset($_POST['txtNhapLaiMatKhau']) ? $_POST['txtNhapLaiMatKhau'] : '';
        $hoTen = isset($_POST['txtHoTen']) ? trim($_POST['txtHoTen']) : '';
        $vaiTro = isset($_POST['cboVaiTro']) ? trim($_POST['cboVaiTro']) : '';
        $donVi = isset($_POST['txtDonVi']) ? trim($_POST['txtDonVi']) : '';
        $email = isset($_POST['txtEmail']) ? trim($_POST['txtEmail']) : '';

        if ($tenDangNhap === '' || $matKhau === '' || $nhapLaiMatKhau === '' || $hoTen === '' || $donVi === '' || $email === '') {
            $thongBao = "<div class = 'alert alert-danger'>Vui lòng nhập đầy đủ toàn bộ các trường!</div>";
        } elseif (strlen($matKhau) <= 6) {
            $thongBao = "<div class = 'alert alert-danger'>Mật khẩu phải có nhiều hơn 6 ký tự!</div>";
        } elseif ($matKhau !== $nhapLaiMatKhau) {
            $thongBao = "<div class = 'alert alert-danger'>Mật khẩu và nhập lại mật khẩu không trùng nhau!</div>";
        } else {
            $tdnEsc = mysqli_real_escape_string($conn, $tenDangNhap);
            $mkEsc = mysqli_real_escape_string($conn, $matKhau);
            $htEsc = mysqli_real_escape_string($conn, $hoTen);
            $vtEsc = mysqli_real_escape_string($conn, $vaiTro);
            $dvEsc = mysqli_real_escape_string($conn, $donVi);
            $emEsc = mysqli_real_escape_string($conn, $email);

            $sqlInsert = "INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, ho_ten, vai_tro, don_vi, email)
                          VALUES ('$tdnEsc', '$mkEsc', '$htEsc', '$vtEsc', '$dvEsc', '$emEsc')";

            if (mysqli_query($conn, $sqlInsert)) {
                $thongBao = "<div class = 'alert alert-success'>Thêm tài khoản '$tenDangNhap' thành công!</div>";
            } else {
                $thongBao = "<div class = 'alert alert-danger'>Lỗi thêm người dùng: " . mysqli_error($conn) . "</div>";
            }
        }
    }
?>
<h4 class = "text-primary fw-bold mb-3">THÊM / ĐĂNG KÝ NGƯỜI DÙNG MỚI</h4>
<?php echo $thongBao; ?>
<form action = "" method = "POST" onsubmit = "return kiemTraUserForm()">
    <div class = "mb-3">
        <label class = "form-label">Tên đăng nhập <span class = "text-danger">*</span></label>
        <input type = "text" name = "txtTenDangNhap" id = "txtTenDangNhap" class = "form-control">
    </div>
    <div class = "mb-3">
        <label class = "form-label">Họ và tên <span class = "text-danger">*</span></label>
        <input type = "text" name = "txtHoTen" id = "txtHoTen" class = "form-control">
    </div>
    <div class = "row mb-3">
        <div class = "col-md-6">
            <label class = "form-label">Vai trò <span class = "text-danger">*</span></label>
            <select name = "cboVaiTro" id = "cboVaiTro" class = "form-select">
                <option value = "Sinh viên">Sinh viên</option>
                <option value = "Giảng viên">Giảng viên</option>
                <option value = "Quản lý">Quản lý</option>
            </select>
        </div>
        <div class = "col-md-6">
            <label class = "form-label">Đơn vị / Khoa / Lớp <span class = "text-danger">*</span></label>
            <input type = "text" name = "txtDonVi" id = "txtDonVi" class = "form-control">
        </div>
    </div>
    <div class = "mb-3">
        <label class = "form-label">Email <span class = "text-danger">*</span></label>
        <input type = "email" name = "txtEmail" id = "txtEmail" class = "form-control">
    </div>
    <div class = "row mb-3">
        <div class = "col-md-6">
            <label class = "form-label">Mật khẩu (> 6 ký tự) <span class = "text-danger">*</span></label>
            <input type = "password" name = "txtMatKhau" id = "txtMatKhau" class = "form-control">
        </div>
        <div class = "col-md-6">
            <label class = "form-label">Nhập lại mật khẩu <span class = "text-danger">*</span></label>
            <input type = "password" name = "txtNhapLaiMatKhau" id = "txtNhapLaiMatKhau" class = "form-control">
        </div>
    </div>
    <button type = "submit" name = "btnInsertUser" class = "btn btn-primary">Thêm người dùng</button>
    <button type = "reset" class = "btn btn-outline-secondary">Làm lại</button>
</form>

<script type = "text/javascript">
    function kiemTraUserForm() {
        let tenDangNhap = document.getElementById("txtTenDangNhap").value.trim();
        let hoTen = document.getElementById("txtHoTen").value.trim();
        let donVi = document.getElementById("txtDonVi").value.trim();
        let email = document.getElementById("txtEmail").value.trim();
        let matKhau = document.getElementById("txtMatKhau").value;
        let nhapLaiMatKhau = document.getElementById("txtNhapLaiMatKhau").value;

        if (tenDangNhap === "" || hoTen === "" || donVi === "" || email === "" || matKhau === "" || nhapLaiMatKhau === "") {
            alert("Vui lòng nhập đầy đủ toàn bộ các trường!");
            return false;
        }

        if (matKhau.length <= 6) {
            alert("Mật khẩu phải có nhiều hơn 6 ký tự!");
            return false;
        }

        if (matKhau !== nhapLaiMatKhau) {
            alert("Mật khẩu và nhập lại mật khẩu phải trùng nhau!");
            return false;
        }

        return true;
    }
>>>>>>> master
</script>