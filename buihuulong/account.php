<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'header.php';

include 'dbconnect.php'; // đảm bảo bạn đã có kết nối $conn

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $account = $result->fetch_assoc();

    if ($account && password_verify($password, $account['password'])) {
        $_SESSION['user'] = $account;
        $user = $account;
    } else {
        $error = "Tên đăng nhập hoặc mật khẩu không đúng.";
    }
    $stmt->close();
}

if (!isset($_SESSION['user'])) {
    header("Location: login.php?redirect=account.php");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Thông tin tài khoản</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 400px;">
        <div class="card-body text-center">
            <h3 class="mb-4">Thông tin tài khoản</h3>
            <p><strong>Tên đăng nhập:</strong> <?= htmlspecialchars($user['username']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email'] ?? 'Chưa cập nhật') ?></p>

            <div class="d-grid gap-2 mt-4">
                <button class="btn btn-warning" data-bs-toggle="collapse" data-bs-target="#changeAccount">Đổi tài khoản</button>
                <a href="index.php" class="btn btn-secondary">Quay lại</a>
                <a href="logout.php" class="btn btn-danger">Đăng xuất</a>
            </div>

            <div class="collapse mt-4" id="changeAccount">
                <form method="POST" action="">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <div class="mb-3 text-start">
                        <label for="username" class="form-label">Tên đăng nhập mới</label>
                        <input type="text" name="username" id="username" class="form-control" required>
                    </div>
                    <div class="mb-3 text-start">
                        <label for="password" class="form-label">Mật khẩu</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Đăng nhập lại</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
