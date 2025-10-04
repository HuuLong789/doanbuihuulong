<?php
include 'header.php';
include 'dbconnect.php'; // file kết nối

$sql = "SELECT * FROM thongtin ORDER BY ngay_dang DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Thông Tin</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body style="background-color:#eaf2f8; font-family:Arial, sans-serif;">

   <div style="max-width: 1000px; margin: auto; padding: 20px;"> <!-- khung giữa trang -->
        <h2 style="text-align:center; color:#070101;">Thông tin từ hệ thống</h2>

        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div style='border:1px solid #ccc; padding:20px; margin-bottom:20px; background-color:#fff; border-radius:8px;'>";

                echo "<h3 style='color:#2980b9;'>" . $row["tieu_de"] . "</h3>";
                echo "<p style='color:gray; font-size:14px;'><em>" . $row["ngay_dang"] . "</em></p>";
				    echo "<div class='post-content'>";

                // Thêm ảnh nếu có
                if (!empty($row["image_url"])) {
                    echo "<img src='" . $row["image_url"] . "' alt='Ảnh minh họa' style='max-width:20%; height:auto; margin:10px 0; border-radius:6px;'>";
                }

                echo "<div class='post-text'>";
                echo "<p style='font-size:15px; line-height:1.6;'>" . nl2br($row["noi_dung"]) . "</p>";
                echo "</div>";  // đóng div post-text

                echo "</div>";  // đóng div post-content

                echo "</div>";
            }
        } else {
            echo "<p>Không có thông tin nào.</p>";
        }

        $conn->close();
        ?>
    </div>

</body>
</html>
