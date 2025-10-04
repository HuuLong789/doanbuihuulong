<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Quảng cáo bên phải nâng cao</title>
<style>
  #ad-right {
    display: none;
    position: fixed;
    top: 70%;
    right: 0;
    transform: translateY(-50%);
    width: 200px;
    height: auto;
    background: #fff;
    border: 2px solid #333;
    border-radius: 12px 0 0 12px;
    box-shadow: -2px 2px 12px rgba(0,0,0,0.4);
    z-index: 9999;
    animation: fadeIn 1s ease, floatUpDown 4s ease-in-out infinite;
    overflow: hidden;
    font-family: Arial, sans-serif;
  }

  #ad-right:hover {
    transform: translateY(-50%) scale(1.03);
    box-shadow: 0 0 15px #ff9800, 0 0 30px #ff9800;
    transition: all 0.3s ease;
  }

  #ad-right img {
    width: 100%;
    display: block;
  }

  #ad-right .content {
    padding: 10px;
    text-align: center;
  }

  #ad-right .content h4 {
    margin: 8px 0;
    font-size: 16px;
    color: #333;
  }

  #ad-right .btn {
    display: inline-block;
    margin-top: 8px;
    padding: 6px 12px;
    background: #ff9800;
    color: white;
    border: none;
    border-radius: 4px;
    text-decoration: none;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.3s ease;
  }

  #ad-right .btn:hover {
    background: #e65100;
  }

  #ad-right .close-btn {
    position: absolute;
    top: 6px;
    left: 6px;
    font-size: 18px;
    font-weight: bold;
    color: white;
    background: rgba(0,0,0,0.6);
    border-radius: 50%;
    width: 22px;
    height: 22px;
    line-height: 22px;
    text-align: center;
    cursor: pointer;
  }

  #ad-right .close-btn:hover {
    background: rgba(255, 0, 0, 0.8);
  }

  @keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }

  @keyframes floatUpDown {
    0%, 100% { transform: translateY(-50%) translateY(0); }
    50% { transform: translateY(-50%) translateY(-10px); }
  }
</style>
</head>
<body>

<div id="ad-right">
  <div class="close-btn" onclick="document.getElementById('ad-right').style.display='none'">×</div>
  <img src="images/1.jpg" alt="Sản phẩm quảng cáo" />
  <div class="content">
    <h4>Giảm giá 50% hôm nay!</h4>
    <a href="sanpham.php" class="btn">Xem ngay</a>
  </div>
</div>

<script>
  // Tự động hiển thị sau 5 giây
  setTimeout(() => {
    document.getElementById('ad-right').style.display = 'block';
  }, 1000);

  // Tự động ẩn sau 15 giây (nếu không bấm)
  setTimeout(() => {
    const ad = document.getElementById('ad-right');
    if (ad.style.display === 'block') {
      ad.style.display = 'none';
    }
  }, 20000); // 5s chờ + 15s hiển thị = 20s
</script>

</body>
</html>
