<<<<<<< HEAD
<?php
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = mysqli_connect("localhost", "root", "", "quan");
    if (!$conn) {
        die("Kết nối CSDL thất bại: " . mysqli_connect_error());
    }
    mysqli_set_charset($conn, "utf8mb4");
=======
<?php
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = mysqli_connect("localhost", "root", "", "quan");
    if (!$conn) {
        die("Kết nối CSDL thất bại: " . mysqli_connect_error());
    }
    mysqli_set_charset($conn, "utf8mb4");
>>>>>>> master
?>