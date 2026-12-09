<<<<<<< HEAD
<?php
    session_start();
    ob_start();
    include("connect.php");
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset = "utf-8">
        <meta name = "viewport" content = "width=device-width, initial-scale=1">
        <title>Hệ thống quản lý phòng học</title>
        <link href = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel = "stylesheet">
        <style type = "text/css">
            * {
                font-family: Arial, sans-serif;
            }
            body {
                background-color: #f4f6f9;
            }
            .box-panel {
                background-color: #ffffff;
                border: 1px solid #dee2e6;
                border-radius: 8px;
                padding: 18px;
            }
            .menu-link-hover {
                transition: background-color 0.2s ease, padding-left 0.2s ease;
                border-radius: 5px;
            }
            .menu-link-hover:hover {
                background-color: #e9f2ff;
                padding-left: 12px;
            }
        </style>
    </head>
    <body>
        <div class = "container-fluid px-4 my-3">
            <header class = "box-panel mb-3">
                <?php
                    include("header.php");
                ?>
            </header>

            <div class = "row g-3">
                <div class = "col-lg-3 col-md-4">
                    <div class = "box-panel h-100">
                        <?php
                            include("menuleft.php");
                        ?>
                    </div>
                </div>

                <div class = "col-lg-6 col-md-8">
                    <div class = "box-panel h-100">
                        <?php
                            include("content.php");
                        ?>
                    </div>
                </div>

                <div class = "col-lg-3 col-md-12">
                    <div class = "box-panel h-100">
                        <?php
                            include("menuright.php");
                        ?>
                    </div>
                </div>
            </div>

            <footer class = "box-panel mt-3 text-center bg-dark text-white">
                <?php
                    include("footer.php");
                ?>
            </footer>
        </div>
    </body>
</html>
<?php
    mysqli_close($conn);
=======
<?php
    session_start();
    ob_start();
    include("connect.php");
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset = "utf-8">
        <meta name = "viewport" content = "width=device-width, initial-scale=1">
        <title>Hệ thống quản lý phòng học</title>
        <link href = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel = "stylesheet">
        <style type = "text/css">
            * {
                font-family: Arial, sans-serif;
            }
            body {
                background-color: #f4f6f9;
            }
            .box-panel {
                background-color: #ffffff;
                border: 1px solid #dee2e6;
                border-radius: 8px;
                padding: 18px;
            }
            .menu-link-hover {
                transition: background-color 0.2s ease, padding-left 0.2s ease;
                border-radius: 5px;
            }
            .menu-link-hover:hover {
                background-color: #e9f2ff;
                padding-left: 12px;
            }
        </style>
    </head>
    <body>
        <div class = "container-fluid px-4 my-3">
            <header class = "box-panel mb-3">
                <?php
                    include("header.php");
                ?>
            </header>

            <div class = "row g-3">
                <div class = "col-lg-3 col-md-4">
                    <div class = "box-panel h-100">
                        <?php
                            include("menuleft.php");
                        ?>
                    </div>
                </div>

                <div class = "col-lg-6 col-md-8">
                    <div class = "box-panel h-100">
                        <?php
                            include("content.php");
                        ?>
                    </div>
                </div>

                <div class = "col-lg-3 col-md-12">
                    <div class = "box-panel h-100">
                        <?php
                            include("menuright.php");
                        ?>
                    </div>
                </div>
            </div>

            <footer class = "box-panel mt-3 text-center bg-dark text-white">
                <?php
                    include("footer.php");
                ?>
            </footer>
        </div>
    </body>
</html>
<?php
    mysqli_close($conn);
>>>>>>> master
?>