<?php
include 'header.php';
$conn = new mysqli("localhost", "root", "", "sanpham");
if ($conn->connect_error) die("Kết nối thất bại: " . $conn->connect_error);

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $conn->real_escape_string($_POST["fullname"]);
    $birthdate = $conn->real_escape_string($_POST["birthdate"]);
    $phone = $conn->real_escape_string($_POST["phone"]);
    $username = trim($conn->real_escape_string($_POST["username"]));
    $password_raw = $_POST["password"];
    $password = password_hash($password_raw, PASSWORD_DEFAULT);

    // Kiểm tra số điện thoại hợp lệ
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error = "Số điện thoại phải đúng 10 chữ số.";
    }
    // Kiểm tra tên đăng nhập không rỗng
    elseif (empty($username)) {
        $error = "Tên đăng nhập không được để trống.";
    }
    // Kiểm tra số tài khoản đã có trên số điện thoại
    else {
        $countPhone = $conn->query("SELECT COUNT(*) AS cnt FROM users WHERE phone='$phone'")->fetch_assoc()["cnt"];
        if ($countPhone >= 2) {
            $error = "Số điện thoại này đã được dùng để đăng ký 2 tài khoản, không thể đăng ký thêm.";
        } else {
            // Kiểm tra username trùng
            $checkUser = $conn->query("SELECT id FROM users WHERE username='$username'");
            if ($checkUser->num_rows > 0) {
                $error = "Tên đăng nhập đã tồn tại, vui lòng chọn tên khác.";
            } else {
                $sql = "INSERT INTO users (fullname, birthdate, phone, username, password)
                        VALUES ('$fullname', '$birthdate', '$phone', '$username', '$password')";
                if ($conn->query($sql) === TRUE) {
                    $success = "Đăng ký thành công! <a href='login.php'>Đăng nhập ngay</a>";
                } else {
                    $error = "Lỗi: " . $conn->error;
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow rounded">
                <div class="card-body">
                    <h3 class="text-center mb-4">Đăng ký tài khoản</h3>
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= $success ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <form method="post" novalidate>
                        <div class="mb-3">
                            <label>Họ tên</label>
                            <input type="text" name="fullname" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Ngày sinh</label>
                            <input type="date" name="birthdate" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Số điện thoại</label>
                            <input type="text" name="phone" class="form-control" required pattern="\d{10}">
                        </div>
                        <div class="mb-3">
                            <label>Tên đăng nhập</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Mật khẩu</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control" required minlength="6">
                                <button type="button" class="btn btn-outline-secondary" 
                                    onmousedown="document.getElementById('password').type='text'" 
                                    onmouseup="document.getElementById('password').type='password'" 
                                    onmouseleave="document.getElementById('password').type='password'">
                                    👁
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Đăng ký</button>
                    </form>
                    <div class="text-center mt-3">
                        <a href="login.php">Đã có tài khoản? Đăng nhập</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
