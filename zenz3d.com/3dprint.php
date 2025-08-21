<?php 
include('dbconfig.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ZENZ3D | 3DPrint</title>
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

<div class="page-wrapper image-layer">
 	

	
	<!-- Main Header -->
	<?php include('header.php');?>
	<!-- End Main Header -->

	<!-- Page Title -->
	<section class="page-title">
		<div class="auto-container">
			<h1 class="page-title_heading">3D Printing</h1>
			<div class="page-title_text">Learn more about 3D printing</div>
		</div>
	</section>
	<!-- End Page Title -->


	<!-- What Is 3D Print -->
	<section class="journal-detail">
		<div class="auto-container">
			<!-- Sec Title -->
			<div class="sec-title">
				<h2 class="sec-title_heading">What is 3D Printing?</h2>
			</div>
			<div class="inner-container">
				<div class="clearfix">
					
					<!--What Is 3D Print-->
					<div>
						<p style="color: white;">3D printing or additive manufacturing (AM) technologies create three-dimensional parts from computer-aided design (CAD) models by successively adding material layer by layer until physical part is created. 
							While 3D printing technologies have been around since the 1980s, recent advances in machinery, materials, and software have made 3D printing accessible to a wider range of businesses, enabling more and more companies to use tools previously limited to a few high-tech industries.
						</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Working of 3D print -->

	<!--Why Use 3D Printing-->
	<section class="journal-one">
		<div class="auto-container">
			<!-- Sec Title -->
			<div class="sec-title">
				<h2 class="sec-title_heading">Working of 3D Print</h2>
				<div>
					<h4 style="color: white;size: 10px;">By using 3D printing technology, you can leverage your business opportunity and increase your productivity.<br/></h4>
				</div>
			</div>
			<div class="journal-blocks">
				<div class="journal-block_one">
					<div class="journal-block_one-inner">
						<div class="journal-block_one-title">Creating the Virtual Design </div>
						<h5 class="journal-block_one-heading">The 3D printing process begins with creating a virtual design of the object.</h5>
					</div>
				</div>
	
				<div class="journal-block_one">
					<div class="journal-block_one-inner">
						<div class="journal-block_one-title">Preparing the Model for Printing (Slicing) </div>
						<h5 class="journal-block_one-heading">Slicing takes the 3D model and divides it into hundreds or even thousands of thin, horizontal layers.</h5>
					</div>
				</div>
	
				<div class="journal-block_one">
					<div class="journal-block_one-inner">
						<div class="journal-block_one-title">Uploading the Sliced Model to the 3D Printer </div>
						<h5 class="journal-block_one-heading">This is typically done by transferring the file via a USB cable or a wireless connection.</h5>
					</div>
				</div>
	
	
				<div class="journal-block_one">
					<div class="journal-block_one-inner">
						<div class="journal-block_one-title">Printing the Object (Material Extrusion) </div>
						<h5 class="journal-block_one-heading">The core process of 3D printing involves material extrusion, where the 3D printer uses a nozzle to extrude .</h5>
					</div>
				</div>
			</div>
		</div>
	</section>
	
	<!--End of Working of 3D Print-->

	<!--Resin 3D Print-->

	<section class="single-work">
		<div class="auto-container">
			<div class="row clearfix">
	
				<div class="column col-lg-6 col-md-12 col-sm-12">
					<h2 class="single-work_title">Resin 3D Printing</h2>
					<p>
						Resin 3D printing, or vat photopolymerization, uses light to cure liquid resin into precise objects. The process builds the object layer by layer, with the build platform moving as each layer solidifies into the desired shape. This allows for the creation of highly detailed and smooth designs.
					</p>
					<p>
						Resin printers are ideal for producing prototypes, models, and complex parts with fine resolution. They are widely used in industries such as automotive, aerospace, jewelry, and healthcare due to their ability to create high-quality, intricate components.
					</p>
				</div>
	
				<!-- Column -->
				<div class="column col-lg-6 col-md-12 col-sm-12">
					<div class="single-work_image">
						<img src="assets/images/images_zenz/images/Resin 3D high quality.jpg" alt="" />
					</div>
				</div>
				<!-- Column -->
			</div>
		</div>
	</section>


	<!--End of Resin 3D Print-->


	<!--FDM 3D Print-->
	<section class="single-work">
		<div class="auto-container">
			<div class="row clearfix">
				<!-- Column -->
				<div class="column col-lg-6 col-md-12 col-sm-12">
					<div class="single-work_image">
						<img src="assets/images/images_zenz/images/3D printing with Screen v1.jpg" alt="" />
					</div>
				</div>
				<!-- Column -->
				<div class="column col-lg-6 col-md-12 col-sm-12">
					<h2 class="single-work_title">FDM 3D Printing</h2>
					<p>FDM is a 3D printing method that builds objects layer by layer using melted thermoplastic filament. The printer extrudes
					the plastic through a nozzle, forming 3D parts.</p>
					<p>The process starts with a 3D model loaded into the printer, followed by heating and extruding the material to build layers. Support structures are added for complex shapes and removed after printing.</p>
					<p>FDM is widely popular because it is more affordable and accessible. It also offers flexible material options,
						which are commonly used for a variety of applications. Additionally, FDM is great for creating
						functional parts, as it
						produces durable and reliable components suitable for practical use, such as prototypes and end-use
						products.</p>
				</div>
			</div>
		</div>
	</section>

	

	<!--End of FDM 3D Print-->
	<!--Materials used for 3D Print-->

	<section class="journal-one">
		<div class="auto-container">
			<!-- Sec Title -->
			<div class="sec-title">
				<h2 class="sec-title_heading">Materials used for 3D Printing</h2>
			</div>
			<div class="journal-blocks">
				<div class="journal-block_one">
					<div class="journal-block_one-inner">
						<div class="journal-block_one-title">PLA (Poly-Lactic Acid)</div>
						<h5 class="journal-block_one-heading">One of the most used printing materials. It's not suitable for high-heat
						applications due to its melting point of 65°C (around 150°F).</h5>
					</div>
				</div>
	
				<div class="journal-block_one">
					<div class="journal-block_one-inner">
						<div class="journal-block_one-title">ABS</div>
						<h5 class="journal-block_one-heading">The second most used material after PLA. Unlike PLA, it can be used for high-heat applications with
						a melting point of 105°C (around 221°F). It's stronger and more durable than PLA.</h5>
					</div>
				</div>
	
				<div class="journal-block_one">
					<div class="journal-block_one-inner">
						<div class="journal-block_one-title">PETG </div>
						<h5 class="journal-block_one-heading">Combines the advantages of PLA and ABS. It provides high impact strength, mechanical strength,
						flexibility, and offers temperature, chemical, and wear resistance.</h5>
					</div>
				</div>
	
	
				<div class="journal-block_one">
					<div class="journal-block_one-inner">
						<div class="journal-block_one-title">Nylon </div>
						<h5 class="journal-block_one-heading">Ideal for products that need to withstand scuffs. It is flexible and strong, suitable for
								developing tires.</h5>
					</div>
				</div>

				<div class="journal-block_one">
					<div class="journal-block_one-inner">
						<div class="journal-block_one-title">TPU (Thermoplastic Polyurethane)</div>
						<h5 class="journal-block_one-heading">Typically, a PLA or ABS infused with strong fibres, providing improved stability and
						strength. It significantly enhances the stiffness and rigidity of an object.</h5>
					</div>
				</div>


			</div>
		</div>
	</section>
	
	<!--End of Materials used for 3D Print-->

	


	<!--Industries That Utilize 3D printing-->
	<section class="testimonial-one">
		<div class="auto-container">
			<!-- Sec Title -->
			<div class="sec-title">
				<h2 class="sec-title_heading">Industries That Use 3D Printing</h2>
			</div>
			<div class="three-item_carousel swiper-container">
				<div class="swiper-wrapper">

					<!-- Slide -->
					<div class="swiper-slide">
						<!-- Testimonial Block One -->
						<div class="testimonial-block_one">
							<div class="testimonial-block_one-inner">
								<div class="testimonial-block_one-content">
									<h5 class="testimonial-block_one-name"><br/>Mechanical Engineering </h5>
									<!-- <div class="testimonial-block_one-designation">Save on Equipment and Materials</div> -->
									<h5 class="testimonial-block_one-number">01</h5>
								</div>
								<div class="testimonial-block_one-lower">
									<span class="quote_icon"><img src="assets/images/icons/quote.png" alt="" /></span>
									As 3D printers become more accurate and a wide range of materials are available, the mechanical engineering industry has
									adopted this technology widely. It is now one of the most extensive industries using 3D printing for creating
									prototypes, parts, and tools.
								</div>
							</div>
						</div>
					</div>
					
					<!-- Slide -->
					<div class="swiper-slide">
						<!-- Testimonial Block One -->
						<div class="testimonial-block_two">
							<div class="testimonial-block_two-inner">
								<div class="testimonial-block_two-content">
									<h5 class="testimonial-block_two-name"><br/>Medical and Healthcare Industry</h5>
									<!-- <div class="testimonial-block_one-designation">Use Industrial-Grade Printers</div> -->
									<h5 class="testimonial-block_two-number">02</h5>
								</div>
								<div class="testimonial-block_two-lower">
									<span class="quote_icon"><img src="assets/images/icons/quote.png" alt="" /></span>
									The medical and healthcare industry has benefited immensely from 3D printing technology. Dental sector uses this
									technology for mass production of crowns, guards, surgery drill guides, the surgery sector is using it for bone
									replacement, and customizable prosthetic limbs tailored to individual patients' needs.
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
									<h5 class="testimonial-block_one-name"><br/>Architecture</h5>
									<!-- <div class="testimonial-block_one-designation">Minimize Errors with Professional Guidance</div> -->
									<h5 class="testimonial-block_one-number">03</h5>
								</div>
								<div class="testimonial-block_one-lower">
									<span class="quote_icon"><img src="assets/images/icons/quote.png" alt="" /></span>
									Architects use 3D printing for creating detailed models of their projects. This allows for better visualization, more
									precise planning, and faster prototyping of architectural designs.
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
									<h5 class="testimonial-block_one-name"><br/>Aerospace</h5>
									<!-- <div class="testimonial-block_one-designation">Achieve Better Accuracy</div> -->
									<h5 class="testimonial-block_one-number">04</h5>
								</div>
								<div class="testimonial-block_one-lower">
									<span class="quote_icon"><img src="assets/images/icons/quote.png" alt="" /></span>
									The aerospace industry uses 3D printing for producing lightweight, strong components. It helps in manufacturing complex
									parts that are difficult to create with traditional methods, thus enhancing fuel efficiency and performance.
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
									<h5 class="testimonial-block_one-name"><br/>Robotics</h5>
									<!-- <div class="testimonial-block_one-designation">Ensure Standards and Certifications</div> -->
									<h5 class="testimonial-block_one-number">05</h5>
								</div>
								<div class="testimonial-block_one-lower">
									<span class="quote_icon"><img src="assets/images/icons/quote.png" alt="" /></span>
									3D printing enables the rapid prototyping and production of custom parts for robots. This includes creating unique
									gears, housings, and functional components that can be quickly iterated and evaluated.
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
									<h5 class="testimonial-block_one-name"><br />Automotive</h5>
									<!-- <div class="testimonial-block_one-designation">Ensure Standards and Certifications</div> -->
									<h5 class="testimonial-block_one-number">06</h5>
								</div>
								<div class="testimonial-block_one-lower">
									<span class="quote_icon"><img src="assets/images/icons/quote.png" alt="" /></span>
									In the automotive industry, 3D printing is used for prototyping new vehicle parts, creating custom components, and even
									manufacturing end-use parts. This technology accelerates the design process and allows for more experimentation with
									modern designs.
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
									<h5 class="testimonial-block_one-name"><br />Construction</h5>
									<!-- <div class="testimonial-block_one-designation">Ensure Standards and Certifications</div> -->
									<h5 class="testimonial-block_one-number">07</h5>
								</div>
								<div class="testimonial-block_one-lower">
									<span class="quote_icon"><img src="assets/images/icons/quote.png" alt="" /></span>
									3D printing in construction involves the creation of building components, entire structures, and even housing.
									Large-scale 3D printers can construct building parts on-site, reducing labour costs and construction time.
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>
			
		</div>
	</section>

	<!--End of Industries That Utilize 3D printing-->



	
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