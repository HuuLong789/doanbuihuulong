<?php include 'header.php'; ?>
<?php include 'dbconnect.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông Tin Sản Phẩm</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1000px;
            margin: auto;
            padding: 20px;
        }
        .intro {
            background: #fff3e0;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 5px solid #ff9800;
            border-radius: 6px;
        }
        .search-box {
            margin-bottom: 20px;
        }
        .search-box input[type="text"] {
            padding: 8px;
            width: 300px;
        }
        .search-box input[type="submit"] {
            padding: 8px 12px;
            background: #2196f3;
            color: white;
            border: none;
            cursor: pointer;
        }
        .product {
            display: flex;
            background: white;
            margin-bottom: 20px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .product img {
            width: 220px;
            height: 160px;
            object-fit: cover;
        }
        .details {
            padding: 20px;
            flex: 1;
        }
        .details h2 {
            margin: 0;
            font-size: 22px;
            color: #333;
        }
        .details p {
            margin: 8px 0;
            color: #555;
        }
        .price {
            color: #e91e63;
            font-weight: bold;
            font-size: 18px;
        }
        .discount {
            background: #ff5722;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 13px;
            margin-left: 10px;
        }
        .old-price {
            text-decoration: line-through;
            color: #999;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Thông tin sản phẩm</h1>

        <div class="intro">
            <h2>Chào mừng đến với  âm nhạc trực tuyến!</h2>
            <p>Chúng tôi cung cấp những sản phẩm âm nhạc đa dạng, hiện đại và chất lượng cao, từ EDM sôi động đến remix sành điệu và houselak độc đáo. Hãy chọn lựa sản phẩm phù hợp với gu âm nhạc của bạn!</p>
        </div>

        <form class="search-box" method="GET" action="">
            <input type="text" name="keyword" placeholder="Tìm kiếm sản phẩm..." value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
            <input type="submit" value="Tìm kiếm">
        </form>

        <?php
        $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
        $sql = "SELECT * FROM sp";
        if (!empty($keyword)) {
            $keyword = $conn->real_escape_string($keyword);
            $sql .= " WHERE ten_sp LIKE '%$keyword%'";
        }

        $result = $conn->query($sql);

        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
                $gia_goc = $row['gia_sp'];
                $giam_gia = $row['giam_gia'];
                $gia_da_giam = $gia_goc;
                if ($giam_gia > 0) {
                    $gia_da_giam = $gia_goc * (1 - $giam_gia / 100);
                }
        ?>
        <div class="product">
            <img src="<?php echo $row['anh_sp']; ?>" alt="<?php echo $row['ten_sp']; ?>">
            <div class="details">
                <h2><?php echo $row['ten_sp']; ?></h2>
                <p>Thể loại: <strong><?php echo $row['the_loai']; ?></strong></p>
                <p>
                    Giá: <span class="price"><?php echo number_format($gia_da_giam); ?>₫</span>
                    <?php if ($giam_gia > 0): ?>
                        <span class="discount">-<?php echo $giam_gia; ?>%</span>
                        <span class="old-price"><?php echo number_format($gia_goc); ?>₫</span>
                    <?php endif; ?>
                </p>
                <p><?php echo $row['mo_ta']; ?></p>
            </div>
        </div>
        <?php
            endwhile;
        else:
            echo "<p>Không tìm thấy sản phẩm nào phù hợp.</p>";
        endif;
        $conn->close();
        ?>
    </div>
</body>
</html>
