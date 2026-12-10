
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả thông báo</title>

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

        .result-card {
            background: white;
            width: 100%;
            max-width: 500px;
            padding: 40px;
            border-radius: 22px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .result-item {
            background: #f7f7fc;
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .result-title {
            color: #6c63ff;
            font-weight: bold;
            margin-bottom: 8px;
        }
    </style>
</head>

<body>

<div class="result-card">

    <h2 class="text-center text-success mb-3">
        Gửi thông báo thành công!
    </h2>

    <p class="text-center text-secondary mb-4">
        Kết quả xử lý thông báo
    </p>

    <div class="result-item">
        <div class="result-title">Phương thức gửi:</div>
        <?php echo htmlspecialchars($tenPhuongThuc); ?>
    </div>

    <div class="result-item">
        <div class="result-title">Nội dung gửi:</div>
        <?php echo nl2br(htmlspecialchars($noidung)); ?>
    </div>

    <div class="alert alert-success">
        <?php echo htmlspecialchars($ketQua); ?>
    </div>

    <a href="index.php" class="btn btn-primary w-100">
        ← Quay lại
    </a>

</div>

</body>
</html>
