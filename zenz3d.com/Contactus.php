<?php
session_start();
include('dbconfig.php');
$currentPage = 'contactus'; 

$sql = "SELECT * FROM contact_details";
$careers_conn = mysqli_query($conn, $sql);

if (!$careers_conn) {
    die("Error: " . $sql . "<br>" . mysqli_error($conn));
}
$contact_details = mysqli_fetch_assoc($careers_conn);


 $sql = "SELECT title, description, keywords FROM seo_settings WHERE page_name = '$currentPage'";
 $result = $conn->query($sql);

 $seoSettings = [];
 if ($result->num_rows > 0) {
     $seoSettings = $result->fetch_assoc();  
 } else {
     echo "No SEO settings found for this page.";
 }


 $keywords = !empty($seoSettings['keywords']) ? explode(',', $seoSettings['keywords']) : [];

?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if (!empty($seoSettings['description'])): ?>
   <meta name="description" content="<?php echo htmlspecialchars($seoSettings['description']); ?>">
<?php endif; ?>
<?php if (!empty($keywords)): ?>
   <meta name="keywords" content="<?php echo htmlspecialchars(implode(', ', array_map('trim', $keywords))); ?>">
<?php endif; ?>
<title>ZENZ3D | Get in Touch With Our 3D Experts Today</title>
<!-- Stylesheets -->
<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">
<link rel="icon" href="assets/images/favicon.png" type="image/x-icon">

<!-- Responsive -->


</head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-2BNVVJD6H2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-2BNVVJD6H2');
</script>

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
							<li>
        						<a href="https://wa.me/9390288323">
            					<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="20" height="20" viewBox="0 0 50 50"style="filter: invert(1)">
									<path d="M25,2C12.318,2,2,12.318,2,25c0,3.96,1.023,7.854,2.963,11.29L2.037,46.73c-0.096,0.343-0.003,0.711,0.245,0.966 C2.473,47.893,2.733,48,3,48c0.08,0,0.161-0.01,0.24-0.029l10.896-2.699C17.463,47.058,21.21,48,25,48c12.682,0,23-10.318,23-23 S37.682,2,25,2z M36.57,33.116c-0.492,1.362-2.852,2.605-3.986,2.772c-1.018,0.149-2.306,0.213-3.72-0.231 c-0.857-0.27-1.957-0.628-3.366-1.229c-5.923-2.526-9.791-8.415-10.087-8.804C15.116,25.235,13,22.463,13,19.594 s1.525-4.28,2.067-4.864c0.542-0.584,1.181-0.73,1.575-0.73s0.787,0.005,1.132,0.021c0.363,0.018,0.85-0.137,1.329,1.001 c0.492,1.168,1.673,4.037,1.819,4.33c0.148,0.292,0.246,0.633,0.05,1.022c-0.196,0.389-0.294,0.632-0.59,0.973 s-0.62,0.76-0.886,1.022c-0.296,0.291-0.603,0.606-0.259,1.19c0.344,0.584,1.529,2.493,3.285,4.039 c2.255,1.986,4.158,2.602,4.748,2.894c0.59,0.292,0.935,0.243,1.279-0.146c0.344-0.39,1.476-1.703,1.869-2.286 s0.787-0.487,1.329-0.292c0.542,0.194,3.445,1.604,4.035,1.896c0.59,0.292,0.984,0.438,1.132,0.681 C37.062,30.587,37.062,31.755,36.57,33.116z"></path>
								</svg> WhatsApp
        						</a>
    						</li>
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