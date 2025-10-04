<?php

      
session_start();
if (!isset($_SESSION['order'])) {
    header("Location: danhsachsp.php");
    exit;
}
$order = $_SESSION['order'];

// Tính tổng tiền đơn hàng
$tong = 0;
foreach ($order['cart'] as $sp) {
    $tong += $sp['gia'] * $sp['so_luong'];
}

// Tạo nội dung chuyển khoản gợi ý
$ma_don = "DH" . date('YmdHis');
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt hàng thành công</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 500px;">
        <div class="card-body text-center">
            <h2 class="text-success mb-4">🎉 Đặt hàng thành công!</h2>
            <p>Cảm ơn bạn, <strong><?= htmlspecialchars($order['name']) ?></strong>, đã đặt hàng.</p>
            <p>Đơn hàng của bạn sẽ được giao tới:</p>
            <p class="fst-italic"><?= nl2br(htmlspecialchars($order['address'])) ?></p>
            <p>Số điện thoại liên hệ: <strong><?= htmlspecialchars($order['phone']) ?></strong></p>

            <h3 class="mt-4 mb-3">📦 Danh sách sản phẩm đã đặt</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped text-start align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>Tên sản phẩm</th>
                            <th>Số lượng</th>
                            <th>Giá (VND)</th>
                            <th>Thành tiền (VND)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['cart'] as $sp): ?>
                        <tr>
                            <td><?= htmlspecialchars($sp['ten_sp']) ?></td>
                            <td><?= (int)$sp['so_luong'] ?></td>
                            <td><?= number_format($sp['gia']) ?></td>
                            <td><?= number_format($sp['gia'] * $sp['so_luong']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr>
                            <th colspan="3" class="text-end">Tổng cộng:</th>
                            <th><?= number_format($tong) ?></th>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h3 class="mt-4 mb-3">💰 Chọn phương thức thanh toán</h3>
            <div class="mb-3">
                <select id="payment-method" class="form-select" onchange="togglePayment()">
                    <option value="" selected>-- Chọn phương thức --</option>
                    <option value="qr">Chuyển khoản</option>
                    <option value="cash">Tiền mặt</option>
                </select>
            </div>

            <!-- QR Section -->
            <div id="qr-section" class="d-none">
                <ul class="list-group mb-3 text-start" style="max-width: 300px; margin:auto;">
                    <li class="list-group-item"><strong>Ngân hàng:</strong> MB Bank</li>
                    <li class="list-group-item"><strong>Chủ tài khoản:</strong> BUI HUU LONG</li>
                    <li class="list-group-item"><strong>Số tài khoản:</strong> 0363011735</li>
                    <li class="list-group-item"><strong>Nội dung:</strong> <?= $ma_don ?></li>
                    <li class="list-group-item"><strong>Số tiền:</strong> <?= number_format($tong) ?> VND</li>
                </ul>
                <p>Quét mã QR bằng ứng dụng ngân hàng:</p>
                <img src="images/MB.jpg" alt="QR thanh toán" class="img-fluid rounded mx-auto d-block" style="max-width: 150px;">
            </div>

            <!-- Cash Section -->
            <div id="cash-section" class="d-none">
                <p>Vui lòng thu đúng số tiền: <strong><?= number_format($tong) ?> VND</strong></p>
                <div class="mb-3">
                    <label for="cash-amount" class="form-label">Nhập số tiền đã thu (VND):</label>
                    <input type="number" id="cash-amount" class="form-control" placeholder="Nhập chính xác số tiền">
                </div>
                <button onclick="confirmCash()" class="btn btn-success">Xác nhận đã thu tiền</button>
                <div id="cash-error" class="text-danger mt-2 d-none">❌ Số tiền chưa đúng!</div>
                <div id="cash-success" class="text-success mt-2 d-none">✅ Đã xác nhận thanh toán tiền mặt!</div>
            </div>

            <a href="sanpham.php" class="btn btn-primary mt-4">← Quay lại mua sắm</a>
        </div>
    </div>
</div>

<script>
function togglePayment() {
    const method = document.getElementById("payment-method").value;
    if(method === "qr") {
        document.getElementById("qr-section").classList.remove("d-none");
        document.getElementById("cash-section").classList.add("d-none");
    } else if(method === "cash") {
        document.getElementById("cash-section").classList.remove("d-none");
        document.getElementById("qr-section").classList.add("d-none");
    } else {
        document.getElementById("qr-section").classList.add("d-none");
        document.getElementById("cash-section").classList.add("d-none");
    }
    document.getElementById("cash-error").classList.add("d-none");
    document.getElementById("cash-success").classList.add("d-none");
    document.getElementById("cash-amount").value = '';
}

function confirmCash() {
    const entered = parseInt(document.getElementById("cash-amount").value);
    const correctAmount = <?= $tong ?>;
    const errorMsg = document.getElementById("cash-error");
    const successMsg = document.getElementById("cash-success");

    if (entered === correctAmount) {
        errorMsg.classList.add("d-none");
        successMsg.classList.remove("d-none");
    } else {
        errorMsg.classList.remove("d-none");
        successMsg.classList.add("d-none");
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
