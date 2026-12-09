<?php
    $thongBao = "";

    $maPhongXoa = "";
    if (isset($_GET['ma_phong'])) {
        $maPhongXoa = trim($_GET['ma_phong']);
    } elseif (isset($_POST['btnDeletePhong']) && isset($_POST['txtMaPhong'])) {
        $maPhongXoa = trim($_POST['txtMaPhong']);
    }

    if ($maPhongXoa !== '') {
        $mpEsc = mysqli_real_escape_string($conn, $maPhongXoa);
        $sqlDelPhong = "DELETE FROM phong_hoc WHERE ma_phong = '$mpEsc'";
        if (mysqli_query($conn, $sqlDelPhong)) {
            $thongBao = "<div class = 'alert alert-success'>Đã xóa phòng học '$maPhongXoa' thành công!</div>";
        } else {
            $thongBao = "<div class = 'alert alert-danger'>Không thể xóa phòng '$maPhongXoa' (có thể phòng đang có thiết bị hoặc lịch mượn): " . mysqli_error($conn) . "</div>";
        }
    }

    $maToaXoa = "";
    if (isset($_GET['ma_toa'])) {
        $maToaXoa = trim($_GET['ma_toa']);
    } elseif (isset($_POST['btnDeleteToa']) && isset($_POST['txtMaToa'])) {
        $maToaXoa = trim($_POST['txtMaToa']);
    }

    if ($maToaXoa !== '') {
        $mtEsc = mysqli_real_escape_string($conn, $maToaXoa);
        $sqlDelToa = "DELETE FROM toa_nha WHERE ma_toa = '$mtEsc'";
        if (mysqli_query($conn, $sqlDelToa)) {
            $thongBao = "<div class = 'alert alert-success'>Đã xóa tòa nhà '$maToaXoa' thành công!</div>";
        } else {
            $thongBao = "<div class = 'alert alert-danger'>Không thể xóa tòa nhà '$maToaXoa' (cần xóa hết phòng thuộc tòa nhà này trước): " . mysqli_error($conn) . "</div>";
        }
    }

    $resPhong = mysqli_query($conn, "SELECT phong_hoc.*, toa_nha.ten_toa FROM phong_hoc LEFT JOIN toa_nha ON phong_hoc.ma_toa = toa_nha.ma_toa ORDER BY ma_toa ASC, ma_phong ASC");
    $resToa = mysqli_query($conn, "SELECT * FROM toa_nha ORDER BY ma_toa ASC");
?>

<h4 class = "text-primary fw-bold mb-3">XÓA PHÒNG HỌC & TÒA NHÀ</h4>
<?php echo $thongBao; ?>

<h6 class = "fw-bold text-secondary mb-2">1. Danh sách Phòng học</h6>
<div class = "table-responsive mb-4">
    <table class = "table table-bordered table-hover align-middle">
        <thead class = "table-light">
            <tr>
                <th>Mã phòng</th>
                <th>Tên phòng</th>
                <th>Tòa nhà</th>
                <th>Sức chứa</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php
                if ($resPhong && mysqli_num_rows($resPhong) > 0) {
                    while ($row = mysqli_fetch_assoc($resPhong)) {
                        echo "<tr>";
                        echo "<td><b>{$row['ma_phong']}</b></td>";
                        echo "<td>{$row['ten_phong']}</td>";
                        echo "<td>{$row['ma_toa']}</td>";
                        echo "<td>{$row['suc_chua']}</td>";
                        echo "<td>{$row['trang_thai']}</td>";
                        echo "<td class = 'text-center'>
                                <form action = 'index.php?page=phong_delete' method = 'POST' class = 'm-0'>
                                    <input type = 'hidden' name = 'txtMaPhong' value = '" . htmlspecialchars($row['ma_phong']) . "'>
                                    <button type = 'submit' name = 'btnDeletePhong' class = 'btn btn-sm btn-danger' onclick = \"return confirm('Xác nhận xóa phòng {$row['ma_phong']}?');\">Xóa</button>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan = '6' class = 'text-center text-muted'>Chưa có phòng học nào!</td></tr>";
                }
            ?>
        </tbody>
    </table>
</div>

<h6 class = "fw-bold text-secondary mb-2">2. Danh sách Tòa nhà</h6>
<div class = "table-responsive">
    <table class = "table table-bordered table-hover align-middle">
        <thead class = "table-light">
            <tr>
                <th>Mã tòa</th>
                <th>Tên tòa nhà</th>
                <th>Số tầng</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php
                if ($resToa && mysqli_num_rows($resToa) > 0) {
                    while ($t = mysqli_fetch_assoc($resToa)) {
                        echo "<tr>";
                        echo "<td><b>{$t['ma_toa']}</b></td>";
                        echo "<td>{$t['ten_toa']}</td>";
                        echo "<td>{$t['so_tang']}</td>";
                        echo "<td class = 'text-center'>
                                <form action = 'index.php?page=phong_delete' method = 'POST' class = 'm-0'>
                                    <input type = 'hidden' name = 'txtMaToa' value = '" . htmlspecialchars($t['ma_toa']) . "'>
                                    <button type = 'submit' name = 'btnDeleteToa' class = 'btn btn-sm btn-danger' onclick = \"return confirm('Xác nhận xóa tòa nhà {$t['ma_toa']}?');\">Xóa</button>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan = '4' class = 'text-center text-muted'>Chưa có tòa nhà nào!</td></tr>";
                }
            ?>
        </tbody>
    </table>
</div>