<?php
session_start();
include('dbconfig.php');

$sql = "SELECT * FROM contact_details";
$careers_conn = mysqli_query($conn, $sql);

if (!$careers_conn) {
    die("Error: " . $sql . "<br>" . mysqli_error($conn));
}
$contact_details = mysqli_fetch_assoc($careers_conn);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>ZENZ3D| Contact Us</title>
<!-- Stylesheets -->
<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">
<link rel="icon" href="assets/images/favicon.png" type="image/x-icon">

<!-- Responsive -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

</head>

<body>

<div class="page-wrapper image-layer" style="background-image:url(assets/images/background/4.jpg);">

	
	<!-- Main Header -->
	<?php include('header.php');?>
	<!-- End Main Header -->
	
	<!-- Page Title -->
	<section class="page-title" style="background-image: url(assets/images/background/co_v1.jpeg);">
		<div class="auto-container">
			<h1 class="page-title_heading">Contact</h1>
			<div></div>
		</div>
	</section>
	<!-- End Page Title -->

	<!-- Contact One -->
	<section class="contact-one" >
		<div class="auto-container">
			<div class="row clearfix">
				
				<!-- Info Column -->
				<div class="contact-one_info-column col-lg-6 col-md-6 col-sm-12">
					<div class="contact-one_info-outer">
						<h2 class="contact-one_heading">We're dedicated to Bring our Vision of Innovation to Life </h2>
						<ul class="contact-one_list" style="font-size:30px;">
                            <li  ><?php echo htmlspecialchars($contact_details['contact_address']); ?></li>
                            <li><a style="font-size:30px;"  href="tel:<?php echo htmlspecialchars($contact_details['contact_phno']); ?>"><?php echo htmlspecialchars($contact_details['contact_phno']); ?></a></li>
							<li></li>
                            <li><a style="font-size:30px;" href="mailto:<?php echo htmlspecialchars($contact_details['contact_mail']); ?>"><?php echo htmlspecialchars($contact_details['contact_mail']); ?></a></li>
                        </ul>
						<ul class="contact-one_socials">
							<li><a href="https://www.facebook.com"><i class="fa-brands fa-facebook-f" style="transform: none !important; margin-right:10px;"></i>Facebook</a></li>
							<li><a href="https://www.instagram.com/zenz3d/"><i class="fa-brands fa-instagram" style="transform: none !important; margin-right:10px;"></i> Instagram</a></li>
						</ul>
					</div>
				</div>
				
				<!-- Form Column -->
				<div class="contact-one_form-column col-lg-6 col-md-6 col-sm-12">
					<div class="contact-one_form-outer">
						<h3>Drop us a line</h3>
						
						<!-- Contact Form -->
						<div class="contact-form">
							<form method="post" action="sendemail.php" id="contact-form">
								<div class="row clearfix">
									
									<div class="col-lg-6 col-md-6 col-sm-12 form-group">
										<input type="text" name="username" placeholder="Name" required="">
									</div>
									
									<div class="col-lg-6 col-md-6 col-sm-12 form-group">
										<input type="email" name="email" placeholder="Email" required="">
									</div>
									
									<div class="col-lg-6 col-md-6 col-sm-12 form-group">
										<input type="text" name="phone" placeholder="Phone" required="">
									</div>
									
									<div class="col-lg-6 col-md-6 col-sm-12 form-group">
										<input class="text" type="text" name="query" placeholder="Subject" required="">
									</div>
									
									<div class="col-lg-12 col-md-12 col-sm-12 form-group">
										<textarea class="" name="message" placeholder="Message"></textarea>
									</div>
									
									<div class="col-lg-12 col-md-12 col-sm-12 form-group">
										<!-- Button Box -->
										<button type="submit" class="theme-btn submit-btn">
											send
										</button>
									</div>
									
								</div>
							</form>
						</div>
						<!-- End Contact Form -->
						
					</div>
				</div>
				
			</div>
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3806.7090963506334!2d78.45363437377102!3d17.4257428017018!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bcb97ce82254d59%3A0xef171685b263cdce!2sZENZ3D!5e0!3m2!1sen!2sin!4v1737460272822!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

		</div>
	</section>
	<!-- Contact One -->
	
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