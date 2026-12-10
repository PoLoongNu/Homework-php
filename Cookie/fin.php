<?php
$expire = time() + 3600;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST["fullname"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $address  = trim($_POST["address"] ?? "");

    setcookie("fullname", $fullname, $expire, "/");
    setcookie("email", $email, $expire, "/");
    setcookie("address", $address, $expire, "/");

    $_COOKIE["fullname"] = $fullname;
    $_COOKIE["email"]    = $email;
    $_COOKIE["address"]  = $address;
}

$c_fullname = $_COOKIE["fullname"] ?? "";
$c_email    = $_COOKIE["email"] ?? "";
$c_address  = $_COOKIE["address"] ?? "";

$infoUrl = "fin2.php?" . http_build_query([
    "fullname" => $c_fullname,
    "email"    => $c_email,
    "address"  => $c_address,
]);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Information Login</title>
    <style>
        body {
            background-color: #c8f7ff;
            font-family: "Times New Roman", Times, serif;
            margin: 0;
            padding: 20px;
        }
        .container {
            width: 560px;
            margin: 0 auto;
        }
        .header {
            background-color: #990066;
            color: #ffffff;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            padding: 10px 0;
            letter-spacing: 1px;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 3px;
            background-color: #ffcc55;
            padding: 4px;
        }
        td.label {
            width: 36%;
            color: #0000cc;
            font-size: 20px;
            font-weight: bold;
            padding: 6px 10px;
            background-color: #ffcc55;
        }
        td.field {
            width: 64%;
            padding: 4px 6px;
            background-color: #ffcc55;
        }
        input[type="text"] {
            width: 97%;
            padding: 5px 6px;
            font-size: 16px;
            background-color: #c6ece8;
            border: 2px inset #999999;
            outline: none;
        }
        .btn-row {
            text-align: center;
            padding: 8px 0 4px 0;
            background-color: #ffcc55;
        }
        input[type="submit"] {
            padding: 5px 18px;
            font-size: 17px;
            cursor: pointer;
        }
        .result-box {
            margin-top: 22px;
            background-color: #00b0f0;
            border: 2px solid #0099dd;
            color: #ffffff;
            text-align: center;
            padding: 14px 10px;
            font-size: 20px;
            line-height: 1.5;
        }
        .result-box a {
            color: #000080;
            font-size: 21px;
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">INFORMATION LOGIN</div>

    <form method="POST" action="fin.php">
        <table>
            <tr>
                <td class="label">Fullname:</td>
                <td class="field">
                    <input type="text" name="fullname" value="<?php echo htmlspecialchars($c_fullname); ?>">
                </td>
            </tr>
            <tr>
                <td class="label">Email:</td>
                <td class="field">
                    <input type="text" name="email" value="<?php echo htmlspecialchars($c_email); ?>">
                </td>
            </tr>
            <tr>
                <td class="label">Address</td>
                <td class="field">
                    <input type="text" name="address" value="<?php echo htmlspecialchars($c_address); ?>">
                </td>
            </tr>
            <tr>
                <td colspan="2" class="btn-row">
                    <input type="submit" value="Submit">
                </td>
            </tr>
        </table>
    </form>

    <?php if ($c_fullname !== "" || $c_email !== "" || $c_address !== ""): ?>
        <div class="result-box">
            <div>Thông tin khách hàng:</div>
            <div>
                <?php echo htmlspecialchars($c_fullname); ?>
                - <?php echo htmlspecialchars($c_email); ?>
                - <?php echo htmlspecialchars($c_address); ?>
            </div>
            <div><a href="<?php echo htmlspecialchars($infoUrl); ?>">Click here!</a></div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>