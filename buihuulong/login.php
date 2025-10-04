<?php
session_start();

include 'header.php';

$conn = new mysqli("localhost", "root", "", "sanpham");
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST["username"]);
    $password = $_POST["password"];

    $result = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Kiểm tra trạng thái tài khoản
        if ($user['status'] === 'deleted') {
            $error = "Tài khoản của bạn có vấn đề đã bị xóa hoặc khóa.";
        } else {
            // Kiểm tra mật khẩu
            if (password_verify($password, $user["password"])) {
                $_SESSION["user"] = $user;

                // Chuyển hướng nếu có redirect, nếu không thì về index
                if (isset($_GET['redirect'])) {
                    header("Location: " . $_GET['redirect']);
                } else {
                    header("Location: index.php");
                }
                exit;
            } else {
                $error = "Sai tên đăng nhập hoặc mật khẩu.";
            }
        }
    } else {
        $error = "Sai tên đăng nhập hoặc mật khẩu.";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Đăng nhập</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="text-center mb-4">Đăng nhập</h3>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <form method="post" novalidate>
                        <div class="mb-3">
                            <label for="username" class="form-label">Tên đăng nhập</label>
                            <input type="text" id="username" name="username" class="form-control" required autofocus />
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Mật khẩu</label>
                            <input type="password" id="password" name="password" class="form-control" required />
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
                    </form>
                    <div class="text-center mt-3">
                        <a href="forgot_password.php">Quên mật khẩu?</a><br />
                        <a href="register.php">Chưa có tài khoản? Đăng ký</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
