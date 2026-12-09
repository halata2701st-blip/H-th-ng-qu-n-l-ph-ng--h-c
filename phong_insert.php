<?php
    $thongBaoToa = "";
    $thongBaoPhong = "";

    if (isset($_POST['btnInsertToa'])) {
        $maToa = isset($_POST['txtMaToa']) ? trim($_POST['txtMaToa']) : '';
        $tenToa = isset($_POST['txtTenToa']) ? trim($_POST['txtTenToa']) : '';
        $soTang = isset($_POST['txtSoTang']) ? trim($_POST['txtSoTang']) : '';

        if ($maToa === '' || $tenToa === '' || $soTang === '' || (int)$soTang <= 0) {
            $thongBaoToa = "<div class = 'alert alert-danger'>Vui lòng nhập đầy đủ thông tin tòa nhà và số tầng phải lớn hơn 0!</div>";
        } else {
            $maToaEsc = mysqli_real_escape_string($conn, $maToa);
            $tenToaEsc = mysqli_real_escape_string($conn, $tenToa);
            $soTangInt = (int)$soTang;

            $sqlToa = "INSERT INTO toa_nha (ma_toa, ten_toa, so_tang) VALUES ('$maToaEsc', '$tenToaEsc', $soTangInt)";
            if (mysqli_query($conn, $sqlToa)) {
                $thongBaoToa = "<div class = 'alert alert-success'>Thêm tòa nhà '$tenToa' thành công!</div>";
            } else {
                $thongBaoToa = "<div class = 'alert alert-danger'>Lỗi thêm tòa nhà: " . mysqli_error($conn) . "</div>";
            }
        }
    }

    if (isset($_POST['btnInsertPhong'])) {
        $maPhong = isset($_POST['txtMaPhong']) ? trim($_POST['txtMaPhong']) : '';
        $tenPhong = isset($_POST['txtTenPhong']) ? trim($_POST['txtTenPhong']) : '';
        $maToa = isset($_POST['cboMaToa']) ? trim($_POST['cboMaToa']) : '';
        $sucChua = isset($_POST['txtSucChua']) ? trim($_POST['txtSucChua']) : '';
        $loaiPhong = isset($_POST['cboLoaiPhong']) ? trim($_POST['cboLoaiPhong']) : '';
        $trangThai = isset($_POST['cboTrangThai']) ? trim($_POST['cboTrangThai']) : '';

        if ($maPhong === '' || $tenPhong === '' || $maToa === '' || $sucChua === '' || (int)$sucChua <= 0) {
            $thongBaoPhong = "<div class = 'alert alert-danger'>Vui lòng nhập đầy đủ thông tin phòng học và sức chứa phải lớn hơn 0!</div>";
        } else {
            $maPhongEsc = mysqli_real_escape_string($conn, $maPhong);
            $tenPhongEsc = mysqli_real_escape_string($conn, $tenPhong);
            $maToaEsc = mysqli_real_escape_string($conn, $maToa);
            $sucChuaInt = (int)$sucChua;
            $loaiPhongEsc = mysqli_real_escape_string($conn, $loaiPhong);
            $trangThaiEsc = mysqli_real_escape_string($conn, $trangThai);

            $sqlPhong = "INSERT INTO phong_hoc (ma_phong, ten_phong, ma_toa, suc_chua, loai_phong, trang_thai)
                         VALUES ('$maPhongEsc', '$tenPhongEsc', '$maToaEsc', $sucChuaInt, '$loaiPhongEsc', '$trangThaiEsc')";
            if (mysqli_query($conn, $sqlPhong)) {
                $thongBaoPhong = "<div class = 'alert alert-success'>Thêm phòng học '$tenPhong' thành công!</div>";
            } else {
                $thongBaoPhong = "<div class = 'alert alert-danger'>Lỗi thêm phòng học: " . mysqli_error($conn) . "</div>";
            }
        }
    }

    $dsToa = mysqli_query($conn, "SELECT * FROM toa_nha ORDER BY ma_toa ASC");
?>

<h4 class = "text-primary fw-bold mb-3">THÊM MỚI TÒA NHÀ & PHÒNG HỌC</h4>

<div class = "card p-3 mb-4 bg-light">
    <h6 class = "fw-bold text-primary mb-3">1. Thêm Tòa nhà mới</h6>
    <?php echo $thongBaoToa; ?>
    <form action = "" method = "POST" onsubmit = "return kiemTraFormToa()">
        <div class = "row g-2">
            <div class = "col-md-3">
                <label class = "form-label small fw-bold">Mã tòa <span class = "text-danger">*</span></label>
                <input type = "text" name = "txtMaToa" id = "txtMaToa" class = "form-control form-control-sm" placeholder = "VD: D3">
            </div>
            <div class = "col-md-6">
                <label class = "form-label small fw-bold">Tên tòa nhà <span class = "text-danger">*</span></label>
                <input type = "text" name = "txtTenToa" id = "txtTenToa" class = "form-control form-control-sm" placeholder = "VD: Tòa nhà D3">
            </div>
            <div class = "col-md-3">
                <label class = "form-label small fw-bold">Số tầng <span class = "text-danger">*</span></label>
                <input type = "number" name = "txtSoTang" id = "txtSoTang" class = "form-control form-control-sm" value = "5">
            </div>
        </div>
        <div class = "mt-3">
            <button type = "submit" name = "btnInsertToa" class = "btn btn-sm btn-success">Thêm tòa nhà</button>
        </div>
    </form>
