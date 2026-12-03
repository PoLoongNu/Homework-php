<?php
// ============================================================
// QUẢN LÝ SẢN PHẨM: THÊM + XÓA (lưu trong $_SESSION)
// ============================================================

session_start();

// ------------------------------------------------------------
// 1. DỮ LIỆU MẶC ĐỊNH (4 SẢN PHẨM)
// ------------------------------------------------------------
$defaultProducts = [
    [
        "id" => 1,
        "name" => "Áo dài thêu hoa tiết VTC",
        "price" => 1220000,
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRuNy5z0XD-bdYnb07W0GuIgeMTD6k9i6DGD0G3Q07MAA&s=10",
        "new" => false
    ],
    [
        "id" => 2,
        "name" => "Áo dài truyền thống",
        "price" => 400000,
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSnqwpKO2ZyqsSydfWmsGGOUYgV2bCUHgjIpGSxZkcZZQ&s=10",
        "new" => true
    ],
    [
        "id" => 3,
        "name" => "Áo dài đỏ",
        "price" => 350000,
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTCHWtQe47Ofj7xRT3LD_SV5yTbav2YDIZutyAuPtSH1A&s=10",
        "new" => false
    ],
    [
        "id" => 4,
        "name" => "Áo dài hiện đại",
        "price" => 564000,
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRr6MVaQqqnRUijShFkAWERSHIj9eW4n8mAighDYVZXOQ&s=10",
        "new" => false
    ]
];

// Ép nạp lại 4 sản phẩm mặc định khi mở trang lần đầu (hoặc khi chưa khởi tạo)
if (!isset($_SESSION['initialized']) || !isset($_SESSION['products'])) {
    $_SESSION['products'] = $defaultProducts;
    $_SESSION['initialized'] = true;
}

// ------------------------------------------------------------
// 2. BIẾN THÔNG BÁO
// ------------------------------------------------------------
$error = "";

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// ------------------------------------------------------------
// 3. XỬ LÝ KHI NGƯỜI DÙNG GỬI FORM (POST)
// ------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "add";

    // ==========================================================
    // 3A. XÓA SẢN PHẨM
    // ==========================================================
    if ($action === "delete") {

        $deleteId = (int)($_POST["id"] ?? 0);
        $countBefore = count($_SESSION['products']);

        $remaining = array_filter($_SESSION['products'], function ($product) use ($deleteId) {
            return (int)($product["id"] ?? 0) !== $deleteId;
        });

        $_SESSION['products'] = array_values($remaining);

        if (count($_SESSION['products']) < $countBefore) {
            $_SESSION['flash'] = ["type" => "success", "text" => "Đã xóa sản phẩm có ID $deleteId."];
        } else {
            $_SESSION['flash'] = ["type" => "danger", "text" => "Không tìm thấy sản phẩm để xóa."];
        }

        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    // ==========================================================
    // 3B. THÊM SẢN PHẨM
    // ==========================================================
    elseif ($action === "add") {

        $id = $_POST["id"] ?? "";
        $name = trim($_POST["name"] ?? "");
        $image = trim($_POST["image"] ?? "");
        $price = $_POST["price"] ?? "";

        if ($id === "" || $name === "" || $image === "" || $price === "") {
            $error = "Vui lòng nhập đầy đủ thông tin!";
        } elseif (!is_numeric($id) || $id <= 0 || (string)(int)$id !== (string)$id) {
            $error = "ID phải là số nguyên dương!";
        } elseif (!is_numeric($price) || $price <= 0) {
            $error = "Giá phải là số lớn hơn 0!";
        } elseif (!filter_var($image, FILTER_VALIDATE_URL)) {
            $error = "Link ảnh không hợp lệ!";
        } else {
            $intId = (int)$id;
            $exists = false;

            foreach ($_SESSION['products'] as $product) {
                if ((int)($product["id"] ?? 0) === $intId) {
                    $exists = true;
                    break;
                }
            }

            if ($exists) {
                $error = "ID sản phẩm đã tồn tại!";
            } else {
                $newProduct = [
                    "id" => $intId,
                    "name" => $name,
                    "price" => (float)$price,
                    "image" => $image,
                    "new" => true
                ];

                $_SESSION['products'][] = $newProduct;
                $_SESSION['flash'] = ["type" => "success", "text" => "Đã thêm sản phẩm \"$name\"."];

                header("Location: " . $_SERVER['PHP_SELF']);
                exit;
            }
        }
    }
}

