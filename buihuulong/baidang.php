<?php
session_start();
include 'header.php';
include 'dbconnect.php';

$message = "";

// Xử lý yêu cầu gỡ bài nếu có POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id']) && isset($_POST['ma_go'])) {
    $post_id = (int) $_POST['delete_id'];
    $ma_go_input = $conn->real_escape_string(trim($_POST['ma_go']));

    $stmt = $conn->prepare("SELECT ma_go FROM posts WHERE id = ?");
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    $stmt->bind_result($correct_ma_go);

    if ($stmt->fetch()) {
        $stmt->close();

        if ($ma_go_input === $correct_ma_go) {
            $delete_stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
            $delete_stmt->bind_param("i", $post_id);
            $delete_stmt->execute();
            $delete_stmt->close();
            header("Location: baidang.php?msg=deleted");
            exit();
        } else {
            $message = "❌ Mã gỡ không đúng. Không thể xóa bài.";
        }
    } else {
        $message = "❌ Bài viết không tồn tại.";
        $stmt->close();
    }
}

// Kiểm tra đăng nhập
if (!isset($_SESSION['user'])) {
    header("Location: login.php?redirect=baidang.php");
    exit();
}

// Xử lý tìm kiếm
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sql = "SELECT * FROM posts";
if ($search !== '') {
    $search_escaped = $conn->real_escape_string($search);
    $sql .= " WHERE tieu_de LIKE '%$search_escaped%' OR noi_dung LIKE '%$search_escaped%' OR ten_nguoi_dang LIKE '%$search_escaped%'";
}
$sql .= " ORDER BY ngay_dang DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Bài viết cộng đồng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1 class="text-center text-primary mb-4">📰 Bài viết cộng đồng</h1>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
        <div class="alert alert-success">✅ Bài viết đã được gỡ thành công.</div>
    <?php endif; ?>

    <?php if ($message): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="get" class="input-group mb-4">
        <input type="text" name="search" class="form-control" placeholder="Tìm bài viết..." value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary" type="submit">Tìm</button>
    </form>

    <div class="text-end mb-3">
        <a href="post_form.php" class="btn btn-success">+ Đăng bài mới</a>
    </div>

    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card mb-4 shadow-sm">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="<?= htmlspecialchars($row['media_url'] ?: 'img/default-image.jpg') ?>" class="img-fluid rounded-start" alt="Ảnh bài viết">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($row['tieu_de']) ?></h5>
                            <p class="card-text"><?= nl2br(htmlspecialchars($row['noi_dung'])) ?></p>
                            <p class="card-text">
                                <small class="text-muted">👤 <?= htmlspecialchars($row['ten_nguoi_dang']) ?> | 📅 <?= htmlspecialchars($row['ngay_dang']) ?></small>
                            </p>

                            <!-- Nút mở form gỡ -->
                            <button class="btn btn-sm btn-outline-danger" type="button" onclick="document.getElementById('deleteForm<?= $row['id'] ?>').classList.toggle('d-none')">...</button>

                            <!-- Form nhập mã gỡ -->
                            <form method="post" class="mt-2 d-none" id="deleteForm<?= $row['id'] ?>">
                                <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                <input type="password" name="ma_go" class="form-control form-control-sm mb-2" placeholder="Nhập mã gỡ..." required>
                                <button type="submit" class="btn btn-sm btn-danger">Gỡ bài</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info">Không tìm thấy bài viết nào.</div>
    <?php endif; ?>
</div>
</body>
</html>
