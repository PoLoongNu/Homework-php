
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial;
            padding: 20px;
        }

        .main-card {
            background: white;
            width: 100%;
            max-width: 500px;
            padding: 40px;
            border-radius: 22px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        h2 {
            color: #333;
            font-weight: bold;
        }

        .form-label {
            font-weight: bold;
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="main-card">

    <h2 class="text-center mb-2">Notification System</h2>

    <p class="text-center text-secondary mb-4">
        Vui lòng nhập thông tin gửi thông báo
    </p>

    <form action="xuly.php" method="POST">

        <div class="mb-4">
            <label class="form-label">Phương thức gửi:</label>

            <select name="phuongthuc" class="form-control" required>
                <option value="">-- Chọn phương thức --</option>
                <option value="email">Email</option>
                <option value="sms">SMS</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label">Nội dung gửi:</label>

            <textarea
                name="noidung"
                class="form-control"
                rows="5"
                placeholder="Nhập nội dung thông báo..."
                required
            ></textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Gửi thông báo →
        </button>

    </form>

</div>

</body>
</html>
