<?php
$conn = new mysqli("localhost", "root", "", "sanpham");
if ($conn->connect_error) die("Kết nối thất bại: " . $conn->connect_error);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int) $_POST["id"];
    $password_raw = $_POST["password"];
    $password = password_hash($password_raw, PASSWORD_DEFAULT);

    $sql = "UPDATE users SET password='$password' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "<div style='margin:50px; font-family:sans-serif'>";
        echo "Đổi mật khẩu thành công. <a href='login.php'>Đăng nhập ngay</a>";
        echo "</div>";
    } else {
        echo "Lỗi: " . $conn->error;
    }
} else {
    echo "Phương thức không hợp lệ.";
}
?>
