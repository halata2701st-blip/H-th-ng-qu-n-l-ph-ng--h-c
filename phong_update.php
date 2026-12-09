<?php
    $thongBao = "";

    if (isset($_POST['btnUpdatePhong'])) {
        $maPhong = isset($_POST['txtMaPhong']) ? trim($_POST['txtMaPhong']) : '';
        $tenPhong = isset($_POST['txtTenPhong']) ? trim($_POST['txtTenPhong']) : '';
        $maToaPost = isset($_POST['cboMaToa']) ? trim($_POST['cboMaToa']) : '';
        $sucChua = isset($_POST['txtSucChua']) ? (int)$_POST['txtSucChua'] : 0;
        $loaiPhongPost = isset($_POST['cboLoaiPhong']) ? trim($_POST['cboLoaiPhong']) : '';
        $trangThaiPost = isset($_POST['cboTrangThai']) ? trim($_POST['cboTrangThai']) : '';

        if ($tenPhong === '' || $sucChua <= 0) {
            $thongBao = "<div class = 'alert alert-danger'>Tên phòng không được trống và sức chứa phải lớn hơn 0!</div>";
        } else {
            $mpEsc = mysqli_real_escape_string($conn, $maPhong);
            $tpEsc = mysqli_real_escape_string($conn, $tenPhong);
            $mtEsc = mysqli_real_escape_string($conn, $maToaPost);
            $lpEsc = mysqli_real_escape_string($conn, $loaiPhongPost);
            $ttEsc = mysqli_real_escape_string($conn, $trangThaiPost);

            $sqlUpdate = "UPDATE phong_hoc
                          SET ten_phong = '$tpEsc',
                              ma_toa = '$mtEsc',
                              suc_chua = $sucChua,
                              loai_phong = '$lpEsc',
                              trang_thai = '$ttEsc'
                          WHERE ma_phong = '$mpEsc'";

            if (mysqli_query($conn, $sqlUpdate)) {
                $thongBao = "<div class = 'alert alert-success'>Cập nhật phòng học '$maPhong' thành công!</div>";
            } else {
                $thongBao = "<div class = 'alert alert-danger'>Lỗi cập nhật phòng: " . mysqli_error($conn) . "</div>";
            }
        }
    }

    if (isset($_POST['btnUpdateToa'])) {
        $maToaEdit = isset($_POST['txtMaToa']) ? trim($_POST['txtMaToa']) : '';
        $tenToaEdit = isset($_POST['txtTenToa']) ? trim($_POST['txtTenToa']) : '';
        $soTangEdit = isset($_POST['txtSoTang']) ? (int)$_POST['txtSoTang'] : 0;

        if ($tenToaEdit === '' || $soTangEdit <= 0) {
            $thongBao = "<div class = 'alert alert-danger'>Tên tòa không được trống và số tầng phải lớn hơn 0!</div>";
        } else {
            $mteEsc = mysqli_real_escape_string($conn, $maToaEdit);
            $tteEsc = mysqli_real_escape_string($conn, $tenToaEdit);
            $sqlUpToa = "UPDATE toa_nha SET ten_toa = '$tteEsc', so_tang = $soTangEdit WHERE ma_toa = '$mteEsc'";
            if (mysqli_query($conn, $sqlUpToa)) {
                $thongBao = "<div class = 'alert alert-success'>Cập nhật tòa nhà '$maToaEdit' thành công!</div>";
            } else {
                $thongBao = "<div class = 'alert alert-danger'>Lỗi cập nhật tòa nhà: " . mysqli_error($conn) . "</div>";
            }
        }
    }

    $dsToaArr = array();
    $resToa = mysqli_query($conn, "SELECT * FROM toa_nha ORDER BY ma_toa ASC");
    if ($resToa) {
        while ($t = mysqli_fetch_assoc($resToa)) {
            $dsToaArr[] = $t;
        }
    }

    $tuKhoa = isset($_GET['txtTuKhoa']) ? trim($_GET['txtTuKhoa']) : '';
    $maToa = isset($_GET['cboMaToa']) ? trim($_GET['cboMaToa']) : '';
    $loaiPhong = isset($_GET['cboLoaiPhong']) ? trim($_GET['cboLoaiPhong']) : '';
    $trangThai = isset($_GET['cboTrangThai']) ? trim($_GET['cboTrangThai']) : '';

    $sql = "SELECT * FROM phong_hoc WHERE 1 = 1";
    if ($tuKhoa !== '') {
        $kw = mysqli_real_escape_string($conn, $tuKhoa);
        $sql .= " AND (ma_phong LIKE '%$kw%' OR ten_phong LIKE '%$kw%')";
    }
    if ($maToa !== '') {
        $toaEsc = mysqli_real_escape_string($conn, $maToa);
        $sql .= " AND ma_toa = '$toaEsc'";
    }
    if ($loaiPhong !== '') {
        $loaiEsc = mysqli_real_escape_string($conn, $loaiPhong);
        $sql .= " AND loai_phong = '$loaiEsc'";
    }
    if ($trangThai !== '') {
        $ttEsc = mysqli_real_escape_string($conn, $trangThai);
        $sql .= " AND trang_thai = '$ttEsc'";
    }
    $sql .= " ORDER BY ma_toa ASC, ma_phong ASC";

    $result = mysqli_query($conn, $sql);
    $dsLoai = array("Phòng lý thuyết", "Phòng thực hành", "Hội trường");
    $dsTrangThai = array("Đang trống", "Đang sử dụng", "Bảo trì");
