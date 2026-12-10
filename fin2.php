<?php
$fullname = $_COOKIE["fullname"] ?? ($_GET["fullname"] ?? "");
$email    = $_COOKIE["email"] ?? ($_GET["email"] ?? "");
$address  = $_COOKIE["address"] ?? ($_GET["address"] ?? "");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết khách hàng</title>
</head>
<body>
    <h2>Thông tin khách hàng</h2>
    <p><strong>Fullname:</strong> <?php echo htmlspecialchars($fullname); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
    <p><strong>Address:</strong> <?php echo htmlspecialchars($address); ?></p>
    <a href="fin.php">Quay lại</a>
</body>
</html>