</div>

<div class = "card p-3 bg-light">
    <h6 class = "fw-bold text-primary mb-3">2. Thêm Phòng học mới</h6>
    <?php echo $thongBaoPhong; ?>
    <form action = "" method = "POST" onsubmit = "return kiemTraFormPhong()">
        <div class = "row g-2 mb-2">
            <div class = "col-md-4">
                <label class = "form-label small fw-bold">Mã phòng <span class = "text-danger">*</span></label>
                <input type = "text" name = "txtMaPhong" id = "txtMaPhong" class = "form-control form-control-sm" placeholder = "VD: A103">
            </div>
            <div class = "col-md-8">
                <label class = "form-label small fw-bold">Tên phòng học <span class = "text-danger">*</span></label>
                <input type = "text" name = "txtTenPhong" id = "txtTenPhong" class = "form-control form-control-sm" placeholder = "VD: Phòng học A103">
            </div>
        </div>
        <div class = "row g-2 mb-2">
            <div class = "col-md-6">
                <label class = "form-label small fw-bold">Thuộc tòa nhà <span class = "text-danger">*</span></label>
                <select name = "cboMaToa" id = "cboMaToa" class = "form-select form-select-sm">
                    <?php
                        if ($dsToa && mysqli_num_rows($dsToa) > 0) {
                            while ($t = mysqli_fetch_assoc($dsToa)) {
                                echo "<option value = '{$t['ma_toa']}'>{$t['ma_toa']} - {$t['ten_toa']}</option>";
                            }
                        }
                    ?>
                </select>
            </div>
            <div class = "col-md-6">
                <label class = "form-label small fw-bold">Sức chứa (chỗ ngồi) <span class = "text-danger">*</span></label>
                <input type = "number" name = "txtSucChua" id = "txtSucChua" class = "form-control form-control-sm" value = "60">
            </div>
        </div>
        <div class = "row g-2 mb-3">
            <div class = "col-md-6">
                <label class = "form-label small fw-bold">Loại phòng</label>
                <select name = "cboLoaiPhong" id = "cboLoaiPhong" class = "form-select form-select-sm">
                    <option value = "Phòng lý thuyết">Phòng lý thuyết</option>
                    <option value = "Phòng thực hành">Phòng thực hành</option>
                    <option value = "Hội trường">Hội trường</option>
                </select>
            </div>
            <div class = "col-md-6">
                <label class = "form-label small fw-bold">Trạng thái</label>
                <select name = "cboTrangThai" id = "cboTrangThai" class = "form-select form-select-sm">
                    <option value = "Đang trống">Đang trống</option>
                    <option value = "Đang sử dụng">Đang sử dụng</option>
                    <option value = "Bảo trì">Bảo trì</option>
                </select>
            </div>
        </div>
        <button type = "submit" name = "btnInsertPhong" class = "btn btn-sm btn-primary">Thêm phòng học</button>
        <button type = "reset" class = "btn btn-sm btn-outline-secondary">Làm lại</button>
    </form>
</div>

<script type = "text/javascript">
    function kiemTraFormToa() {
        let maToa = document.getElementById("txtMaToa").value.trim();
        let tenToa = document.getElementById("txtTenToa").value.trim();
        let soTang = document.getElementById("txtSoTang").value.trim();

        if (maToa === "" || tenToa === "" || soTang === "") {
            alert("Vui lòng nhập đầy đủ Mã tòa, Tên tòa và Số tầng!");
            return false;
        }
        if (parseInt(soTang) <= 0) {
            alert("Số tầng phải lớn hơn 0!");
            return false;
        }
        return true;
    }

    function kiemTraFormPhong() {
        let maPhong = document.getElementById("txtMaPhong").value.trim();
        let tenPhong = document.getElementById("txtTenPhong").value.trim();
        let maToa = document.getElementById("cboMaToa").value.trim();
        let sucChua = document.getElementById("txtSucChua").value.trim();

        if (maPhong === "" || tenPhong === "" || maToa === "" || sucChua === "") {
            alert("Vui lòng nhập đầy đủ toàn bộ thông tin phòng học!");
            return false;
        }
        if (parseInt(sucChua) <= 0) {
            alert("Sức chứa phòng học phải lớn hơn 0!");
            return false;
        }
        return true;
    }
</script>