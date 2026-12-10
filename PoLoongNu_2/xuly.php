
<?php

// Tạo interface Notification
interface Notification {
    public function send(string $msg): void;
}

// Class gửi Email
class EmailNotification implements Notification {
    public function send(string $msg): void {
        echo "Gửi Email thành công!";
    }
}

// Class gửi SMS
class SMSNotification implements Notification {
    public function send(string $msg): void {
        echo "Gửi SMS thành công!";
    }
}

// Nhận dữ liệu từ form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $phuongthuc = $_POST["phuongthuc"];
    $noidung = trim($_POST["noidung"]);

    // Kiểm tra phương thức gửi
    if ($phuongthuc == "email") {
        $notification = new EmailNotification();
        $tenPhuongThuc = "Email";
    } elseif ($phuongthuc == "sms") {
        $notification = new SMSNotification();
        $tenPhuongThuc = "SMS";
    } else {
        exit("Phương thức gửi không hợp lệ!");
    }

    // Thực hiện gửi thông báo
    ob_start();
    $notification->send($noidung);
    $ketQua = ob_get_clean();

    // Chuyển sang trang kết quả
    require "ketqua.php";

} else {
    header("Location: index.php");
    exit;
}

?>
