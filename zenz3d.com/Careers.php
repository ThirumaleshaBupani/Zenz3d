<?php
session_start();
include('dbconfig.php');

$sql = "SELECT * FROM careers";
$careers_conn = mysqli_query($conn, $sql);

if (!$careers_conn) {
    die("Error: " . $sql . "<br>" . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ZENZ3D | Careers</title>
<!-- Stylesheets -->
<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">
<link rel="icon" href="assets/images/favicon.png" type="image/x-icon">

<!-- Responsive -->


<style>
    .single-work .column.col-lg-6:nth-child(3) {
        margin-left: 60px;
    }
</style>

</head>

<body>

<div class="page-wrapper image-layer" style="background-image:url(assets/images/background/4.jpg)"> 
    <!-- Main Header -->
    <?php include('header.php'); ?>
    <!-- End Main Header -->
    

    <!-- Page Title -->
    <section class="page-title">
        <div class="auto-container">
            <h1 class="page-title_heading">Careers</h1>
        </div>
    </section>
    <!-- End Page Title -->

    <!--Careers-->
    <section class="gallery-one">
        <div class="auto-container">
            <div class="row clearfix">
                <?php
                if (mysqli_num_rows($careers_conn) > 0) {
                    while ($row = mysqli_fetch_assoc($careers_conn)) {
                        echo '
                        <div class="gallery-block_two col-lg-4 col-md-6 col-sm-12">
                            <div class="gallery-block_two-inner wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                                <div class="gallery-block_two-content">
                                    <div class="gallery-block_two-image">
                                        <a href="careers_form.php"><img src="admin/inc/careers_img/' . htmlspecialchars($row['career_img']) . '" alt="" /></a>
                                    </div>
                                    <div class="gallery-block_two-title">Post</div>
                                    <h4 class="gallery-block_two-heading"><a href="careers_form.php">' . htmlspecialchars($row['career_name']) . '</a></h4>
                                </div>
                                <div class="service-block_one-more">
                                    <a class="view-more" href="careers_form.php">Learn More <i class="fa-solid fa-arrow-right fa-fw"></i></a>
                                </div>
                            </div>
                        </div>';
                    }
                } else {
                    echo '<p>No careers available at the moment.</p>';
                }
                ?>
            </div>
        </div>
    </section>
    <!--End Of Careers-->


    <!-- Footer -->
    <?php include('footer.php'); ?>
    <!-- End Footer -->
</div>
	
<!-- End PageWrapper -->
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
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script> 
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
<!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->

</body>
</html>