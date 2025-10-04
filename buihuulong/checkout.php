<?php

  
session_start();

if (empty($_SESSION['cart'])) {
    header("Location: sanpham.php");
    exit;
}

if (!isset($_SESSION['user'])) {
    header("Location: login.php?redirect=checkout.php");
    exit;
}

include 'header.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ho_ten = trim($_POST['ho_ten'] ?? '');
    $dia_chi = trim($_POST['dia_chi'] ?? '');
    $sdt = trim($_POST['sdt'] ?? '');

    if ($ho_ten == '' || $dia_chi == '' || $sdt == '') {
        $error = "Vui lòng nhập đầy đủ thông tin.";
    } else {
        $conn = new mysqli("localhost", "root", "", "sanpham");
        if ($conn->connect_error) die("Kết nối thất bại: " . $conn->connect_error);

        foreach ($_SESSION['cart'] as $item) {
            $ten_sp = $conn->real_escape_string($item['ten_sp']);
            $so_luong = (int)$item['so_luong'];
            $gia = (float)$item['gia'];
            $ho_ten_esc = $conn->real_escape_string($ho_ten);
            $dia_chi_esc = $conn->real_escape_string($dia_chi);
            $sdt_esc = $conn->real_escape_string($sdt);

            $sql = "INSERT INTO orders (ten_sp, so_luong, gia, ho_ten, dia_chi, sdt)
                    VALUES ('$ten_sp', $so_luong, $gia, '$ho_ten_esc', '$dia_chi_esc', '$sdt_esc')";
            $conn->query($sql);
        }

        $_SESSION['order'] = [
            'name' => $ho_ten,
            'address' => $dia_chi,
            'phone' => $sdt,
            'cart' => $_SESSION['cart']
        ];

        $conn->close();
        unset($_SESSION['cart']);
        header("Location: order_success.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Thanh toán đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        label, input, textarea {
            color: #000000 !important;
        }
        button.btn-success {
            color: #000000 !important;
            background-color: #28a745 !important;
        }
    </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="mb-4 text-center" style="color:#000000;">Thanh toán đơn hàng</h2>

            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="ho_ten" class="form-label">Họ và tên</label>
                    <input type="text" id="ho_ten" name="ho_ten" class="form-control" value="<?= htmlspecialchars($_POST['ho_ten'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label for="dia_chi" class="form-label">Địa chỉ nhận hàng</label>
                    <textarea id="dia_chi" name="dia_chi" rows="4" class="form-control" required><?= htmlspecialchars($_POST['dia_chi'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="sdt" class="form-label">Số điện thoại</label>
                    <input 
                        type="tel" 
                        id="sdt" 
                        name="sdt" 
                        class="form-control" 
                        value="<?= htmlspecialchars($_POST['sdt'] ?? '') ?>" 
                        required 
                        pattern="[0-9]+" 
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')" 
                        title="Vui lòng chỉ nhập số."
                    >
                </div>

                <div class="d-flex justify-content-between">
                    <a href="cart.php" class="btn btn-outline-secondary">⬅ Quay lại giỏ hàng</a>
                    <button type="submit" class="btn btn-success">Đặt hàng</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'footer.php'; ?>
