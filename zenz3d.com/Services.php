<?php 
session_start();
include('dbconfig.php');

$sql_1 = "SELECT * FROM service_gal";
$gal_cat_conn = mysqli_query($conn, $sql_1);
$currentPage = 'services'; 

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
<title>ZENZ3D | Explore Our Full Range of 3D Services</title>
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
			<h1 class="page-title_heading">Services</h1>
			<div class="page-title_text">Services We Provide At ZENZ3D</div>
		</div>
	</section>


	<!-- End Page Title -->



	<!-- Services -->
	<!--Designing 3D Model-->
	<section class="single-work">
		<div class="auto-container">
			<div class="row clearfix">
	
				<div class="column col-lg-6 col-md-12 col-sm-12">
					<h2 class="single-work_title">Sketch out your concept</h2>
					<p>At our 3D printing service, we specialize in turning your ideas into reality through expert 3D model design. Our team of skilled designers works closely with you to create detailed and accurate 3D models tailored to your specific needs.</p>
					<p>Whether you're an artist, engineer, or hobbyist, we transform your visions into physical form with precision and creativity. Our process includes an initial consultation to understand your concept, followed by concept sketching to visualize your idea. Using advanced software, our designers craft a digital 3D model, focusing on high-quality and accurate representation. We review and refine the model based on your feedback, ensuring it meets your expectations. Once approved, we proceed with printing using state-of-the-art 3D printers, and we may add finishing touches like painting or polishing. Choose us for our expertise, customization, innovation, and collaborative approach. Bring your ideas to life with our professional 3D model design service. Contact us today to get started on your project!</p>
				</div>
				<!-- Column -->
				<div class="column col-lg-6 col-md-12 col-sm-12">
					<div class="single-work_image">
						<img src="assets/images/images_zenz/images/designer_v1.jpg" alt="3D Printing Process" />
					</div>
				</div>
				<!-- Column -->
			</div>
		</div>
	</section>
	
	

	<!--Resin 3D Print-->

	<section class="single-work">
		<div class="auto-container">
			<div class="row clearfix">
				
				<!-- Column -->
				<div class="column col-lg-6 col-md-12 col-sm-12">
					<div class="single-work_image">
						<img src="assets/images/images_zenz/images/Resin 3D high quality.jpg" alt="" />
					</div>
				</div>
				<!-- Column -->
				<div class="column col-lg-6 col-md-12 col-sm-12">
					<h2 class="single-work_title">Resin 3D Printing</h2>
					<p>Resin 3D printing, also called vat photopolymerization, uses light to cure liquid resin into precise objects. The build platform moves layer by layer as the resin solidifies into the desired shape. Stereolithography (SLA) employs lasers for high-accuracy prints, making it ideal for detailed designs and large objects. Digital Light Processing (DLP) projects entire layers at once, speeding up the printing process but may slightly distort edges. Masked Stereolithography (MSLA) uses an LCD screen to create fast, uniform, and cost-effective prints. Resin printers are popular for producing intricate, smooth designs, especially for prototypes, models, and detailed parts across industries.</p>
				</div>
			</div>
		</div>
	</section>
	<!--End of Resin 3D Print-->


	<!--FDM 3D Print-->
	<section class="single-work">
		<div class="auto-container">
			<div class="row clearfix">
	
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
				<!-- Column -->
				<div class="column col-lg-6 col-md-12 col-sm-12">
					<div class="single-work_image">
						<img src="assets/images/images_zenz/images/3D printing with Screen v1.jpg" alt="" />
					</div>
				</div>
				<!-- Column -->
			</div>
		</div>
	</section>

	<!--Wood Printing-->
	<section class="single-work">
		<div class="auto-container">
			<div class="row clearfix">
	
				<!-- Column -->
				<div class="column col-lg-6 col-md-12 col-sm-12">
					<div class="single-work_image">
						<img src="assets/images/images_zenz/images/wood_3dprint.jpeg" alt="" />
					</div>
				</div>
				<!-- Column -->
				<div class="column col-lg-6 col-md-12 col-sm-12">
					<h2 class="single-work_title">Wood 3D Printing</h2>
					<p>
						Wood 3D printing uses a composite filament that combines wood particles with a polymer base, creating objects with a wood-like appearance and texture.
					</p>
					<p>
						Benefits include a natural look, the ability to be sanded and stained like real wood, and eco-friendly options. However, it may require special extruders, can cause higher wear on nozzles, and has slower print speeds.
					</p>
					<p>
						Wood filament is ideal for decorative items, architectural models, and custom furniture components.
					</p>
				</div>
			</div>
		</div>
	</section>
	
	<!--End of FDM Wood Print-->
	<!--End of FDM 3D Print-->

	<!--Rapid Prototyping-->
	<section class="single-work">
		<div class="auto-container">
			<div class="row clearfix">
				
				<div class="column col-lg-6 col-md-12 col-sm-12">
					<h2 class="single-work_title">Rapid Prototyping</h2>
					<p>
						Rapid prototyping is a quick, cost-effective way to create physical prototypes from a 3D model, helping designers test form, fit, and functionality early in product development. Using additive manufacturing like 3D printing, prototypes are built layer by layer, allowing for fast improvements based on feedback. It's affordable, flexible with materials like plastics and metals, and reduces testing costs. Rapid prototyping is commonly used in industries such as automotive, aerospace, electronics, and healthcare for faster development and custom products.</p>
				</div>
				<!-- Column -->
				<div class="column col-lg-6 col-md-12 col-sm-12">
					<div class="single-work_image">
						<img src="assets/images/images_zenz/images/Mechanical Industry v1.jpg" alt="Rapid Prototyping" />
					</div>
				</div>
				<!-- Column -->
			</div>
		</div>
	</section>
	<!--End of Rapid Prototyping-->

	<!--Metal 3D Printing-->
	<section class="single-work">
		<div class="auto-container">
			<div class="row clearfix">
				<!-- Column -->
				<div class="column col-lg-6 col-md-12 col-sm-12">
					<div class="single-work_image">
						<img src="assets/images/images_zenz/images/metal_3d_print_v1.jpg" alt="Metal 3D Printing" />
					</div>
				</div>
				<!-- Column -->
				<div class="column col-lg-6 col-md-12 col-sm-12">
					<h2 class="single-work_title">Metal 3D Printing</h2>
					<p>Metal 3D printing, also known as additive manufacturing, builds metal objects layer by layer using metal powders or filaments. This advanced technology allows for the creation of complex and high-strength metal parts.</p>
					<p>Metal 3D printing is favored for its precision, strength, and ability to produce parts with complex geometries that are difficult or impossible to achieve with traditional manufacturing methods. It is widely used in industries like aerospace, automotive, and medical for creating high-performance components, custom implants, and intricate tooling.</p>
				</div>

			</div>
		</div>
	</section>
	
	<!--End of Metal 3D Printing-->

<!--Gallery-->
<!-- Gallery Section Start  -->
<!-- Dynamic Gallery -->
<section class="gallery">
  <div class="auto-container">
    <div class="row clearfix">
      <?php 
      while ($row = mysqli_fetch_assoc($gal_cat_conn)) { 
        $imgSrc = 'admin/inc/service_gallery_imgs/' . htmlspecialchars($row['service_gal_img']);
        $imgAlt = htmlspecialchars($row['service_gal_name']);
      ?>
        <div class="column col-lg-4 col-md-6 col-sm-12">
          <div class="gallery-item">
            <img src="<?php echo $imgSrc; ?>" alt="<?php echo $imgAlt; ?>" />
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
</section>
<!-- End Gallery -->


<!--End of Gallery-->


	<!-- End Services -->
	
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