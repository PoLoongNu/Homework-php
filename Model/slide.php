<?php
require_once('connect.php');

// Lấy 4 ảnh sản phẩm, đổi id nếu muốn ảnh khác
$result = mysqli_query($conn, "SELECT image FROM products WHERE id IN (1, 6, 11, 16)");
$slides = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : array();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Slide hình ảnh</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <style>
        #myCarousel .carousel-inner > .item > img {
            width: 100%;
            height: 450px;
            object-fit: contain;   /* thấy trọn ảnh */
            background: #f5f5f5;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="col-sm-12 col-md-12">
            <div id="myCarousel" class="carousel slide"
                 data-ride="carousel" data-interval="3000">

                <ol class="carousel-indicators">
                    <?php foreach ($slides as $i => $kq) { ?>
                        <li data-target="#myCarousel" data-slide-to="<?php echo $i; ?>"
                            class="<?php echo $i == 0 ? 'active' : ''; ?>"></li>
                    <?php } ?>
                </ol>

                <div class="carousel-inner">
                    <?php
                    foreach ($slides as $i => $kq) {
                        echo $i == 0 ? '<div class="item active">' : '<div class="item">';
                        echo '<img src="../' . htmlspecialchars($kq['image']) . '" alt="Slideshow">';
                        echo '</div>';
                    }
                    ?>
                </div>

                <a class="left carousel-control" href="#myCarousel" data-slide="prev">
                    <span class="glyphicon glyphicon-chevron-left"></span>
                </a>
                <a class="right carousel-control" href="#myCarousel" data-slide="next">
                    <span class="glyphicon glyphicon-chevron-right"></span>
                </a>
            </div>
        </div>
    </div>
</body>
</html>