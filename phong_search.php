<?php
    $tuKhoa = isset($_GET['txtTuKhoa']) ? trim($_GET['txtTuKhoa']) : '';
    $maToa = isset($_GET['cboMaToa']) ? trim($_GET['cboMaToa']) : '';
    $loaiPhong = isset($_GET['cboLoaiPhong']) ? trim($_GET['cboLoaiPhong']) : '';
    $trangThai = isset($_GET['cboTrangThai']) ? trim($_GET['cboTrangThai']) : '';

    $sql = "SELECT phong_hoc.*, toa_nha.ten_toa, toa_nha.so_tang
            FROM phong_hoc
            LEFT JOIN toa_nha ON phong_hoc.ma_toa = toa_nha.ma_toa
            WHERE 1 = 1";

    if ($tuKhoa !== '') {
        $kw = mysqli_real_escape_string($conn, $tuKhoa);
        $sql .= " AND (phong_hoc.ma_phong LIKE '%$kw%' OR phong_hoc.ten_phong LIKE '%$kw%')";
    }
    if ($maToa !== '') {
        $toaEsc = mysqli_real_escape_string($conn, $maToa);
        $sql .= " AND phong_hoc.ma_toa = '$toaEsc'";
    }
    if ($loaiPhong !== '') {
        $loaiEsc = mysqli_real_escape_string($conn, $loaiPhong);
        $sql .= " AND phong_hoc.loai_phong = '$loaiEsc'";
    }
    if ($trangThai !== '') {
        $ttEsc = mysqli_real_escape_string($conn, $trangThai);
        $sql .= " AND phong_hoc.trang_thai = '$ttEsc'";
    }

    $sql .= " ORDER BY phong_hoc.ma_toa ASC, phong_hoc.ma_phong ASC";
    $result = mysqli_query($conn, $sql);
    $dsToa = mysqli_query($conn, "SELECT * FROM toa_nha ORDER BY ma_toa ASC");
    $dsLoai = array("Phòng lý thuyết", "Phòng thực hành", "Hội trường");
    $dsTrangThai = array("Đang trống", "Đang sử dụng", "Bảo trì");
?>

<style type = "text/css">
    .table-phong-hover tbody tr {
        transition: background-color 0.2s ease;
    }
    .table-phong-hover tbody tr:hover {
        background-color: #eef5ff;
    }
</style>

<h4 class = "text-primary fw-bold mb-3">TÌM KIẾM ĐA TIÊU CHÍ & DANH SÁCH PHÒNG HỌC</h4>

<form action = "index.php" method = "GET" class = "card p-3 mb-3 bg-light">
    <input type = "hidden" name = "page" value = "phong_search">
    <div class = "row g-2 mb-2">
        <div class = "col-md-6">
            <label class = "form-label small fw-bold">Mã phòng / Tên phòng</label>
            <input type = "text" name = "txtTuKhoa" class = "form-control form-control-sm" value = "<?php echo htmlspecialchars($tuKhoa); ?>" placeholder = "Nhập mã hoặc tên phòng...">
        </div>
        <div class = "col-md-6">
            <label class = "form-label small fw-bold">Tòa nhà</label>
            <select name = "cboMaToa" class = "form-select form-select-sm">
                <option value = "">-- Tất cả tòa nhà --</option>
                <?php
                    if ($dsToa) {
                        while ($t = mysqli_fetch_assoc($dsToa)) {
                            $sel = ($t['ma_toa'] === $maToa) ? "selected" : "";
                            echo "<option value = '{$t['ma_toa']}' $sel>{$t['ma_toa']} - {$t['ten_toa']}</option>";
                        }
                    }
                ?>
            </select>
        </div>
    </div>
    <div class = "row g-2 mb-3">
        <div class = "col-md-6">
            <label class = "form-label small fw-bold">Loại phòng</label>
            <select name = "cboLoaiPhong" class = "form-select form-select-sm">
                <option value = "">-- Tất cả loại phòng --</option>
                <?php
                    foreach ($dsLoai as $lp) {
                        $sel = ($lp === $loaiPhong) ? "selected" : "";
                        echo "<option value = '$lp' $sel>$lp</option>";
                    }
                ?>
            </select>
        </div>
        <div class = "col-md-6">
            <label class = "form-label small fw-bold">Trạng thái</label>
            <select name = "cboTrangThai" class = "form-select form-select-sm">
                <option value = "">-- Tất cả trạng thái --</option>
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
        <a href = "index.php?page=phong_search" class = "btn btn-sm btn-outline-secondary">Hiển thị tất cả</a>
    </div>
</form>

<div class = "table-responsive">
    <table class = "table table-bordered table-phong-hover align-middle">
        <thead class = "table-primary">
            <tr>
                <th>Mã phòng</th>
                <th>Tên phòng</th>
                <th>Tòa nhà</th>
                <th>Sức chứa</th>
                <th>Loại phòng</th>
                <th>Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            <?php
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $badgeColor = "bg-secondary";
                        if ($row['trang_thai'] === 'Đang trống') {
                            $badgeColor = "bg-success";
                        } elseif ($row['trang_thai'] === 'Đang sử dụng') {
                            $badgeColor = "bg-warning text-dark";
                        } elseif ($row['trang_thai'] === 'Bảo trì') {
                            $badgeColor = "bg-danger";
                        }

                        echo "<tr>";
                        echo "<td><b>{$row['ma_phong']}</b></td>";
                        echo "<td>{$row['ten_phong']}</td>";
                        echo "<td>{$row['ma_toa']} ({$row['ten_toa']})</td>";
                        echo "<td>{$row['suc_chua']} chỗ</td>";
                        echo "<td>{$row['loai_phong']}</td>";
                        echo "<td><span class = 'badge $badgeColor'>{$row['trang_thai']}</span></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan = '6' class = 'text-center text-muted'>Không tìm thấy phòng học nào!</td></tr>";
                }
            ?>
        </tbody>
    </table>
</div>