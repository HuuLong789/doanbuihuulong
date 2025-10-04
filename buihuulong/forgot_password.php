<?php
include 'header.php';
      
$conn = new mysqli("localhost", "root", "", "sanpham");
if ($conn->connect_error) die("Kết nối thất bại: " . $conn->connect_error);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quên mật khẩu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="text-center mb-4">Quên mật khẩu</h3>
                    <form method="post" novalidate>
                        <div class="mb-3">
                            <label>Số điện thoại</label>
                            <input type="text" name="phone" class="form-control" required pattern="\d+">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Tìm tài khoản</button>
                    </form>

                    <?php
                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["phone"])) {
                        $phone = $conn->real_escape_string($_POST["phone"]);
                        $result = $conn->query("SELECT id, username FROM users WHERE phone='$phone'");

                        if ($result && $result->num_rows > 0) {
                            echo "<h5 class='mt-4'>Tài khoản liên kết với số điện thoại này:</h5>";
                            echo "<form method='post' action='update_info.php'>";
                            echo "<input type='hidden' name='phone' value='$phone'>";
                            echo "<div class='mb-3'><label>Chọn tài khoản</label>";
                            echo "<select name='id' class='form-select' required>";
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='{$row['id']}'>{$row['username']}</option>";
                            }
                            echo "</select></div>";
                            echo "<div class='mb-3'><label>Mật khẩu mới</label><input name='password' type='password' class='form-control' required minlength='6'></div>";
                            echo "<button type='submit' class='btn btn-success w-100'>Đổi mật khẩu</button>";
                            echo "</form>";
                        } else {
                            echo "<div class='alert alert-danger mt-3'>Không tìm thấy tài khoản liên kết với số điện thoại này.</div>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
