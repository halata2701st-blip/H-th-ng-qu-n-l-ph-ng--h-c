<<<<<<< HEAD
<?php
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
?>
<h4 class = "text-primary fw-bold mb-3">DANH SÁCH & TÌM KIẾM NGƯỜI DÙNG</h4>
<form action = "index.php" method = "GET" class = "row g-2 mb-3">
    <input type = "hidden" name = "page" value = "user_search">
    <div class = "col-sm-8">
        <input type = "text" name = "txtTuKhoa" class = "form-control" value = "<?php echo htmlspecialchars($tuKhoa); ?>" placeholder = "Nhập tên đăng nhập, họ tên, vai trò, đơn vị...">
    </div>
    <div class = "col-sm-4 d-flex gap-2">
        <button type = "submit" class = "btn btn-primary w-100">Tìm kiếm</button>
        <a href = "index.php?page=user_search" class = "btn btn-outline-secondary">Tất cả</a>
    </div>
</form>

<div class = "table-responsive">
    <table class = "table table-bordered table-hover align-middle">
        <thead class = "table-light">
            <tr>
                <th>ID</th>
                <th>Tên đăng nhập</th>
                <th>Họ và tên</th>
                <th>Vai trò</th>
                <th>Đơn vị</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>{$row['id_nguoi_dung']}</td>";
                        echo "<td><b>{$row['ten_dang_nhap']}</b></td>";
                        echo "<td>{$row['ho_ten']}</td>";
                        echo "<td>{$row['vai_tro']}</td>";
                        echo "<td>{$row['don_vi']}</td>";
                        echo "<td>{$row['email']}</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan = '6' class = 'text-center text-muted'>Không tìm thấy người dùng nào!</td></tr>";
                }
            ?>
        </tbody>
    </table>
=======
<?php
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
?>
<h4 class = "text-primary fw-bold mb-3">DANH SÁCH & TÌM KIẾM NGƯỜI DÙNG</h4>
<form action = "index.php" method = "GET" class = "row g-2 mb-3">
    <input type = "hidden" name = "page" value = "user_search">
    <div class = "col-sm-8">
        <input type = "text" name = "txtTuKhoa" class = "form-control" value = "<?php echo htmlspecialchars($tuKhoa); ?>" placeholder = "Nhập tên đăng nhập, họ tên, vai trò, đơn vị...">
    </div>
    <div class = "col-sm-4 d-flex gap-2">
        <button type = "submit" class = "btn btn-primary w-100">Tìm kiếm</button>
        <a href = "index.php?page=user_search" class = "btn btn-outline-secondary">Tất cả</a>
    </div>
</form>

<div class = "table-responsive">
    <table class = "table table-bordered table-hover align-middle">
        <thead class = "table-light">
            <tr>
                <th>ID</th>
                <th>Tên đăng nhập</th>
                <th>Họ và tên</th>
                <th>Vai trò</th>
                <th>Đơn vị</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>{$row['id_nguoi_dung']}</td>";
                        echo "<td><b>{$row['ten_dang_nhap']}</b></td>";
                        echo "<td>{$row['ho_ten']}</td>";
                        echo "<td>{$row['vai_tro']}</td>";
                        echo "<td>{$row['don_vi']}</td>";
                        echo "<td>{$row['email']}</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan = '6' class = 'text-center text-muted'>Không tìm thấy người dùng nào!</td></tr>";
                }
            ?>
        </tbody>
    </table>
>>>>>>> master
</div>