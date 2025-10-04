<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <title>Slideshow Bootstrap với mô tả ảnh</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    .carousel-caption {
      background: rgba(0, 0, 0, 0.5);
      border-radius: 5px;
      bottom: 10px;
      padding: 0.5rem 1rem;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="images/1.jpg" class="d-block w-100" alt="Âm thanh sống động">
        <div class="carousel-caption d-none d-md-block">
          <p>Âm thanh sống động</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="images/2.jpg" class="d-block w-100" alt="Âm nhạc về đêm">
        <div class="carousel-caption d-none d-md-block">
          <p>Âm nhạc về đêm</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="images/3.jpg" class="d-block w-100" alt="Bình nguyên vô tận">
        <div class="carousel-caption d-none d-md-block">
          <p>Bình nguyên vô tận</p>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Trước</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Tiếp</span>
    </button>
  </div>
</div>

<!-- Bootstrap JS (cần Popper) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>
