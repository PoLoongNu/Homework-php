<?php
session_start();
$products = $_SESSION['products'] ?? [];
$editIndex = null;
$editProduct = ['name' => '', 'price' => ''];

if (isset($_GET['edit']) && isset($products[$_GET['edit']])) {
    $editIndex = $_GET['edit'];
    $editProduct = $products[$editIndex];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>
</head>
<body>
    <h1><?= $editIndex !== null ? 'Sửa sản phẩm' : 'Thêm sản phẩm mới' ?></h1>

    <form action="session2.php" method="POST">
        <input type="hidden" name="action" value="<?= $editIndex !== null ? 'edit' : 'add' ?>">
        
        <?php if ($editIndex !== null): ?>
            <input type="hidden" name="index" value="<?= $editIndex ?>">
        <?php endif; ?>

        <label for="productname">Tên sản phẩm:</label>
        <input type="text" name="productname" id="productname" value="<?= htmlspecialchars($editProduct['name']) ?>" required><br><br>

        <label for="productprice">Giá sản phẩm:</label>
        <input type="number" name="productprice" id="productprice" value="<?= htmlspecialchars($editProduct['price']) ?>" required><br><br>

        <button type="submit"><?= $editIndex !== null ? 'Cập nhật sản phẩm' : 'Thêm sản phẩm' ?></button>
        
        <?php if ($editIndex !== null): ?>
            <a href="session1.php">Hủy sửa</a>
        <?php endif; ?>
    </form>

    <div id="product-list">
        <h2>Danh sách sản phẩm</h2>
        <ul>
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $index => $product): ?>
                    <li>
                        <?= htmlspecialchars($product['name']) ?> - <?= number_format($product['price']) ?> VNĐ 
                        | <a href="session1.php?edit=<?= $index ?>">Sửa</a> 
                        | <a href="session2.php?action=delete&index=<?= $index ?>" onclick="return confirm('Xóa sản phẩm này?')">Xóa</a>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li>Chưa có sản phẩm nào.</li>
            <?php endif; ?>
        </ul>

        <?php if (!empty($products)): ?>
            <p><a href="session2.php?action=clear" onclick="return confirm('Xóa toàn bộ danh sách?')">Xóa tất cả danh sách</a></p>
        <?php endif; ?>
    </div>
</body>
</html>