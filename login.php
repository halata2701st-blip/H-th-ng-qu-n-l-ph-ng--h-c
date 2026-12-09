<<<<<<< HEAD
<?php
    if (isset($_SESSION['username'])) {
?>
<div class = "text-md-end">
    <p class = "mb-1">Xin chào, <b class = "text-primary"><?php echo $_SESSION['role'] . " - " . $_SESSION['fullname']; ?></b></p>
    <a href = "index.php?page=thongtin" class = "btn btn-sm btn-outline-primary">Thông tin cá nhân</a>
    <a href = "logout.php" class = "btn btn-sm btn-outline-danger">Đăng xuất</a>
</div>
<?php
    } else {
?>
<form action = "" method = "POST" class = "row g-2 justify-content-end">
    <div class = "col-sm-5">
        <input type = "text" name = "txtAccount" class = "form-control form-control-sm" placeholder = "Tên đăng nhập">
    </div>
    <div class = "col-sm-4">
        <input type = "password" name = "txtPWD" class = "form-control form-control-sm" placeholder = "Mật khẩu">
    </div>
    <div class = "col-sm-3">
        <input type = "submit" name = "btnLogin" value = "Đăng nhập" class = "btn btn-sm btn-primary w-100">
    </div>
</form>
<?php
        if (isset($_POST['btnLogin'])) {
            $acc = isset($_POST['txtAccount']) ? trim($_POST['txtAccount']) : '';
            $pwd = isset($_POST['txtPWD']) ? trim($_POST['txtPWD']) : '';

            $accEsc = mysqli_real_escape_string($conn, $acc);
            $pwdEsc = mysqli_real_escape_string($conn, $pwd);

            $sqlLogin = "SELECT * FROM nguoi_dung WHERE ten_dang_nhap = '$accEsc' AND mat_khau = '$pwdEsc'";
            $resLogin = mysqli_query($conn, $sqlLogin);

            if ($resLogin && mysqli_num_rows($resLogin) > 0) {
                $user = mysqli_fetch_assoc($resLogin);
                $_SESSION['id_nguoi_dung'] = $user['id_nguoi_dung'];
                $_SESSION['username'] = $user['ten_dang_nhap'];
                $_SESSION['fullname'] = $user['ho_ten'];
                $_SESSION['role'] = $user['vai_tro'];
                $_SESSION['department'] = $user['don_vi'];
                $_SESSION['email'] = $user['email'];
                header("Location: index.php");
                exit();
            } else {
                echo "<div class = 'text-danger small text-md-end mt-1'>Tên đăng nhập hoặc mật khẩu sai!</div>";
            }
        }
    }
=======
<?php
    if (isset($_SESSION['username'])) {
?>
<div class = "text-md-end">
    <p class = "mb-1">Xin chào, <b class = "text-primary"><?php echo $_SESSION['role'] . " - " . $_SESSION['fullname']; ?></b></p>
    <a href = "index.php?page=thongtin" class = "btn btn-sm btn-outline-primary">Thông tin cá nhân</a>
    <a href = "logout.php" class = "btn btn-sm btn-outline-danger">Đăng xuất</a>
</div>
<?php
    } else {
?>
<form action = "" method = "POST" class = "row g-2 justify-content-end">
    <div class = "col-sm-5">
        <input type = "text" name = "txtAccount" class = "form-control form-control-sm" placeholder = "Tên đăng nhập">
    </div>
    <div class = "col-sm-4">
        <input type = "password" name = "txtPWD" class = "form-control form-control-sm" placeholder = "Mật khẩu">
    </div>
    <div class = "col-sm-3">
        <input type = "submit" name = "btnLogin" value = "Đăng nhập" class = "btn btn-sm btn-primary w-100">
    </div>
</form>
<?php
        if (isset($_POST['btnLogin'])) {
            $acc = isset($_POST['txtAccount']) ? trim($_POST['txtAccount']) : '';
            $pwd = isset($_POST['txtPWD']) ? trim($_POST['txtPWD']) : '';

            $accEsc = mysqli_real_escape_string($conn, $acc);
            $pwdEsc = mysqli_real_escape_string($conn, $pwd);

            $sqlLogin = "SELECT * FROM nguoi_dung WHERE ten_dang_nhap = '$accEsc' AND mat_khau = '$pwdEsc'";
            $resLogin = mysqli_query($conn, $sqlLogin);

            if ($resLogin && mysqli_num_rows($resLogin) > 0) {
                $user = mysqli_fetch_assoc($resLogin);
                $_SESSION['id_nguoi_dung'] = $user['id_nguoi_dung'];
                $_SESSION['username'] = $user['ten_dang_nhap'];
                $_SESSION['fullname'] = $user['ho_ten'];
                $_SESSION['role'] = $user['vai_tro'];
                $_SESSION['department'] = $user['don_vi'];
                $_SESSION['email'] = $user['email'];
                header("Location: index.php");
                exit();
            } else {
                echo "<div class = 'text-danger small text-md-end mt-1'>Tên đăng nhập hoặc mật khẩu sai!</div>";
            }
        }
    }
>>>>>>> master
?>