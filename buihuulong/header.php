<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'dbconnect.php';

// Kiểm tra xem user có đăng nhập không
if (isset($_SESSION['user'])) {
    $userId = $_SESSION['user']['id']; // hoặc key id theo đúng bảng users của bạn
    $sql = "SELECT COUNT(*) as cnt FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if ($row['cnt'] == 0) {
        // Nếu user không tồn tại (bị xóa)
        session_destroy();
        // Đẩy về trang đăng nhập kèm thông báo
        header("Location: login.php?msg=account_deleted");
        exit();
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Website</title>
<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<div id="header">
    <div class="logo">
        <img src="images/logo.png" alt="logo">
    </div>
    <div class="music">
        <a href="index.php">Trang chủ</a>

        <?php if (isset($_SESSION['user'])): ?>
            <a href="sanpham.php">Danh sách sản phẩm</a>
            <a href="thongtinsp.php">Thông tin sản phẩm</a>
            <a href="thongtin.php">Thông tin</a>
            <a href="cart.php">🛍 Xem giỏ hàng</a>
            <a href="baidang.php">Cộng đồng</a>
            <a href="account.php">Tài Khoản</a>
        
        <?php else: ?>
            <a href="login.php">Tài khoản</a>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
