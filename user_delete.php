<<<<<<< HEAD
<?php
    $thongBao = "";
    $idXoa = 0;

    if (isset($_GET['id'])) {
        $idXoa = (int)$_GET['id'];
    } elseif (isset($_POST['btnDeleteUser']) && isset($_POST['txtId'])) {
        $idXoa = (int)$_POST['txtId'];
    }

    if ($idXoa > 0) {
        if (isset($_SESSION['id_nguoi_dung']) && (int)$_SESSION['id_nguoi_dung'] === $idXoa) {
            $thongBao = "<div class = 'alert alert-warning'>Không thể tự xóa tài khoản đang đăng nhập!</div>";
        } else {
            $sqlDelete = "DELETE FROM nguoi_dung WHERE id_nguoi_dung = $idXoa";
            if (mysqli_query($conn, $sqlDelete)) {
                $thongBao = "<div class = 'alert alert-success'>Đã xóa người dùng ID #$idXoa thành công!</div>";
            } else {
                $thongBao = "<div class = 'alert alert-danger'>Không thể xóa người dùng: " . mysqli_error($conn) . "</div>";
            }
        }
    }

    $result = mysqli_query($conn, "SELECT * FROM nguoi_dung");
?>
<h4 class = "text-primary fw-bold mb-3">XÓA NGƯỜI DÙNG</h4>
<?php echo $thongBao; ?>
<div class = "table-responsive">
    <table class = "table table-bordered table-hover align-middle">
        <thead class = "table-light">
            <tr>
                <th>ID</th>
                <th>Tên đăng nhập</th>
                <th>Họ và tên</th>
                <th>Vai trò</th>
                <th>Thao tác</th>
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
                        echo "<td class = 'text-center'>
                                <form action = 'index.php?page=user_delete' method = 'POST' class = 'm-0'>
                                    <input type = 'hidden' name = 'txtId' value = '{$row['id_nguoi_dung']}'>
                                    <button type = 'submit' name = 'btnDeleteUser' class = 'btn btn-sm btn-danger' onclick = \"return confirm('Xác nhận xóa tài khoản {$row['ten_dang_nhap']}?');\">Xóa</button>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan = '5' class = 'text-center text-muted'>Chưa có người dùng nào!</td></tr>";
                }
            ?>
        </tbody>
    </table>
=======
<?php
    $thongBao = "";
    $idXoa = 0;

    if (isset($_GET['id'])) {
        $idXoa = (int)$_GET['id'];
    } elseif (isset($_POST['btnDeleteUser']) && isset($_POST['txtId'])) {
        $idXoa = (int)$_POST['txtId'];
    }

    if ($idXoa > 0) {
        if (isset($_SESSION['id_nguoi_dung']) && (int)$_SESSION['id_nguoi_dung'] === $idXoa) {
            $thongBao = "<div class = 'alert alert-warning'>Không thể tự xóa tài khoản đang đăng nhập!</div>";
        } else {
            $sqlDelete = "DELETE FROM nguoi_dung WHERE id_nguoi_dung = $idXoa";
            if (mysqli_query($conn, $sqlDelete)) {
                $thongBao = "<div class = 'alert alert-success'>Đã xóa người dùng ID #$idXoa thành công!</div>";
            } else {
                $thongBao = "<div class = 'alert alert-danger'>Không thể xóa người dùng: " . mysqli_error($conn) . "</div>";
            }
        }
    }

    $result = mysqli_query($conn, "SELECT * FROM nguoi_dung");
?>
<h4 class = "text-primary fw-bold mb-3">XÓA NGƯỜI DÙNG</h4>
<?php echo $thongBao; ?>
<div class = "table-responsive">
    <table class = "table table-bordered table-hover align-middle">
        <thead class = "table-light">
            <tr>
                <th>ID</th>
                <th>Tên đăng nhập</th>
                <th>Họ và tên</th>
                <th>Vai trò</th>
                <th>Thao tác</th>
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
                        echo "<td class = 'text-center'>
                                <form action = 'index.php?page=user_delete' method = 'POST' class = 'm-0'>
                                    <input type = 'hidden' name = 'txtId' value = '{$row['id_nguoi_dung']}'>
                                    <button type = 'submit' name = 'btnDeleteUser' class = 'btn btn-sm btn-danger' onclick = \"return confirm('Xác nhận xóa tài khoản {$row['ten_dang_nhap']}?');\">Xóa</button>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan = '5' class = 'text-center text-muted'>Chưa có người dùng nào!</td></tr>";
                }
            ?>
        </tbody>
    </table>
>>>>>>> master
</div>