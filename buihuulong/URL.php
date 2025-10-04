<?php
// Kiểm tra nếu đang ở đúng trang chủ (index.php hoặc URL gốc "/")
$uri = $_SERVER['REQUEST_URI'];
$uri = strtok($uri, '?'); // loại bỏ chuỗi truy vấn ?abc=xyz

if ($uri === '/' || $uri === '/index.php') {
    echo '
    <div style="text-align: center; margin-top: 30px; background-color: white; padding: 20px;">
        <video width="640" height="360" controls style="background-color: white;">
            <source src="images/video.mp4" type="video/mp4">
            Trình duyệt của bạn không hỗ trợ video.
        </video>
    </div>';
}
?>

