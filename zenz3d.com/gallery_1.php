<?php 
    session_start();
    include('dbconfig.php');
    $sql_1 = "SELECT * FROM gallery_cat ";
    $sql_2 = "SELECT * FROM gallery ";
    $gal_conn = mysqli_query($conn, $sql_1);
    $gal_conn = mysqli_query($conn, $sql_1);
    if ($gal_conn) 
    {
        echo "Connected and retrieved data";
    } 
    else 
    {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
?>


<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>ZENZ3D | Gallery</title>
<!-- Stylesheets -->
<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">
<link rel="icon" href="assets/images/favicon.png" type="image/x-icon">

<!-- Responsive -->


<!-- jQuery and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


</head>

<body>

<div class="page-wrapper image-layer">    

	<!-- Main Header -->
	<?php include('header.php');?>
	<!-- End Main Header -->

	<section class="page-title"> 
        <div class="auto-container"> 
            <h1 class="page-title_heading">Gallery</h1> 
        </div> 
    </section> 
    <!-- End Page Title --> 
     
 
    
    <!-- Gallery Section 1--> 
    <div class="gallery-container auto-container"> 
		<div><h2>FDM</h2></div>
        <div class="row"> 
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery7.jpg" alt="Gallery Image 1"> 
            </div>
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery2.jpg" alt="Gallery Image 2"> 
            </div> 
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery3.jpg" alt="Gallery Image 3"> 
            </div> 
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery4.jpg" alt="Gallery Image 4"> 
            </div> 
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery5.jpg" alt="Gallery Image 5"> 
            </div> 
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery6.jpg" alt="Gallery Image 6"> 
            </div>   
        </div>
    </div> 
    <!-- End Gallery Section 1-->

	<!-- Gallery Section 2--> 
    <div class="gallery-container auto-container"> 
		<div><h2>Resin</h2></div>
        <div class="row"> 
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery7.jpg" alt="Gallery Image 1"> 
            </div>
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery2.jpg" alt="Gallery Image 2"> 
            </div> 
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery3.jpg" alt="Gallery Image 3"> 
            </div> 
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery4.jpg" alt="Gallery Image 4"> 
            </div> 
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery5.jpg" alt="Gallery Image 5"> 
            </div> 
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery6.jpg" alt="Gallery Image 6"> 
            </div>   
        </div>
    </div> 
    <!-- End Gallery Section 2-->

	<!-- Gallery Section 3--> 
    <div class="gallery-container auto-container"> 
		<div><h2>Designing</h2></div>
        <div class="row"> 
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery7.jpg" alt="Gallery Image 1"> 
            </div>
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery2.jpg" alt="Gallery Image 2"> 
            </div> 
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery3.jpg" alt="Gallery Image 3"> 
            </div> 
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery4.jpg" alt="Gallery Image 4"> 
            </div> 
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery5.jpg" alt="Gallery Image 5"> 
            </div> 
            <div class="col-lg-4 col-md-6 gallery-item"> 
                <img src="assets/images/gallery6.jpg" alt="Gallery Image 6"> 
            </div>   
        </div>
    </div> 
    <!-- End Gallery Section 3-->

    <!-- Main Footer -->
	<?php include('footer.php');?>
	<!-- End Main Footer -->
	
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
<!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
<!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->

</body>
</html>