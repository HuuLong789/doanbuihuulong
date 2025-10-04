<?php
include 'header.php';
      
include 'dbconnect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tieu_de = $conn->real_escape_string($_POST["tieu_de"]);
    $noi_dung = $conn->real_escape_string($_POST["noi_dung"]);
    $ma_go = $conn->real_escape_string($_POST["ma_go"]);
    $media_url = "";

    if (isset($_FILES['media_file']) && $_FILES['media_file']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = basename($_FILES['media_file']['name']);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            if (!is_dir('img')) {
                mkdir('img', 0755, true);
            }

            $newname = uniqid('img_') . '.' . $ext;
            $target = __DIR__ . "/img/" . $newname;

            if (move_uploaded_file($_FILES['media_file']['tmp_name'], $target)) {
                $media_url = "img/" . $newname;
            } else {
                $message = "Lỗi khi tải ảnh lên.";
            }
        } else {
            $message = "Chỉ cho phép ảnh JPG, PNG, GIF.";
        }
    }

    if (!$message) {
        $media_url_db = $conn->real_escape_string($media_url);
        $sql = "INSERT INTO posts (tieu_de, noi_dung, media_url, ma_go) 
                VALUES ('$tieu_de', '$noi_dung', '$media_url_db', '$ma_go')";

        if ($conn->query($sql)) {
            $message = "✅ Đăng bài thành công!";
        } else {
            $message = "❌ Lỗi: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng bài</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-primary">📝 Đăng bài viết mới</h2>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
        <div class="mb-3">
            <label class="form-label">Tiêu đề</label>
            <input type="text" name="tieu_de" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nội dung</label>
            <textarea name="noi_dung" rows="5" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Ảnh minh họa (tùy chọn)</label>
            <input type="file" name="media_file" accept="image/*" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Mã gỡ bài (bạn cần nhập đúng mã này để xóa bài)</label>
            <input type="password" name="ma_go" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">📤 Đăng bài</button>
        <a href="baidang.php" class="btn btn-secondary">← Quay lại</a>
    </form>
</div>
</body>
</html>
