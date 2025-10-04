<?php
// products.php
include 'dbconnect.php';

$sql = "SELECT * FROM sp";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Hiển thị danh sách sản phẩm
    echo "<h1>Danh sách sản phẩm</h1>";
    while($row = $result->fetch_assoc()) {
        echo "<div>";
        echo "<p>Mã sản phẩm: " . $row["id"] . "</p>";
        echo "<p>Tên sản phẩm: " . $row["ten_sp"] . "</p>";
        echo "<p>Giá: " . number_format($row["gia"], 0, ",", ".") . " VND</p>";
        echo "<form action='add_to_cart.php' method='POST'>";
        echo "<input type='hidden' name='sp_id' value='" . $row["id"] . "' />";
        echo "<label for='quantity'>Số lượng:</label>";
        echo "<input type='number' name='quantity' min='1' required />";
        echo "<button type='submit'>Thêm vào giỏ</button>";
        echo "</form>";
        echo "</div><hr>";
    }
} else {
    echo "Không có sản phẩm nào.";
}

$conn->close();
?>
