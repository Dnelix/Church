<?php require_once '../_base/_init_.php'; ?>

<!DOCTYPE html>
<html lang="en" class="js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title><?= $c_title; ?></title>
    <meta name="description" content="<?= $c_description; ?>">
    <meta name="keywords" content="<?= $c_keywords; ?>">
    <meta name="author" content="Dnelix">
    
    <link rel="shortcut icon" type="image/x-icon" href="<?= $c_favicon; ?>">

    <!-- Font Awesome Icons CSS -->
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <!-- Themify Icons CSS -->
    <link rel="stylesheet" href="assets/css/themify-icons.css">
    <!-- Elegant Font Icons CSS -->
    <link rel="stylesheet" href="assets/css/elegant-font-icons.css">
    <!-- Elegant Line Icons CSS -->
    <link rel="stylesheet" href="assets/css/elegant-line-icons.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- Venobox CSS -->
    <link rel="stylesheet" href="assets/css/venobox/venobox.css">
    <!-- OWL-Carousel CSS -->
    <link rel="stylesheet" href="assets/css/owl.carousel.css">
    <!-- Slick Nav CSS -->
    <link rel="stylesheet" href="assets/css/slicknav.min.css">
    <!-- Css Animation CSS -->
    <link rel="stylesheet" href="assets/css/css-animation.min.css">
    <!-- Nivo Slider CSS -->
    <link rel="stylesheet" href="assets/css/nivo-slider.css">
    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/main/<?= $css_file; ?>">
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="assets/css/responsive.css">

    <script src="assets/js/vendor/modernizr-2.8.3-respond-1.4.2.min.js"></script>

    <style name="dynamic_styles">
        .pri_color{color: <?= $pri_color;?>}
        .pri_bg{background-color: <?= $pri_color;?>;}
        .sec_color{color: <?= $sec_color;?>}
        .sec_bg{background-color: <?= $sec_color;?>;}
        .tet_color{color: <?= $tet_color;?>}
        .tet_bg{background-color: <?= $tet_color;?>;}
        a {color: <?= $tet_color;?>}

        .default-btn {background-color: <?= $pri_color;?>;}
        .top-content-wrap .right-info i {color: <?= $pri_color;?>}
        .section-heading .heading-border {border-top: 5px solid <?= $tet_color;?>;}
        .widget-content .address li i {color: <?= $sec_color;?>;}
        .widget-content .social-icon li a {color: <?= $sec_color;?>}

        .owl-nav div {background-color: <?= $pri_color;?>;}
        .owl-dots .owl-dot.active {background-color: <?= $pri_color;?>;}
    </style>
</head>		