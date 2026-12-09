<<<<<<< HEAD
<?php
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = mysqli_connect("localhost", "root", "");
    if (!$conn) {
        die("Kết nối MySQL thất bại: " . mysqli_connect_error());
    }
    mysqli_set_charset($conn, "utf8mb4");

    $thongBao = "";

    $sqlCreateDB = "CREATE DATABASE IF NOT EXISTS quan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if (mysqli_query($conn, $sqlCreateDB)) {
        $thongBao .= "<p class = 'text-success'>1. Tạo / kiểm tra CSDL 'quan' thành công.</p>";
    } else {
        $thongBao .= "<p class = 'text-danger'>Lỗi tạo CSDL: " . mysqli_error($conn) . "</p>";
    }

    mysqli_select_db($conn, "quan");

    $sqlToaNha = "CREATE TABLE IF NOT EXISTS toa_nha (
        ma_toa VARCHAR(10) NOT NULL PRIMARY KEY,
        ten_toa VARCHAR(100) NOT NULL,
        so_tang INT DEFAULT NULL
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4";

    $sqlPhongHoc = "CREATE TABLE IF NOT EXISTS phong_hoc (
        ma_phong VARCHAR(20) NOT NULL PRIMARY KEY,
        ten_phong VARCHAR(50) NOT NULL,
        ma_toa VARCHAR(10) DEFAULT NULL,
        suc_chua INT NOT NULL,
        loai_phong VARCHAR(50) DEFAULT NULL,
        trang_thai VARCHAR(50) DEFAULT NULL,
        FOREIGN KEY (ma_toa) REFERENCES toa_nha(ma_toa)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4";

    $sqlNguoiDung = "CREATE TABLE IF NOT EXISTS nguoi_dung (
        id_nguoi_dung INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        ten_dang_nhap VARCHAR(50) NOT NULL UNIQUE,
        mat_khau VARCHAR(255) NOT NULL,
        ho_ten VARCHAR(100) NOT NULL,
        vai_tro VARCHAR(50) NOT NULL,
        don_vi VARCHAR(100) DEFAULT NULL,
        email VARCHAR(100) DEFAULT NULL
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4";

    $sqlThietBi = "CREATE TABLE IF NOT EXISTS thiet_bi (
        ma_thiet_bi INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        ten_thiet_bi VARCHAR(100) NOT NULL,
        so_luong INT NOT NULL,
        tinh_trang VARCHAR(50) DEFAULT NULL,
        ma_phong VARCHAR(20) DEFAULT NULL,
        FOREIGN KEY (ma_phong) REFERENCES phong_hoc(ma_phong)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4";

    $sqlLichMuon = "CREATE TABLE IF NOT EXISTS lich_muon_phong (
        ma_lich INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        ma_phong VARCHAR(20) DEFAULT NULL,
        id_nguoi_dung INT DEFAULT NULL,
        ngay_su_dung DATE NOT NULL,
        tiet_bat_dau INT NOT NULL,
        tiet_ket_thuc INT NOT NULL,
        muc_dich VARCHAR(255) DEFAULT NULL,
        trang_thai_duyet VARCHAR(50) DEFAULT NULL,
        FOREIGN KEY (ma_phong) REFERENCES phong_hoc(ma_phong),
        FOREIGN KEY (id_nguoi_dung) REFERENCES nguoi_dung(id_nguoi_dung)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4";

    $cacBang = array(
        "toa_nha" => $sqlToaNha,
        "phong_hoc" => $sqlPhongHoc,
        "nguoi_dung" => $sqlNguoiDung,
        "thiet_bi" => $sqlThietBi,
        "lich_muon_phong" => $sqlLichMuon
    );

    foreach ($cacBang as $tenBang => $cauLenh) {
        if (mysqli_query($conn, $cauLenh)) {
            $thongBao .= "<p class = 'text-success mb-1'>- Tạo / kiểm tra bảng '$tenBang' thành công.</p>";
        } else {
            $thongBao .= "<p class = 'text-danger mb-1'>- Lỗi tạo bảng '$tenBang': " . mysqli_error($conn) . "</p>";
        }
    }

    $sqlMauNguoiDung = "INSERT IGNORE INTO nguoi_dung (ten_dang_nhap, mat_khau, ho_ten, vai_tro, don_vi, email) VALUES
        ('Admin', 'Admin@123', 'Nguyễn Văn Quản Trị', 'Quản lý', 'Phòng Quản trị CSVC', 'admin@truonghoc.edu.vn'),
        ('giangvien', '1234567', 'Trần Thị Lan', 'Giảng viên', 'Khoa Công nghệ thông tin', 'lantt@truonghoc.edu.vn'),
        ('sinhvien', '1234567', 'Lê Minh Tuấn', 'Sinh viên', 'Lớp CNTT K71', 'tuanlm@truonghoc.edu.vn')";
    mysqli_query($conn, $sqlMauNguoiDung);

    $sqlMauToa = "INSERT IGNORE INTO toa_nha (ma_toa, ten_toa, so_tang) VALUES
        ('A1', 'Tòa nhà A1', 5),
        ('B2', 'Tòa nhà B2', 7),
        ('C1', 'Tòa nhà C1', 4)";
    mysqli_query($conn, $sqlMauToa);

    $sqlMauPhong = "INSERT IGNORE INTO phong_hoc (ma_phong, ten_phong, ma_toa, suc_chua, loai_phong, trang_thai) VALUES
        ('A101', 'Phòng học A101', 'A1', 60, 'Phòng lý thuyết', 'Đang trống'),
        ('A102', 'Phòng máy A102', 'A1', 40, 'Phòng thực hành', 'Đang sử dụng'),
        ('B201', 'Hội trường B201', 'B2', 150, 'Hội trường', 'Đang trống')";
    mysqli_query($conn, $sqlMauPhong);

    mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset = "utf-8">
        <meta name = "viewport" content = "width=device-width, initial-scale=1">
        <title>Khởi tạo CSDL Hệ thống quản lý phòng học</title>
        <link href = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel = "stylesheet">
    </head>
    <body class = "bg-light">
        <div class = "container my-5">
            <div class = "card shadow-sm p-4">
                <h3 class = "text-primary mb-3">KHỞI TẠO CƠ SỞ DỮ LIỆU & DỮ LIỆU MẪU</h3>
                <?php echo $thongBao; ?>
                <div class = "mt-4">
                    <a href = "index.php" class = "btn btn-primary">Vào trang chủ hệ thống</a>
                </div>
            </div>
        </div>
    </body>