// ------------------------------------------------------------
// 4. LẤY DANH SÁCH ĐỂ HIỂN THỊ
// ------------------------------------------------------------
$products = $_SESSION['products'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .product-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            transition: 0.3s;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }
        .image-box {
            position: relative;
            width: 100%;
            height: 280px;
            background-color: white;
        }
        .product-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 5px;
        }
        .product-badge {
            position: absolute;
            top: 10px;
            left: 10px;
        }
        .product-id {
            font-size: 12px;
            color: #888;
            margin-bottom: 5px;
        }
        .product-name {
            font-size: 16px;
            min-height: 45px;
        }
        .product-price {
            color: #dc3545;
            font-size: 17px;
            font-weight: bold;
            margin: 15px 0;
        }
        @media (max-width: 576px) {
            .image-box {
                height: 220px;
            }
            .product-name {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

<div class="container py-5">

    <h2 class="text-center mb-4">Quản lý sản phẩm</h2>

    <!-- THÔNG BÁO FLASH -->
    <?php if ($flash) { ?>
        <div class="alert alert-<?php echo htmlspecialchars($flash["type"]); ?>">
            <?php echo htmlspecialchars($flash["text"]); ?>
        </div>
    <?php } ?>

    <!-- FORM THÊM SẢN PHẨM -->
    <div class="card shadow-sm p-4 mb-5">
        <h4 class="mb-3">Thêm sản phẩm mới</h4>

        <?php if ($error !== "") { ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <form method="POST">
            <input type="hidden" name="action" value="add">

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">ID sản phẩm</label>
                    <input type="number" name="id" class="form-control" placeholder="Nhập ID" min="1" required>
                </div>

                <div class="col-md-9">
                    <label class="form-label">Tên sản phẩm</label>
                    <input type="text" name="name" class="form-control" placeholder="Nhập tên sản phẩm" required>
                </div>

                <div class="col-md-8">
                    <label class="form-label">Link hình ảnh</label>
                    <input type="url" name="image" class="form-control" placeholder="https://example.com/image.jpg" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Giá sản phẩm</label>
                    <input type="number" name="price" class="form-control" placeholder="Nhập giá" min="1" required>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">+ Thêm sản phẩm</button>
                </div>
            </div>
        </form>
    </div>

    <!-- DANH SÁCH SẢN PHẨM -->
    <h4 class="mb-4">Danh sách sản phẩm (<?php echo count($products); ?>)</h4>

    <?php if (count($products) === 0) { ?>
        <p class="text-muted">Chưa có sản phẩm nào. Hãy thêm sản phẩm ở form phía trên.</p>
    <?php } ?>

    <div class="row g-4">
        <?php foreach ($products as $product) { ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card h-100">
                    <div class="image-box">
                        <?php if (!empty($product['image'])) { ?>
                            <img src="<?php echo htmlspecialchars($product['image']); ?>"
                                 class="product-image"
                                 alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php } ?>

                        <?php if (!empty($product['new'])) { ?>
                            <span class="badge bg-danger product-badge">Sản phẩm mới</span>
                        <?php } ?>
                    </div>

                    <div class="card-body text-center d-flex flex-column">
                        <p class="product-id">ID: <?php echo (int)$product['id']; ?></p>
                        <h5 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <p class="product-price"><?php echo number_format((float)$product['price'], 0, ',', '.'); ?>đ</p>

                        <div class="d-grid gap-2 mt-auto">
                            <button type="button" class="btn btn-outline-dark">🛒 Thêm vào giỏ</button>

                            <form method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo (int)$product['id']; ?>">
                                <button type="submit" class="btn btn-outline-danger w-100">🗑 Xóa</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

</div>

</body>
</html>