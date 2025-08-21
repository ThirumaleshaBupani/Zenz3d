<?php
include('dbconfig.php');
$currentPage = 'aboutus'; 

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
<title>ZENZ3D | Learn About Our 3D Printing Mission & Team</title>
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
	img{
		border: none !important;
	}
</style>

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

<div class="page-wrapper image-layer" style="background-image:url(assets/images/background/4.jpg)">	
	<!-- Main Header -->
	<?php include('header.php');?>
	<!-- End Main Header -->
	
	<!-- Page Title -->
	<section class="page-title" >
		<div class="auto-container">
			<h1 class="page-title_heading" style="padding-top: 43px;">About</h1>
			<div class="page-title_text">Introducing Our Identity</div>
		</div>
	</section>
	<!-- End Page Title -->

	<!--About ZenZ 3D -->
	<section class="single-work  " >
		<div class="auto-container">
			<div class="row clearfix .align_box">
				<!-- Column -->
				
				<!-- Column -->
				<div class="column col-lg-6 col-md-12 col-sm-12">
					<h2 class="single-work_title">About ZENZ 3D</h2>
					<p style=padding-left:0px;>At ZENZ 3D, we are passionate about empowering innovation and driving progress through the power of 3D printing. Our
					team of experts has a deep understanding of the technology's capabilities and limitations, allowing us to provide
					tailored solutions for our clients. </p>
					<p style=padding-left:0px;>With a focus on delivering high-quality products and exceptional customer service, we have established ourselves as a
					trusted partner in the industry. Our expertise spans from mechanical engineering to manufacturing, and we are committed
					to helping businesses like yours bring their ideas to life.</p>
				</div>

				<div class="column col-lg-6 col-md-12 col-sm-12">
					<div class="single-work_image">
						<img src="assets/images/images_zenz/ZENZ3D-removebg.png" alt="" />
					</div>
				</div>
			</div>
		</div>
	</section>


	<section class="single-work" >
		<div class="auto-container">
			<!-- Sec Title -->
			<div class="sec-title">
				<h2 class="sec-title_heading">Our Story</h2>
			</div>
			<div class="inner-container">
				<div class="clearfix">
	
					<!--Our Story-->
					<div>
						<p style="color: white;">We began our journey by recognizing the immense potential of 3D printing to transform industries and revolutionize the
						way products are designed, prototyped, and manufactured. With a team of experienced professionals, we set out to create
						a company that would specialize in providing top-notch 3D printing services to clients across various sectors.
						Today, we pride ourselves on being a 3D printing solution, with a strong reputation for delivering exceptional results
						and exceeding client expectations. Our expertise extends from FDM (Fused Deposition Modelling) to resin printing, and we
						are committed to staying at the forefront of technological advancements in the industry.</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="single-work" >
		<div class="auto-container">
			<!-- Sec Title -->
			<div class="sec-title">
				<h2 class="sec-title_heading">Our Mission</h2>
			</div>
			<div class="inner-container">
				<div class="clearfix">
	
					<!--Our Mission-->
					<div>
						<p style="color: white;">At ZENZ 3D, our mission is simple: to empower innovation by providing cutting-edge 3D printing solutions that enable
						businesses like yours to bring their ideas to life. We believe that by working closely with our clients, we can help
						them overcome challenges and achieve success through innovative design, prototyping, and manufacturing.</p>
					</div>
				</div>
			</div>
		</div>
	</section>



	
	
	
	<!-- Awards One -->
	<section class="awards-one" >
		<div class="auto-container">
			<!-- Sec Title -->
			<div class="sec-title">
				<h2 class="sec-title_heading">Our Values</h2>
			</div>
			<div class="inner-container">
				
				<!-- FAQ Item -->
				<details class="awards-block_one">
					<summary class="awards-block_one-inner">
						<div class="awards-block_one-number">01</div>
						<h2 class="awards-block_one-title">Innovation</h2>
					</summary>
					<div class="awards-block_one-content">
						<p>We are dedicated to staying at the forefront of technological advancements in 3D printing, continuously exploring new possibilities to push the boundaries of innovation. Our commitment is to provide cutting-edge solutions that empower our clients to bring their creative ideas to life, enhance their product development processes, and achieve greater efficiency. By staying ahead of industry trends, we aim to offer state-of-the-art technology that drives progress, supports groundbreaking designs, and fosters new opportunities for innovation across various sectors.</p>
					</div>
				</details>
	
				<!-- FAQ Item -->
				<details class="awards-block_one">
					<summary class="awards-block_one-inner">
						<div class="awards-block_one-number">02</div>
						<h2 class="awards-block_one-title">Quality</h2>
					</summary>
					<div class="awards-block_one-content">
						<p>
							We prioritize delivering top-quality products and providing exceptional customer service to ensure that our clients achieve the best possible results. Our focus is on understanding the unique needs of each client, offering tailored solutions, and maintaining the highest standards of excellence throughout every stage of the process. By consistently exceeding expectations, we aim to build long-lasting relationships based on trust, satisfaction, and the successful achievement of our clients' goals.</p>
					</div>
				</details>
	
				<!-- FAQ Item -->
				<details class="awards-block_one">
					<summary class="awards-block_one-inner">
						<div class="awards-block_one-number">03</div>
						<h2 class="awards-block_one-title">Collaboration</h2>
					</summary>
					<div class="awards-block_one-content">
						<p>
							We believe in fostering strong, collaborative relationships with our clients, working hand-in-hand to achieve success. By combining innovative design, efficient prototyping, and advanced manufacturing techniques, we help bring ideas to life and create solutions that drive progress. Our approach is centered around open communication and a deep understanding of our clients' needs, ensuring that we deliver results that exceed expectations and support long-term success.</p>
					</div>
				</details>
					<!-- <div class="stats-one_contact-inner wow flipInX" data-wow-delay="0ms" data-wow-duration="1500ms" style="display: flex; align-items: center; justify-content: center; height: 100%;">
						<div class="stats-one_contact-content">
							<a href="contact.php">
								<div class="stats-one_contact-icon fa-regular fa-paper-plane fa-fw"></div>
								<h3>Contact Us</h3>
								<div class="text">Get In Touch</div>
							</a>
						</div>
					</div> -->
				</div>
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