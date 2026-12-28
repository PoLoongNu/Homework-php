<?php
    $host = "localhost";
    $user = "root";
    $password = "";   // XAMPP mặc định để trống
    $database = "fashion_mylishop";

    // Tạo kết nối
    $conn = mysqli_connect($host, $user, $password, $database);

    // Kiểm tra kết nối trước khi dùng $conn
    if (!$conn) {
        die("Kết nối thất bại: " . mysqli_connect_error());
    }

    mysqli_set_charset($conn, 'utf8mb4');
?>