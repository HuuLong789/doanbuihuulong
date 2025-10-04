<?php
session_start();
include 'dbconnect.php';

if (isset($_POST['add_to_cart']) && isset($_POST['ma_sp'])) {
    $ma_sp = (int) $_POST['ma_sp'];

    $sql = "SELECT * FROM sp WHERE ma_sp = $ma_sp";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $giam = $product['giam_gia'];
        $gia_sau_giam = $product['gia_sp'] * (1 - $giam / 100);

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$ma_sp])) {
            $_SESSION['cart'][$ma_sp]['so_luong'] += 1;
        } else {
            $_SESSION['cart'][$ma_sp] = [
                'ten_sp' => $product['ten_sp'],
                'gia' => $gia_sau_giam,
                'anh_sp' => $product['anh_sp'],
                'so_luong' => 1
            ];
        }

        header("Location: cart.php");
        exit;
    } else {
        echo "Không tìm thấy sản phẩm.";
    }
} else {
    echo "Dữ liệu không hợp lệ.";
}
?>
