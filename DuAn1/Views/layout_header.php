<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<!-- Header -->
<header class="header">
    <div class="header-top">
        <!-- Logo -->
        <div class="logo">
            <img src="public/img/logo.webp" alt="">
        </div>

        <!-- Search box -->
        <div class="search-box">
            <input type="text" placeholder="Nhập từ khoá để tìm kiếm">
            <button><i class="fas fa-search"></i><img src="public/img/search.png"></button>
        </div>

        <!-- Right icons -->
        <div class="header-actions">
            <a href="#"><img src="public/img/tracking.png">Theo dõi đơn hàng</a>
            <?php if (!isset($_SESSION['user'])): ?>
            <a href="?ctrl=user&act=login"><img src="public/img/account.png">Đăng nhập</a>
            <?php else: ?>
                <a href="?ctrl=user&act=profile">Xin Chào! <?=$_SESSION['user']['HoTen'] ?></a>
                <a href="?ctrl=user&act=logout">Đăng xuất</a>
                <?php endif; ?>
            <a href="#"><img src="public/img/shopping-cart.png">Giỏ hàng</a>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar">
        <a href="?ctrl=page&act=home">TRANG CHỦ</a>
        <a href="#">SẢN PHẨM</a>
        <a href="#">Hãng Sản Xuất</a>
        <a href="#">KHUYẾN MÃI</a>
        <a href="#">TRẢ GÓP 0%</a>
        <a href="#">TIN CÔNG NGHỆ</a>
        <a href="#">LIÊN HỆ</a>
    </nav>
</header>
<?php if (isset($_SESSION['error'])): ?>
        <div style="color:red;text-align:center">
            <?= $_SESSION['error'] ?>
        </div>
    <?php unset($_SESSION['error']);
    endif; ?>