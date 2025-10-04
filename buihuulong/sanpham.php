<?php
include 'header.php';
include 'dbconnect.php';
session_start();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            color: #333;
            padding: 10px;
        }
        h2 {
            text-align: center;
            color: #4CAF50;
            margin-bottom: 20px;
        }
        .btn-success {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .card-img-top {
            height: 400px;
            object-fit: cover;
            cursor: pointer;
        }
        .mota {
            background: #fff;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-align: left;
            font-size: 0.9rem;
        }
        .text-secondary {
            cursor: pointer;
        }
    </style>
</head>
<body>

<h2>Danh sách sản phẩm</h2>

<div class="cart-link text-end mb-4">
    <a href="cart.php" class="btn btn-primary">🛒 Xem giỏ hàng</a>
</div>

<div class="row" id="product-list">
<?php
$sql = "SELECT * FROM sp";
$result = $conn->query($sql);
if ($result->num_rows > 0):
    while ($row = $result->fetch_assoc()):
        $gia_goc = $row['gia_sp'];
        $giam = $row['giam_gia'];
        $gia_sau_giam = $gia_goc * (1 - $giam / 100);
        $ma_sp = $row['ma_sp'];
?>
    <div class="col-md-2 mb-2">
        <div class="card h-100 shadow-sm">
            <img src="<?= htmlspecialchars($row['anh_sp']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['ten_sp']) ?>"
                 data-mota-target="#mota-<?= $ma_sp ?>">
            <div class="card-body text-center">
                <?php if ($giam > 0): ?>
                    <p class="card-text">
                        <span class="text-muted text-decoration-line-through"><?= number_format($gia_goc) ?> VND</span><br>
                        <span class="text-danger fw-bold">Giảm <?= $giam ?>%</span><br>
                        <span class="text-success fw-bold"><?= number_format($gia_sau_giam) ?> VND</span>
                    </p>
                <?php else: ?>
                    <p class="card-text text-success fw-bold"><?= number_format($gia_goc) ?> VND</p>
                <?php endif; ?>
                <p class="text-secondary" data-mota-target="#mota-<?= $ma_sp ?>">
                    <?= htmlspecialchars($row['the_loai']) ?>
                </p>
                <form method="POST" action="add_to_cart.php">
                    <input type="hidden" name="ma_sp" value="<?= $ma_sp ?>">
                    <button type="submit" name="add_to_cart" class="btn btn-success">
                        🛒 Thêm vào giỏ
                    </button>
                </form>
            </div>
            <div id="mota-<?= $ma_sp ?>" class="collapse mota">
                <?= nl2br(htmlspecialchars($row['mo_ta'])) ?>
            </div>
        </div>
    </div>
<?php endwhile; else: ?>
    <p class="text-center">Không có sản phẩm nào.</p>
<?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Lấy tất cả các collapse mô tả
const motaCollapses = document.querySelectorAll('.collapse.mota');

// Hàm ẩn tất cả mô tả
function hideAllMota() {
    motaCollapses.forEach(collapse => {
        let bsCollapse = bootstrap.Collapse.getInstance(collapse);
        if (bsCollapse && collapse.classList.contains('show')) {
            bsCollapse.hide();
        }
    });
}

// Bắt sự kiện click trên ảnh hoặc thể loại để mở/đóng mô tả tương ứng
document.querySelectorAll('[data-mota-target]').forEach(el => {
    el.addEventListener('click', (e) => {
        e.stopPropagation(); // ngăn event nổi bọt lên document
        const targetSelector = el.getAttribute('data-mota-target');
        const targetEl = document.querySelector(targetSelector);
        if (!targetEl) return;

        // Ẩn tất cả mô tả trước
        hideAllMota();

        // Lấy instance bootstrap collapse
        let bsCollapse = bootstrap.Collapse.getInstance(targetEl);
        if (!bsCollapse) {
            bsCollapse = new bootstrap.Collapse(targetEl, {toggle:false});
        }

        // Nếu đang mở thì đóng, ngược lại mở
        if (targetEl.classList.contains('show')) {
            bsCollapse.hide();
        } else {
            bsCollapse.show();
        }
    });
});

// Khi click ra ngoài phần mô tả hoặc ảnh/thể loại thì ẩn mô tả
document.addEventListener('click', () => {
    hideAllMota();
});
</script>

<?php include 'footer.php'; ?>
</body>
</html>