?>

<style type = "text/css">
    .card-edit-hover {
        transition: box-shadow 0.2s ease;
    }
    .card-edit-hover:hover {
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
    }
</style>

<h4 class = "text-primary fw-bold mb-3">CẬP NHẬT TÒA NHÀ & PHÒNG HỌC</h4>
<?php echo $thongBao; ?>

<form action = "index.php" method = "GET" class = "card p-3 mb-3 bg-light">
    <input type = "hidden" name = "page" value = "phong_update">
    <div class = "row g-2 mb-2">
        <div class = "col-md-4">
            <input type = "text" name = "txtTuKhoa" class = "form-control form-control-sm" value = "<?php echo htmlspecialchars($tuKhoa); ?>" placeholder = "Mã hoặc tên phòng...">
        </div>
        <div class = "col-md-3">
            <select name = "cboMaToa" class = "form-select form-select-sm">
                <option value = "">-- Tòa nhà --</option>
                <?php
                    foreach ($dsToaArr as $t) {
                        $sel = ($t['ma_toa'] === $maToa) ? "selected" : "";
                        echo "<option value = '{$t['ma_toa']}' $sel>{$t['ma_toa']}</option>";
                    }
                ?>
            </select>
        </div>
        <div class = "col-md-3">
            <select name = "cboLoaiPhong" class = "form-select form-select-sm">
                <option value = "">-- Loại phòng --</option>
                <?php
                    foreach ($dsLoai as $lp) {
                        $sel = ($lp === $loaiPhong) ? "selected" : "";
                        echo "<option value = '$lp' $sel>$lp</option>";
                    }
                ?>
            </select>
        </div>
        <div class = "col-md-2">
            <select name = "cboTrangThai" class = "form-select form-select-sm">
                <option value = "">-- Trạng thái --</option>
                <?php
                    foreach ($dsTrangThai as $tt) {
                        $sel = ($tt === $trangThai) ? "selected" : "";
                        echo "<option value = '$tt' $sel>$tt</option>";
                    }
                ?>
            </select>
        </div>
    </div>
    <div class = "d-flex gap-2">
        <button type = "submit" class = "btn btn-sm btn-primary">Tìm kiếm</button>
        <a href = "index.php?page=phong_update" class = "btn btn-sm btn-outline-secondary">Hiển thị tất cả</a>
    </div>
</form>

