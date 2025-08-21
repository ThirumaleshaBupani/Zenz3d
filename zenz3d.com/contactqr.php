<?php 
session_start();
include('dbconfig.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta Keywords -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZENZ3D | Contact QR</title>
    
    <!-- Stylesheets -->
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/responsive.css" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/zenz_logo.png" type="image/x-icon">
    <link rel="icon" href="assets/images/favicon.png" type="image/x-icon">
    

    <style>
        .social-table {
            display: table;
            width: 100%;
            margin-top: 30px;
            border-spacing: 10px;
            
        }
        .social-table .row {
            display: table-row;
            box-shadow:1px;
        }
        .social-table .col {
            display: table-cell;
            padding: 10px 15px;
            vertical-align: middle;
            text-align: center;
            width: 60%; 
        }
        .social-table .col a {
            text-decoration: none;
            color: white;
            font-size: 16px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            width: auto; 
            margin-right: 10px; 
        }
        .social-table .col a i {
            margin-right: 10px;
            font-size: 18px; 
        }
        .social-table .col img {
            width: 220px;  
            height: auto; 
            object-fit: contain;
        }
        .sub_col
        {
            text-align: right;
        }
        @media (max-width: 768px) 
        {
            .social-table .row {
                display: block;
                justify-content: center;
            }
            .social-table .col {
                display: block;
                margin-bottom: 10px;
                text-align: center;
                width: 100%; 
            }
            .social-table .col img {
                max-width: 100%; 
                height: auto;
            }
            .social-table .col  a {
                justify-content: center;
                font-size:14px;
            }
            .sub_col
            {
                text-align: left;
            }
        }
    </style>
</head>
<body>

    <div class="page-wrapper">
        <!-- Main Header -->
        <?php include('header.php'); ?>
        <!-- End Main Header -->
        <!-- Page Title -->
        <section class="page-title" style="margin-top:80px">
            <div class="auto-container">
                <h1 class="page-title_heading">Contact</h1>
                <div></div>
            </div>
        </section>
        <!-- End Page Title -->

        <div class="container">
            <div class="social-table">

                <div class="row ">
                    <div class="col" style="text-align: left; ">
                        <a href="https://www.instagram.com/zenz3d/" target="_blank"><i class="fa-brands fa-instagram"></i>Instagram</a></br>
                        <div class="sub_col">
                            <a href="https://www.instagram.com/zenz3d/" target="_blank" style=" color:#75fcff;">https://www.instagram.com/zenz3d/</a>
                        </div>
                    </div>
                    <div class="col">
                        <img src="assets/images/qr/inst_qr.png" alt="Instagram QR" />
                    </div>
                </div>

                <div class="row">
                    <div class="col" style="text-align: left;">
                        <a href="https://wa.me/message/G7QSCKEUUYMAF1" target="_blank"><i class="fa-brands fa-whatsapp"></i>WhatsApp</a>
                        <div class="sub_col">
                        <a href="https://wa.me/message/G7QSCKEUUYMAF1" target="_blank" style=" color:#75fcff;">https://wa.me/message/G7QSCKEUUYMAF1</a>
                        </div>
                    </div>
                    <div class="col">
                        <img src="assets/images/qr/wb_qr.png" alt="WhatsApp QR" />
                    </div>
                </div>

                <div class="row">
                    <div class="col" style="text-align: left;">
                        <a href="https://maps.app.goo.gl/oHzMtKJwJkeu7g2g6" target="_blank"><i class="fa-solid fa-location-dot"></i>Google Maps:</a>
                        <div class="sub_col">
                            <a href="https://maps.app.goo.gl/oHzMtKJwJkeu7g2g6" target="_blank" style=" color:#75fcff;">https://maps.app.goo.gl/oHzMtKJwJkeu7g2g6s</a>
                        </div>
                    </div>
                    <div class="col">
                        <img src="assets/images/qr/gm_qr.png" alt="Google Maps QR" />
                    </div>
                </div>
                
            </div>
        </div>

        <!-- Main Footer -->
        <?php include('footer.php'); ?>
        <!-- End Main Footer -->
    </div>
    <!-- End PageWrapper -->

    <!-- Scripts -->
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/appear.js"></script>
    <script src="assets/js/wow.js"></script>
    <script src="assets/js/swiper.min.js"></script>
    <script src="assets/js/odometer.js"></script>
    <script src="assets/js/gsap.min.js"></script>
    <script src="assets/js/SplitText.min.js"></script>
    <script src="assets/js/ScrollTrigger.min.js"></script>
    <script src="assets/js/ScrollToPlugin.min.js"></script>
    <script src="assets/js/ScrollSmoother.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
