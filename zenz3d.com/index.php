<?php 
session_start();
include('dbconfig.php');
$currentPage = 'homepage'; 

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
<!--meta keywords-->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if (!empty($seoSettings['description'])): ?>
    <meta name="description" content="<?php echo htmlspecialchars($seoSettings['description']); ?>">
<?php endif; ?>
<?php if (!empty($keywords)): ?>
    <meta name="keywords" content="<?php echo htmlspecialchars(implode(', ', array_map('trim', $keywords))); ?>">
<?php endif; ?>
<title>ZENZ3D | High-Quality 3D Printing & Design Services</title>
<!-- Stylesheets -->

<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">

<link rel="shortcut icon" href="assets/images/zenz_logo.png" type="image/x-icon">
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

	<div class="page-wrapper">
		<!-- Main Header -->
		
		<?php include('header.php');?>
		<!-- End Main Header -->
		
		<!-- Banner One -->
		<section class="banner-one">
			<!-- <div class="robot">
				<script type="module" src="https://unpkg.com/@splinetool/viewer@1.3.5/build/spline-viewer.js" defer></script>
				<spline-viewer url="https://prod.spline.design/AqtlWJlNbO-ZMkvz/scene.splinecode"></spline-viewer>
			</div> -->
			<div class="auto-container">
				<!-- Content Column -->
				<div class="banner-one_content">
					<div class="banner-one_content-inner">
						<h1 class="banner-one_heading">ZENZ <br> 3D</h1>
						<div class="lower-box d-flex justify-content-between align-items-center flex-wrap">
							<div class="banner-one_text justify-content-between">Our visionary team crafts <br> transformative experiences</div>
							<div class="banner-one_text-two">Enhancing potential and <br> creation prosperity.</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- End Banner One -->

		<!-- Services Block -->
	
		<section class="gallery-one ">
			<div class="auto-container">
				<div class="row clearfix">
					<div class="sec-title">
						<h2 class="sec-title_heading">Services</h2>
					</div>
					
					<!-- Service Block One -->
					<div class="gallery-block_two col-lg-4 col-md-6 col-sm-12">
						<div class="gallery-block_two-inner wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="gallery-block_two-content">
								<div class="gallery-block_two-image">
									<a href="Services.php"><img src="assets/images/images_zenz/images/fdm.jpg" alt="fdm 3d printing" /></a>
								</div>
								
								<h4 class="gallery-block_two-heading"><a href="Services.php">FDM 3D Print</a></h4>
								<!-- <div class="gallery-block_two-learn_more">
									<a class="read-more" href="Services.php">Learn More <i class="fa-solid fa-arrow-right fa-fw"></i></a>
								</div> -->
							</div>
							<!-- <div class="service-block_one-more">
								<a class="view-more" href="Services.php">Learn More <i class="fa-solid fa-arrow-right fa-fw"></i></a>
							</div> -->
						</div>
					</div>
					
					<!-- Service Block Two -->
					<div class="gallery-block_two col-lg-4 col-md-6 col-sm-12">
						<div class="gallery-block_two-inner wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="gallery-block_two-content">
								<div class="gallery-block_two-image">
									<a href="Services.php"><img src="assets/images/images_zenz/images/resin_3d_print.jpg" alt="resin" /></a>
								</div>
								
								<h4 class="gallery-block_two-heading"><a href="Services.php">Resin 3D Print</a></h4>
								<!-- <div class="gallery-block_two-learn_more">
									<a class="read-more" href="Services.php">Learn More <i class="fa-solid fa-arrow-right fa-fw"></i></a>
								</div> -->
							</div>
							<!-- <div class="service-block_one-more">
								<a class="view-more" href="Services.php">Learn More <i class="fa-solid fa-arrow-right fa-fw"></i></a>
							</div> -->
						</div>
					</div>
					
					<!-- Service Block Three -->
					<div class="gallery-block_two col-lg-4 col-md-6 col-sm-12" >
						<div class="gallery-block_two-inner wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="gallery-block_two-content">
								<div class="gallery-block_two-image">
									<a href="Services.php"><img src="assets/images/images_zenz/images/rapid_v1.jpg" alt="rapid prototyping" /></a>
								</div>
								
								<h4 class="gallery-block_two-heading" style="font-size: 23px;"><a href="Services.php">Rapid Prototyping</a></h4>
								<!-- <div class="gallery-block_two-learn_more">
									<a class="read-more" href="Services.php">Learn More <i class="fa-solid fa-arrow-right fa-fw"></i></a>
								</div> -->
							</div>
							<!-- <div class="service-block_one-more">
								<a class="view-more" href="Services.php">Learn More <i class="fa-solid fa-arrow-right fa-fw"></i></a>
							</div> -->
						</div>
					</div>

					<!--Service Block Four-->
					<div class="gallery-block_two col-lg-4 col-md-6 col-sm-12">
						<div class="gallery-block_two-inner wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="gallery-block_two-content">
								<div class="gallery-block_two-image">
									<a href="Services.php"><img src="assets/images/images_zenz/images/Design Step in how it works v2.jpg" alt="how it works" /></a>
								</div>
								
								<h4 class="gallery-block_two-heading" style="font-size: 23px;"><a href="Services.php">3D Model Designing</a></h4>
								<!-- <div class="gallery-block_two-learn_more">
									<a class="read-more" href="Services.php">Learn More <i class="fa-solid fa-arrow-right fa-fw"></i></a>
								</div> -->
							</div>
							<!-- <div class="service-block_one-more">
								<a class="view-more" href="Services.php">Learn More <i class="fa-solid fa-arrow-right fa-fw"></i></a>
							</div> -->
						</div>
					</div>

					<!-- Service Block Five -->
					<div class="gallery-block_two col-lg-4 col-md-6 col-sm-12">
						<div class="gallery-block_two-inner wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="gallery-block_two-content">
								<div class="gallery-block_two-image">
									<a href="Services.php"><img src="assets/images/images_zenz/images/wood_v2.jpg" alt="wood" /></a>
								</div>
								
								<h4 class="gallery-block_two-heading"><a href="Services.php">Wood 3D Printing</a></h4>
								<!-- <div class="gallery-block_two-learn_more">
									<a class="read-more" href="Services.php">Learn More <i class="fa-solid fa-arrow-right fa-fw"></i></a>
								</div> -->
							</div>
							<!-- <div class="service-block_one-more">
								<a class="read-more" href="Services.php">Learn More <i class="fa-solid fa-arrow-right fa-fw"></i></a>
							</div> -->
						</div>
					</div>

					<!-- Service Block Six -->
					<div class="gallery-block_two col-lg-4 col-md-6 col-sm-12">
						<div class="gallery-block_two-inner wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="gallery-block_two-content">
								<div class="gallery-block_two-image">
									<a href="Services.php"><img src="assets/images/images_zenz/images/metal_3d_print.jpg" alt="metal" /></a>
								</div>
								
								<h4 class="gallery-block_two-heading"><a href="Services.php">Metal 3D Printing</a></h4>
								<!-- <div class="gallery-block_two-learn_more">
									<a class="read-more" href="Services.php">Learn More <i class="fa-solid fa-arrow-right fa-fw"></i></a>
								</div> -->
							</div>
							<!-- <div class="service-block_one-more">
								<a class="view-more" href="Services.php">Learn More <i class="fa-solid fa-arrow-right fa-fw"></i></a>
							</div> -->
						</div>
					</div>
			</div>
		</div>
	</section>
	<!-- End Services -->
	
		<!-- How It works -->
		<section class="services-one justify-content-between">
			<div class="auto-container">
				<!-- Sec Title -->
				<div class="sec-title">
					<h2 class="sec-title_heading">How it Works</h2>
					
				</div>
				<div class="row clearfix">
					
					<!-- Service Block One -->
					<div class="service-block_one col-lg-6 col-md-6 col-sm-12">
						<div class="service-block_one-inner d-flex justify-content-between align-items-center flex-wrap">
						<h3 class="service-block_one-heading" style="color:white;">1<br></h3>
							<h3 class="service-block_one-heading">Design <br> </h3>
							<div class="service-block_one-icon">
								<img src="assets/images/icons/service-1.png" alt="service 1" />
							</div>
						</div>
					</div>
					
					<!-- Service Block One -->
					<div class="service-block_one col-lg-6 col-md-6 col-sm-12">
						<div class="service-block_one-inner d-flex justify-content-between align-items-center flex-wrap">
						<h3 class="service-block_one-heading" style="color:white;">2<br></h3>
							<h3 class="service-block_one-heading">Estimation<br></h3>
							<div class="service-block_one-icon">
								<img src="assets/images/icons/service-2.png" alt="service 2" />
							</div>
						</div>
					</div>
					
					<!-- Service Block One -->
					<div class="service-block_one col-lg-6 col-md-6 col-sm-12">
						<div class="service-block_one-inner d-flex justify-content-between align-items-center flex-wrap">
							<h3 class="service-block_one-heading" style="color:white;">3<br></h3>
							<h3 class="service-block_one-heading">Printing  <br></h3>
							<div class="service-block_one-icon">
								<img src="assets/images/icons/service-3.png" alt="service 3" />
							</div>
						</div>
					</div>
					
					<!-- Service Block One -->
					<div class="service-block_one col-lg-6 col-md-6 col-sm-12">
						<div class="service-block_one-inner d-flex justify-content-between align-items-center flex-wrap">
						<h3 class="service-block_one-heading" style="color:white;">4<br></h3>
							<h3 class="service-block_one-heading">Delivery <br></h3>
							<div class="service-block_one-icon">
								<img src="assets/images/icons/service-4.png" alt="service 4" />
							</div>
						</div>
					</div>	
				</div>
			</div>
		</section>
		<!-- End How it works-->
		
		

	
	<!--Why Use 3D Printing-->
	<section class="journal-one" >
		<div class="auto-container">
			<!-- Sec Title -->
			<div class="sec-title">
				<h2 class="sec-title_heading">Why use 3D Printing</h2>
				<div>
					<h4 style="color: white;size: 10px;background-image:url(assets/images/background/);">By using 3D printing technology, you can leverage your business opportunity and increase your productivity.<br/></h4>
				</div>
			</div>
			<div class="journal-blocks">
				<div class="journal-block_one">
					<div class="journal-block_one-inner">
						<div class="journal-block_one-title">Rapid Prototyping:</div>
						<h5 class="journal-block_one-heading"><a href="journal-detail.php"><br/>Faster product development, reduced costs.</a></h5>
					</div>
				</div>
	
				<div class="journal-block_one">
					<div class="journal-block_one-inner">
						<div class="journal-block_one-title">On-Demand Manufacturing</div>
						<h5 class="journal-block_one-heading"><a href="journal-detail.php">Flexible production, customized products.</a></h5>
					</div>
				</div>
	
				<div class="journal-block_one">
					<div class="journal-block_one-inner">
						<div class="journal-block_one-title">Complex Designs</div>
						<h5 class="journal-block_one-heading"><a href="journal-detail.php">Create intricate shapes, impossible with traditional methods.</a></h5>
					</div>
				</div>
	
	
				<div class="journal-block_one">
					<div class="journal-block_one-inner">
						<div class="journal-block_one-title">Innovation</div>
						<h5 class="journal-block_one-heading"><a href="journal-detail.php">Experiment with new ideas, push boundaries.</a></h5>
					</div>
				</div>
			</div>
		</div>
	</section>
	

	<!-- Why Choose 3D Printing Services -->
	<section class="testimonial-one">
		<div class="auto-container">
			<!-- Sec Title -->
			<div class="sec-title">
				<h2 class="sec-title_heading">Why To Choose 3D Printing Services</h2>
			</div>
			<div class="three-item_carousel swiper-container">
				<div class="swiper-wrapper">

					<!-- Slide -->
					<div class="swiper-slide">
						<!-- Testimonial Block One -->
						<div class="testimonial-block_one">
							<div class="testimonial-block_one-inner">
								<div class="testimonial-block_one-content">
									<h5 class="testimonial-block_one-name"><br/>Cost-Effective</h5>
									<!-- <div class="testimonial-block_one-designation">Save on Equipment and Materials</div> -->
									<h5 class="testimonial-block_one-number">01</h5>
								</div>
								<div class="testimonial-block_one-lower">
									<span class="quote_icon" ><img src="assets/images/icons/quote.png" alt="quote" /></span>
									Outsource your printing needs and avoid the high upfront cost of purchasing a printer and materials.
								</div>
							</div>
						</div>
					</div>
					
					<!-- Slide -->
					<div class="swiper-slide">
						<!-- Testimonial Block One -->
						<div class="testimonial-block_one">
							<div class="testimonial-block_one-inner">
								<div class="testimonial-block_one-content">
									<h5 class="testimonial-block_one-name"><br/>Advanced Technology</h5>
									<!-- <div class="testimonial-block_one-designation">Use Industrial-Grade Printers</div> -->
									<h5 class="testimonial-block_one-number">02</h5>
								</div>
								<div class="testimonial-block_one-lower">
									<span class="quote_icon"><img src="assets/images/icons/quote.png" alt="quote" /></span>
									Get professional-quality prints with access to high-end printers and advanced technologies without the investment.
								</div>
							</div>
						</div>
					</div>
					
					<!-- Slide -->
					<div class="swiper-slide">
						<!-- Testimonial Block One -->
						<div class="testimonial-block_one">
							<div class="testimonial-block_one-inner">
								<div class="testimonial-block_one-content">
									<h5 class="testimonial-block_one-name"><br/>Expert Support</h5>
									<!-- <div class="testimonial-block_one-designation">Professional Guidance</div> -->
									<h5 class="testimonial-block_one-number">03</h5>
								</div>
								<div class="testimonial-block_one-lower">
									<span class="quote_icon"><img src="assets/images/icons/quote.png" alt="quote" /></span>
									Benefit from design help and error reduction, ensuring a smoother process and higher-quality results.
								</div>
							</div>
						</div>
					</div>

					<!-- Slide -->
					<div class="swiper-slide">
						<!-- Testimonial Block One -->
						<div class="testimonial-block_one">
							<div class="testimonial-block_one-inner">
								<div class="testimonial-block_one-content">
									<h5 class="testimonial-block_one-name"><br/>Precision and Reliability</h5>
									<!-- <div class="testimonial-block_one-designation">Achieve Better Accuracy</div> -->
									<h5 class="testimonial-block_one-number">04</h5>
								</div>
								<div class="testimonial-block_one-lower">
									<span class="quote_icon"><img src="assets/images/icons/quote.png" alt="quote" /></span>
									Professional services provide higher precision and better results than most home printers can offer.
								</div>
							</div>
						</div>
					</div>

					<!-- Slide -->
					<div class="swiper-slide">
						<!-- Testimonial Block One -->
						<div class="testimonial-block_one">
							<div class="testimonial-block_one-inner">
								<div class="testimonial-block_one-content">
									<h5 class="testimonial-block_one-name"><br/>Compliance</h5>
									<!-- <div class="testimonial-block_one-designation">Ensure Standards and Certifications</div> -->
									<h5 class="testimonial-block_one-number">05</h5>
								</div>
								<div class="testimonial-block_one-lower">
									<span class="quote_icon"><img src="assets/images/icons/quote.png" alt="quote" /></span>
									Professional services offer certified materials and processes, meeting industry-specific quality and safety standards.
								</div>
							</div>
						</div>
					</div>
					
				</div>
			</div>
			
		</div>
	</section>
	<!-- End Why Choose 3D printing Services -->
	
	<!-- Why Choose ZENZ 3D-->
	<section class="stats-one"  style="background-image:url(assets/images/background/w_b2.jpg)">
		<div class="auto-container">
			<!-- Sec Title -->
			<div class="sec-title">
				<h2 class="sec-title_heading">Why Choose ZENZ 3D</h2>
			</div>
			<div class="inner-container">
				<div class="clearfix">
					
					<!--Why to Choose Zenz 3d-->
					<div>
						<p style="color: white;">At ZENZ3D, we ensure you receive the highest quality 3D printing services with unmatched precision, reliability, and expertise. We use state-of-the-art, industrial-grade 3D printers to deliver exceptional results, guaranteeing your projects are completed to the highest standards. Our services are cost-effective, allowing you to avoid the expensive upfront investment in equipment and materials while enjoying top-tier prints. With our experienced team, we offer expert design consultation and optimization to ensure your models are print-ready and error-free. We pride ourselves on precision and detail, ensuring even the most intricate designs are flawlessly executed. Our wide range of materials, including resins, and flexible filaments, allows us to bring your vision to life with the perfect finish and functionality. Thanks to our fast turnaround times and scalable solutions, we can accommodate both single prototypes and large production runs. At zenz3D, we prioritize your satisfaction and provide personalized support throughout every stage of your project, blending innovation, quality, and cost-efficiency for all your 3D printing needs.</p>
					</div>
					
					<!-- Counter Column
					<div class="stats-one_contact-column col-lg-4 col-md-6 col-sm-6">
						<div class="stats-one_contact-inner wow flipInX" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="stats-one_contact-content">
								<a href="Contactus.php">
								<div class="stats-one_contact-icon fa-regular fa-paper-plane fa-fw"></div>
								<h3>contact</h3>	
								<div class="text">get a quote <br>for your project</div>
								</a>
							</div>
						</div>
					</div>

					 Counter Column 
					<div class="stats-one_contact-column col-lg-4 col-md-6 col-sm-6">
						<div class="stats-one_contact-inner wow flipInX" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="stats-one_contact-content">
								<a href="Aboutus.php">
								<div class="stats-one_contact-icon fa-regular fa-paper-plane fa-fw"></div>
								<h3>About US</h3>
								<div class="text">to learn more<br/> about us</div>
								</a>
							</div>
						</div>
					</div> -->
					
				</div>
			</div>
		</div>
	</section>
	<!-- End Stats One -->
	 

	
	<!-- Awards One(FAQ) -->
	<section class="awards-one">
		<div class="auto-container">
			<!-- Section Title -->
			<div class="sec-title">
				<h2 class="sec-title_heading">FAQ</h2>
			</div>
			<div class="inner-container">
				<!-- FAQ Item -->
				<details class="awards-block_one">
					<summary class="awards-block_one-inner">
						<div class="awards-block_one-number">01</div>
						<h2 class="awards-block_one-title">What is 3D printing?</h2>
					</summary>
					<div class="awards-block_one-content">
						<p style=padding-left:0px;>3D printing is a process of creating three-dimensional objects by layering materials based on a
							digital model. It is also known as additive manufacturing.</p>
					</div>
				</details>
	
				<!-- FAQ Item -->
				<details class="awards-block_one">
					<summary class="awards-block_one-inner">
						<div class="awards-block_one-number">02</div>
						<h2 class="awards-block_one-title">What types of 3D printing technologies do you offer?</h2>
					</summary>
					<div class="awards-block_one-content">
						<p style=padding-left:0px;>We offer various 3D printing technologies, including Fused Deposition Modelling (FDM) and
							Stereolithography (SLA). Each method has its own advantages depending on the material, finish,
							and application.</p>
					</div>
				</details>
	
				<!-- FAQ Item -->
				<details class="awards-block_one">
					<summary class="awards-block_one-inner">
						<div class="awards-block_one-number">03</div>
						<h2 class="awards-block_one-title">What materials do you use for 3D printing?</h2>
					</summary>
					<div class="awards-block_one-content">
						<p style=padding-left:0px;>We offer a wide range of materials, such as PLA, ABS, PETG, resin, nylon, and more. The choice of
							material depends on the application and the required properties of the final object.</p>
					</div>
				</details>
	
				<!-- FAQ Item -->
				<details class="awards-block_one">
					<summary class="awards-block_one-inner">
						<div class="awards-block_one-number">04</div>
						<h2 class="awards-block_one-title">What file formats do I need to provide for 3D printing?</h2>
					</summary>
					<div class="awards-block_one-content">
						<p style=padding-left:0px;>The most common file format for 3D printing is STL (stereolithography), but we can also accept
							other formats like OBJ and 3MF depending on the specific project.</p>
					</div>
				</details>
			</div>
		</div>
	</section>
	<!-- End Awards One -->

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