<h6 class = "fw-bold text-secondary mb-2">Danh sách Phòng học (Mỗi bản ghi 1 form chỉnh sửa)</h6>
<?php
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
?>
<div class = "card p-3 mb-3 bg-light card-edit-hover">
    <form action = "" method = "POST" onsubmit = "return kiemTraSuaPhong(this)">
        <div class = "row g-2">
            <div class = "col-md-4">
                <label class = "form-label small fw-bold">Mã phòng</label>
                <input type = "text" name = "txtMaPhong" class = "form-control form-control-sm" value = "<?php echo htmlspecialchars($row['ma_phong']); ?>" readonly>
            </div>
            <div class = "col-md-8">
                <label class = "form-label small fw-bold">Tên phòng</label>
                <input type = "text" name = "txtTenPhong" class = "form-control form-control-sm" value = "<?php echo htmlspecialchars($row['ten_phong']); ?>">
            </div>
            <div class = "col-md-4">
                <label class = "form-label small fw-bold">Tòa nhà</label>
                <select name = "cboMaToa" class = "form-select form-select-sm">
                    <?php
                        foreach ($dsToaArr as $t) {
                            $sel = ($t['ma_toa'] === $row['ma_toa']) ? "selected" : "";
                            echo "<option value = '{$t['ma_toa']}' $sel>{$t['ma_toa']} - {$t['ten_toa']}</option>";
                        }
                    ?>
                </select>
            </div>
            <div class = "col-md-2">
                <label class = "form-label small fw-bold">Sức chứa</label>
                <input type = "number" name = "txtSucChua" class = "form-control form-control-sm" value = "<?php echo $row['suc_chua']; ?>">
            </div>
            <div class = "col-md-3">
                <label class = "form-label small fw-bold">Loại phòng</label>
                <select name = "cboLoaiPhong" class = "form-select form-select-sm">
                    <?php
                        foreach ($dsLoai as $lp) {
                            $sel = ($lp === $row['loai_phong']) ? "selected" : "";
                            echo "<option value = '$lp' $sel>$lp</option>";
                        }
                    ?>
                </select>
            </div>
            <div class = "col-md-3">
                <label class = "form-label small fw-bold">Trạng thái</label>
                <select name = "cboTrangThai" class = "form-select form-select-sm">
                    <?php
                        foreach ($dsTrangThai as $tt) {
                            $sel = ($tt === $row['trang_thai']) ? "selected" : "";
                            echo "<option value = '$tt' $sel>$tt</option>";
                        }
                    ?>
                </select>
            </div>
        </div>
        <div class = "mt-2 text-end">
            <button type = "submit" name = "btnUpdatePhong" class = "btn btn-sm btn-success">Cập nhật</button>
            <a href = "index.php?page=phong_delete&ma_phong=<?php echo urlencode($row['ma_phong']); ?>" class = "btn btn-sm btn-danger" onclick = "return confirm('Bạn có chắc muốn xóa phòng <?php echo htmlspecialchars($row['ma_phong']); ?>?');">Xóa</a>
        </div>
    </form>
</div>
<?php
        }
    } else {
        echo "<div class = 'alert alert-secondary text-center'>Không có phòng học nào phù hợp!</div>";
    }
?>

<hr class = "my-4">
<h6 class = "fw-bold text-secondary mb-2">Danh sách Tòa nhà (Mỗi bản ghi 1 form chỉnh sửa)</h6>
<?php
    if (count($dsToaArr) > 0) {
        foreach ($dsToaArr as $t) {
?>
<div class = "card p-3 mb-2 bg-light card-edit-hover">
    <form action = "" method = "POST" onsubmit = "return kiemTraSuaToa(this)">
        <div class = "row g-2 align-items-end">
            <div class = "col-md-3">
                <label class = "form-label small fw-bold">Mã tòa</label>
                <input type = "text" name = "txtMaToa" class = "form-control form-control-sm" value = "<?php echo htmlspecialchars($t['ma_toa']); ?>" readonly>
            </div>
            <div class = "col-md-4">
                <label class = "form-label small fw-bold">Tên tòa nhà</label>
                <input type = "text" name = "txtTenToa" class = "form-control form-control-sm" value = "<?php echo htmlspecialchars($t['ten_toa']); ?>">
            </div>
            <div class = "col-md-2">
                <label class = "form-label small fw-bold">Số tầng</label>
                <input type = "number" name = "txtSoTang" class = "form-control form-control-sm" value = "<?php echo $t['so_tang']; ?>">
            </div>
            <div class = "col-md-3 text-end">
                <button type = "submit" name = "btnUpdateToa" class = "btn btn-sm btn-success">Cập nhật</button>
                <a href = "index.php?page=phong_delete&ma_toa=<?php echo urlencode($t['ma_toa']); ?>" class = "btn btn-sm btn-danger" onclick = "return confirm('Bạn có chắc muốn xóa tòa nhà <?php echo htmlspecialchars($t['ma_toa']); ?>?');">Xóa</a>
            </div>
        </div>
    </form>
</div>
<?php
        }
    }
?>

<script type = "text/javascript">
    function kiemTraSuaPhong(form) {
        let tenPhong = form.txtTenPhong.value.trim();
        let sucChua = form.txtSucChua.value.trim();

        if (tenPhong === "" || sucChua === "") {
            alert("Tên phòng và sức chứa không được để trống!");
            return false;
        }
        if (parseInt(sucChua) <= 0) {
            alert("Sức chứa phải lớn hơn 0!");
            return false;
        }
        return true;
    }

    function kiemTraSuaToa(form) {
        let tenToa = form.txtTenToa.value.trim();
        let soTang = form.txtSoTang.value.trim();

        if (tenToa === "" || soTang === "") {
            alert("Tên tòa nhà và số tầng không được để trống!");
            return false;
        }
        if (parseInt(soTang) <= 0) {
            alert("Số tầng phải lớn hơn 0!");
            return false;
        }
        return true;
    }
</script>

