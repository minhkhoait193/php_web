<?php
require 'connect.php'; // file kết nối CSDL
session_start();

// Lấy slug từ URL
$slug = $_GET['slug'] ?? null;

if (!$slug) {
    echo "Không tìm thấy bài viết.";
    exit;
}

// Lấy bài viết từ slug
$stmt = $conn->prepare("SELECT * FROM baiviet WHERE slug = ? AND status = 'published' LIMIT 1");
$stmt->execute([$slug]);
$baiviet = $stmt->fetch();

if (!$baiviet) {
    echo "Bài viết không tồn tại hoặc chưa được đăng.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Square - Free Bootstrap 4 Template by Colorlib</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
            <link rel="icon" type="image/png" href="./images/icon.png" />
    <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500,700,900" rel="stylesheet">

    <link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">
    
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/ionicons.min.css">

    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.timepicker.css">

    
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">
  </head>
  <style>
    .floating-chat {
  position: fixed;
  bottom: 20px;
  right: 20px;
  z-index: 9999;
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.chat-wrapper {
  position: relative;
}

.chat-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: white;
  border-radius: 50%;
  width: 60px;
  height: 60px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
  transition: transform 0.3s ease;
  position: relative;
  overflow: visible;
}
.chat-icon:hover {
  transform: scale(1.1) rotate(5deg);
}

.chat-icon img {
  width: 34px;
  height: 34px;
  z-index: 2;
}

/* Hiệu ứng đập vòng (pulse glow) */
.ping-circle {
  content: '';
  position: absolute;
  width: 100%;
  height: 100%;
  border-radius: 50%;
  background-color: rgba(0, 123, 255, 0.2);
  animation: ping 1.8s infinite ease-out;
  z-index: 1;
}

@keyframes ping {
  0% {
    transform: scale(1);
    opacity: 0.6;
  }
  50% {
    transform: scale(1.5);
    opacity: 0.3;
  }
  100% {
    transform: scale(2);
    opacity: 0;
  }
}

/* Tooltip khi hover (mobile ẩn) */
.chat-icon[title] {
  position: relative;
}

.chat-icon[title]:hover::after {
  content: attr(title);
  position: absolute;
  bottom: 120%;
  left: 50%;
  transform: translateX(-50%);
  background: black;
  color: white;
  padding: 6px 10px;
  font-size: 13px;
  border-radius: 6px;
  white-space: nowrap;
  opacity: 0.9;
  pointer-events: none;
}
/* Căn thẳng hàng theo chiều dọc */
.navbar-nav .nav-item form {
  display: flex;
  margin-right: 10px;
  align-items: center;
}
.navbar-nav .nav-link {
  padding-left: 10px;
  padding-right: 10px;
  font-size: 15px; /* Nhỏ lại một chút nếu cần */
  white-space: nowrap; /* Không cho xuốngบรรทัด */
}
.navbar-nav .dropdown-menu {
  background-color: rgba(0, 0, 0, 0.8); /* đen trong suốt */
  border: none;
  padding: 10px;
  border-radius: 8px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.navbar-nav .dropdown-menu .dropdown-item {
  color: #fff;
  padding: 8px 15px;
  border-radius: 4px;
  transition: background 0.3s;
}

.navbar-nav .dropdown-menu .dropdown-item:hover {
  background-color: rgba(255, 255, 255, 0.1);
}
@media (max-width: 991px) {
  .navbar-nav {
    flex-wrap: nowrap;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }

  .navbar-nav .nav-item {
    flex: 0 0 auto;
  }
}

  </style>
  <body>
	  		  <!-- Floating Chat Buttons -->
<div class="floating-chat">
  <div class="chat-wrapper">
    <a href="https://id.zalo.me/account?continue=http%3A%2F%2Fzalo.me%2F0836168668" target="_blank" class="chat-icon zalo" title="Chat Zalo">
      <img src="images/zalo-icon.png" alt="Zalo">
      <span class="ping-circle"></span>
    </a>
  </div>
  <div class="chat-wrapper">
    <a href="https://www.messenger.com/t/109546251557302" target="_blank" class="chat-icon messenger" title="Messenger">
      <img src="images/messenger-icon.png" alt="Messenger">
      <span class="ping-circle"></span>
    </a>
  </div>
</div>
    	  <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
  <div class="container">
    <a class="navbar-brand" href="index.php"><span>ANVICONS</span></a>
    <button class="navbar-toggler js-fh5co-nav-toggle fh5co-nav-toggle" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="oi oi-menu"></span> Menu
    </button>

    <div class="collapse navbar-collapse" id="ftco-nav">
      <ul class="navbar-nav nav ml-auto">
        <li class="nav-item"><a href="index.php" class="nav-link"><span>Home</span></a></li>
        <li class="nav-item"><a href="single.php?slug=gioi-thieu" class="nav-link"><span>Giới thiệu</span></a></li>

        <!-- Kiến trúc -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="danhmuc.php?id=14" id="dropdownArchitecture" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Kiến trúc
          </a>
          <div class="dropdown-menu" aria-labelledby="dropdownArchitecture">
            <a class="dropdown-item" href="danhmuc.php?id=15">Kiến Trúc - Nhà Phố</a>
            <a class="dropdown-item" href="danhmuc.php?id=16">Kiến Trúc - Biệt Thự	</a>
            <a class="dropdown-item" href="danhmuc.php?id=18">Kiến Trúc - Nhà Hàng Và Cafe</a>
            <a class="dropdown-item" href="danhmuc.php?id=19">Kiến trúc - Văn Phòng</a>
            <a class="dropdown-item" href="danhmuc.php?id=20">Kiến trúc - Nhà Xưởng</a>
          </div>
        </li>

        <!-- Xây dựng -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="danhmuc.php?id=21" id="dropdownConstruction" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Xây dựng
          </a>
          <div class="dropdown-menu" aria-labelledby="dropdownConstruction">
            <a class="dropdown-item" href="danhmuc.php?id=22">Xây Dựng - Nhà Phố</a>
            <a class="dropdown-item" href="danhmuc.php?id=23">Xây dựng - Biệt Thự</a>
            <a class="dropdown-item" href="danhmuc.php?id=24">Xây Dựng - Văn Phòng</a>
            <a class="dropdown-item" href="danhmuc.php?id=25">Xây Dựng - Nhà Hàng và Cafe</a>
            <a class="dropdown-item" href="danhmuc.php?id=26">Xây Dựng - Nhà xưởng</a>
          </div>
        </li>

        <!-- Nội thất -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="danhmuc.php?id=27" id="dropdownInterior" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Nội thất
          </a>
          <div class="dropdown-menu" aria-labelledby="dropdownInterior">
            <a class="dropdown-item" href="danhmuc.php?id=28">Nội thất - Nhà phố</a>
            <a class="dropdown-item" href="danhmuc.php?id=29">Nội thất - Biệt thự</a>
            <a class="dropdown-item" href="danhmuc.php?id=30">Nội thất - Chung cư</a>
            <a class="dropdown-item" href="danhmuc.php?id=31">Nội thất - Văn phòng</a>
            <a class="dropdown-item" href="danhmuc.php?id=32">Nội thất - Nhà hàng và cafe</a>
            
          </div>
        </li>

        <li class="nav-item"><a href="single.php?slug=bao-gia" class="nav-link" ><span>Báo giá</span></a></li>
        <li class="nav-item"><a href="hosonangluc.php" class="nav-link"><span>Hồ sơ năng lực</span></a></li>
        <li class="nav-item"><a href="danhmuc.php?id=33" class="nav-link" ><span>Tin tức</span></a></li>
        <li class="nav-item"><a href="lienhe.php" class="nav-link"><span>Liên hệ</span></a></li>
      </ul>
    </div>
  </div>
</nav>
    
    <section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
          <div class="col-md-9 ftco-animate pb-5 text-center">
            <h1 class="mb-3 bread"> <?= htmlspecialchars($baiviet['title']) ?></h1>
            <p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span class="mr-2"><a href="blog.html">Blog <i class="ion-ios-arrow-forward"></i></a></span> <span>Blog Single <i class="ion-ios-arrow-forward"></i></span></p>
          </div>
        </div>
      </div>
    </section>
		

		<section class="ftco-section">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 order-lg-last ftco-animate">
            <h2 class="mb-3"><?= htmlspecialchars($baiviet['title']) ?></h2>
            <?= nl2br($baiviet['content']) ?>

          </div> 
          <!-- <div class="col-lg-4 sidebar ftco-animate">
            <div class="sidebar-box">
              <form action="#" class="search-form">
                <div class="form-group">
                  <span class="icon icon-search"></span>
                  <input type="text" class="form-control" placeholder="Type a keyword and hit enter">
                </div>
              </form>
            </div>
            <div class="sidebar-box ftco-animate">
            	<h3 class="heading-sidebar">Categories</h3>
              <ul class="categories">
                <li><a href="#">Interior Design <span>(12)</span></a></li>
                <li><a href="#">Exterior Design <span>(22)</span></a></li>
                <li><a href="#">Industrial Design <span>(37)</span></a></li>
                <li><a href="#">Landscape Design <span>(42)</span></a></li>
              </ul>
            </div>

            <div class="sidebar-box ftco-animate">
              <h3 class="heading-sidebar">Recent Blog</h3>
              <div class="block-21 mb-4 d-flex">
                <a class="blog-img mr-4" style="background-image: url(images/image_1.jpg);"></a>
                <div class="text">
                  <h3 class="heading"><a href="#">Even the all-powerful Pointing has no control about the blind texts</a></h3>
                  <div class="meta">
                    <div><a href="#"><span class="icon-calendar"></span> March 12, 2019</a></div>
                    <div><a href="#"><span class="icon-person"></span> Admin</a></div>
                    <div><a href="#"><span class="icon-chat"></span> 19</a></div>
                  </div>
                </div>
              </div>
              <div class="block-21 mb-4 d-flex">
                <a class="blog-img mr-4" style="background-image: url(images/image_2.jpg);"></a>
                <div class="text">
                  <h3 class="heading"><a href="#">Even the all-powerful Pointing has no control about the blind texts</a></h3>
                  <div class="meta">
                    <div><a href="#"><span class="icon-calendar"></span> March 12, 2019</a></div>
                    <div><a href="#"><span class="icon-person"></span> Admin</a></div>
                    <div><a href="#"><span class="icon-chat"></span> 19</a></div>
                  </div>
                </div>
              </div>
              <div class="block-21 mb-4 d-flex">
                <a class="blog-img mr-4" style="background-image: url(images/image_3.jpg);"></a>
                <div class="text">
                  <h3 class="heading"><a href="#">Even the all-powerful Pointing has no control about the blind texts</a></h3>
                  <div class="meta">
                    <div><a href="#"><span class="icon-calendar"></span> March 12, 2019</a></div>
                    <div><a href="#"><span class="icon-person"></span> Admin</a></div>
                    <div><a href="#"><span class="icon-chat"></span> 19</a></div>
                  </div>
                </div>
              </div>
            </div>

            <div class="sidebar-box ftco-animate">
              <h3 class="heading-sidebar">Tag Cloud</h3>
              <div class="tagcloud">
                <a href="#" class="tag-cloud-link">house</a>
                <a href="#" class="tag-cloud-link">office</a>
                <a href="#" class="tag-cloud-link">building</a>
                <a href="#" class="tag-cloud-link">land</a>
                <a href="#" class="tag-cloud-link">table</a>
                <a href="#" class="tag-cloud-link">interior</a>
                <a href="#" class="tag-cloud-link">exterior</a>
                <a href="#" class="tag-cloud-link">industrial</a>
              </div>
            </div>

            <div class="sidebar-box ftco-animate">
              <h3 class="heading-sidebar">Paragraph</h3>
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ducimus itaque, autem necessitatibus voluptate quod mollitia delectus aut, sunt placeat nam vero culpa sapiente consectetur similique, inventore eos fugit cupiditate numquam!</p>
            </div>
          </div> -->

        </div>
      </div>
    </section> 
		

    <footer class="ftco-footer ftco-section">
      <div class="container">
        <div class="row mb-5">
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Square</h2>
              <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
              <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
                <li class="ftco-animate"><a href="#"><span class="icon-twitter"></span></a></li>
                <li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a></li>
                <li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4 ml-md-4">
              <h2 class="ftco-heading-2">Links</h2>
              <ul class="list-unstyled">
                <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>Home</a></li>
                <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>About</a></li>
                <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>Services</a></li>
                <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>Projects</a></li>
                <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>Contact</a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
             <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Services</h2>
              <ul class="list-unstyled">
                <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>Architectural Design</a></li>
                <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>Interior Design</a></li>
                <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>Exterior Design</a></li>
                <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>Lighting Design</a></li>
                <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>AutoCAD Service</a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
            	<h2 class="ftco-heading-2">Have a Questions?</h2>
            	<div class="block-23 mb-3">
	              <ul>
	                <li><span class="icon icon-map-marker"></span><span class="text">203 Fake St. Mountain View, San Francisco, California, USA</span></li>
	                <li><a href="#"><span class="icon icon-phone"></span><span class="text">+2 392 3929 210</span></a></li>
	                <li><a href="#"><span class="icon icon-envelope"></span><span class="text">info@yourdomain.com</span></a></li>
	              </ul>
	            </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 text-center">

            <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
  Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with <i class="icon-heart color-danger" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
  <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
          </div>
        </div>
      </div>
    </footer>
    
  

  <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>


  <script src="js/jquery.min.js"></script>
  <script src="js/jquery-migrate-3.0.1.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/jquery.easing.1.3.js"></script>
  <script src="js/jquery.waypoints.min.js"></script>
  <script src="js/jquery.stellar.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/jquery.magnific-popup.min.js"></script>
  <script src="js/aos.js"></script>
  <script src="js/jquery.animateNumber.min.js"></script>
  <script src="js/bootstrap-datepicker.js"></script>
  <script src="js/scrollax.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="js/google-map.js"></script>
  <script src="js/main.js"></script>
    
  </body>
</html>