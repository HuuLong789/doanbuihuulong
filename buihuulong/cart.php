<?php
session_start();

// Xử lý cập nhật số lượng
if (isset($_POST['update']) && isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $ma_sp => $qty) {
        if (isset($_SESSION['cart'][$ma_sp])) {
            $_SESSION['cart'][$ma_sp]['so_luong'] = max(1, (int)$qty);
        }
    }
    header("Location: cart.php");
    exit;
}

// Xử lý xóa sản phẩm
if (isset($_GET['remove'])) {
    $ma_sp = $_GET['remove'];
    if (isset($_SESSION['cart'][$ma_sp])) {
        unset($_SESSION['cart'][$ma_sp]);
    }
    header("Location: cart.php");
    exit;
}

include 'header.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="text-center mb-4">🛒 Giỏ hàng của bạn</h2>

    <?php if (!empty($_SESSION['cart'])): ?>
    <form method="POST" action="cart.php">
    <input type="hidden" name="update" value="1">

    <div class="row row-cols-1 row-cols-md-4 g-4">
        <?php
        $tong = 0;
        foreach ($_SESSION['cart'] as $ma_sp => $sp):
            $thanhtien = $sp['gia'] * $sp['so_luong'];
            $tong += $thanhtien;
        ?>
        <div class="col">
            <div class="card h-100 shadow-sm">
                <img src="<?= htmlspecialchars($sp['anh_sp']) ?>" class="card-img-top" alt="<?= htmlspecialchars($sp['ten_sp']) ?>" style="object-fit: cover; height: 180px;">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= htmlspecialchars($sp['ten_sp']) ?></h5>
                    <p class="card-text mb-1"><strong>Giá:</strong> <?= number_format($sp['gia']) ?> VND</p>
                    
                    <!-- Input số lượng -->
                    <input type="number" name="quantities[<?= $ma_sp ?>]" value="<?= $sp['so_luong'] ?>" min="1" class="form-control mb-3" style="max-width: 80px;">

                    <p class="card-text mt-auto"><strong>Thành tiền:</strong> <?= number_format($thanhtien) ?> VND</p>
                    <a href="cart.php?remove=<?= $ma_sp ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa sản phẩm này?');">❌ Xóa</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-4 text-end fs-5 fw-bold" style="color: black;">
        Tổng cộng: <?= number_format($tong) ?> VND
    </div>

    <div class="d-flex justify-content-between mt-3">
        <a href="sanpham.php" class="btn btn-outline-secondary">⬅ Quay lại cửa hàng</a>
        
        <div>
            <button type="submit" class="btn btn-primary me-2">🔄 Cập nhật</button>
            <a href="checkout.php" class="btn btn-success">💳 Thanh toán</a>
        </div>
    </div>

    </form>
    <?php else: ?>
    <div class="alert alert-info text-center">
        Giỏ hàng trống. <a href="sanpham.php" class="alert-link">Tiếp tục mua sắm</a>.
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'footer.php'; ?>