=======
<?php
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = mysqli_connect("localhost", "root", "");
    if (!$conn) {
        die("Kết nối MySQL thất bại: " . mysqli_connect_error());
    }
    mysqli_set_charset($conn, "utf8mb4");

    $thongBao = "";

    $sqlCreateDB = "CREATE DATABASE IF NOT EXISTS quan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if (mysqli_query($conn, $sqlCreateDB)) {
        $thongBao .= "<p class = 'text-success'>1. Tạo / kiểm tra CSDL 'quan' thành công.</p>";
    } else {
        $thongBao .= "<p class = 'text-danger'>Lỗi tạo CSDL: " . mysqli_error($conn) . "</p>";
    }

    mysqli_select_db($conn, "quan");

    $sqlToaNha = "CREATE TABLE IF NOT EXISTS toa_nha (
        ma_toa VARCHAR(10) NOT NULL PRIMARY KEY,
        ten_toa VARCHAR(100) NOT NULL,
        so_tang INT DEFAULT NULL
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4";

    $sqlPhongHoc = "CREATE TABLE IF NOT EXISTS phong_hoc (
        ma_phong VARCHAR(20) NOT NULL PRIMARY KEY,
        ten_phong VARCHAR(50) NOT NULL,
        ma_toa VARCHAR(10) DEFAULT NULL,
        suc_chua INT NOT NULL,
        loai_phong VARCHAR(50) DEFAULT NULL,
        trang_thai VARCHAR(50) DEFAULT NULL,
        FOREIGN KEY (ma_toa) REFERENCES toa_nha(ma_toa)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4";

    $sqlNguoiDung = "CREATE TABLE IF NOT EXISTS nguoi_dung (
        id_nguoi_dung INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        ten_dang_nhap VARCHAR(50) NOT NULL UNIQUE,
        mat_khau VARCHAR(255) NOT NULL,
        ho_ten VARCHAR(100) NOT NULL,
        vai_tro VARCHAR(50) NOT NULL,
        don_vi VARCHAR(100) DEFAULT NULL,
        email VARCHAR(100) DEFAULT NULL
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4";

    $sqlThietBi = "CREATE TABLE IF NOT EXISTS thiet_bi (
        ma_thiet_bi INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        ten_thiet_bi VARCHAR(100) NOT NULL,
        so_luong INT NOT NULL,
        tinh_trang VARCHAR(50) DEFAULT NULL,
        ma_phong VARCHAR(20) DEFAULT NULL,
        FOREIGN KEY (ma_phong) REFERENCES phong_hoc(ma_phong)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4";

    $sqlLichMuon = "CREATE TABLE IF NOT EXISTS lich_muon_phong (
        ma_lich INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        ma_phong VARCHAR(20) DEFAULT NULL,
        id_nguoi_dung INT DEFAULT NULL,
        ngay_su_dung DATE NOT NULL,
        tiet_bat_dau INT NOT NULL,
        tiet_ket_thuc INT NOT NULL,
        muc_dich VARCHAR(255) DEFAULT NULL,
        trang_thai_duyet VARCHAR(50) DEFAULT NULL,
        FOREIGN KEY (ma_phong) REFERENCES phong_hoc(ma_phong),
        FOREIGN KEY (id_nguoi_dung) REFERENCES nguoi_dung(id_nguoi_dung)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4";

    $cacBang = array(
        "toa_nha" => $sqlToaNha,
        "phong_hoc" => $sqlPhongHoc,
        "nguoi_dung" => $sqlNguoiDung,
        "thiet_bi" => $sqlThietBi,
        "lich_muon_phong" => $sqlLichMuon
    );

    foreach ($cacBang as $tenBang => $cauLenh) {
        if (mysqli_query($conn, $cauLenh)) {
            $thongBao .= "<p class = 'text-success mb-1'>- Tạo / kiểm tra bảng '$tenBang' thành công.</p>";
        } else {
            $thongBao .= "<p class = 'text-danger mb-1'>- Lỗi tạo bảng '$tenBang': " . mysqli_error($conn) . "</p>";
        }
    }

    $sqlMauNguoiDung = "INSERT IGNORE INTO nguoi_dung (ten_dang_nhap, mat_khau, ho_ten, vai_tro, don_vi, email) VALUES
        ('Admin', 'Admin@123', 'Nguyễn Văn Quản Trị', 'Quản lý', 'Phòng Quản trị CSVC', 'admin@truonghoc.edu.vn'),
        ('giangvien', '1234567', 'Trần Thị Lan', 'Giảng viên', 'Khoa Công nghệ thông tin', 'lantt@truonghoc.edu.vn'),
        ('sinhvien', '1234567', 'Lê Minh Tuấn', 'Sinh viên', 'Lớp CNTT K71', 'tuanlm@truonghoc.edu.vn')";
    mysqli_query($conn, $sqlMauNguoiDung);

    $sqlMauToa = "INSERT IGNORE INTO toa_nha (ma_toa, ten_toa, so_tang) VALUES
        ('A1', 'Tòa nhà A1', 5),
        ('B2', 'Tòa nhà B2', 7),
        ('C1', 'Tòa nhà C1', 4)";
    mysqli_query($conn, $sqlMauToa);

    $sqlMauPhong = "INSERT IGNORE INTO phong_hoc (ma_phong, ten_phong, ma_toa, suc_chua, loai_phong, trang_thai) VALUES
        ('A101', 'Phòng học A101', 'A1', 60, 'Phòng lý thuyết', 'Đang trống'),
        ('A102', 'Phòng máy A102', 'A1', 40, 'Phòng thực hành', 'Đang sử dụng'),
        ('B201', 'Hội trường B201', 'B2', 150, 'Hội trường', 'Đang trống')";
    mysqli_query($conn, $sqlMauPhong);

    mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset = "utf-8">
        <meta name = "viewport" content = "width=device-width, initial-scale=1">
        <title>Khởi tạo CSDL Hệ thống quản lý phòng học</title>
        <link href = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel = "stylesheet">
    </head>
    <body class = "bg-light">
        <div class = "container my-5">
            <div class = "card shadow-sm p-4">
                <h3 class = "text-primary mb-3">KHỞI TẠO CƠ SỞ DỮ LIỆU & DỮ LIỆU MẪU</h3>
                <?php echo $thongBao; ?>
                <div class = "mt-4">
                    <a href = "index.php" class = "btn btn-primary">Vào trang chủ hệ thống</a>
                </div>
            </div>
        </div>
    </body>
>>>>>>> master
</html>