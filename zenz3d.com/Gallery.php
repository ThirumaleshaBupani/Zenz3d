<?php
session_start();
include('dbconfig.php');

$sql_1 = "SELECT * FROM gallery_cat";
$gal_cat_conn = mysqli_query($conn, $sql_1);

// if ($gal_cat_conn) {
//     echo "Connected and retrieved data";
// } else {
//     echo "Error: " . $sql_1 . "<br>" . mysqli_error($conn);
// }
$currentPage = 'gallery'; 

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
<title>ZENZ3D | View Our 3D Printing Project Gallery</title>
<!-- Stylesheets -->
<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900 & display=swap" rel="stylesheet">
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
    <?php include('header.php'); ?>
    <!-- End Main Header -->

    <section class="page-title"> 
        <div class="auto-container"> 
            <h1 class="page-title_heading">Gallery</h1> 
        </div> 
    </section> 
    <!-- End Page Title -->

    <?php
    if (mysqli_num_rows($gal_cat_conn) > 0) {
        while ($gal_cat_row = mysqli_fetch_assoc($gal_cat_conn)) {
            $gal_cat_id = $gal_cat_row['gal_cat_id'];
            $gal_cat_name = $gal_cat_row['gal_cat_name'];

            echo '<div class="gallery-container auto-container">';
            echo '<div><h2>' . htmlspecialchars($gal_cat_name) . '</h2></div>';
            echo '<div class="row">';

            // Fetch gallery items for this category
            $sql_2 = "SELECT * FROM gallery WHERE gal_cat_id = $gal_cat_id";
            $gal_conn = mysqli_query($conn, $sql_2);

            if (mysqli_num_rows($gal_conn) > 0) {
                while ($gal_row = mysqli_fetch_assoc($gal_conn)) {
                    echo '<div class="col-lg-4 col-md-6 gallery-item">';
                    echo '<img src="admin/inc/gallery_imgs/' . htmlspecialchars($gal_row['gal_img']) . '" alt="' . htmlspecialchars($gal_row['gal_name']) . '">';
                    echo '</div>';
                }
            } else {
                echo '<p>No images available in this category.</p>';
            }

            echo '</div></div>';
        }
    } else {
        echo '<p>No gallery categories available.</p>';
    }
    ?>
    <!--faq-->
    <section class="page-title" style="background-image: url(assets/images/background/faq_v1.jpeg);">
            <div class="auto-container">
                <h2 style="text-align:center;color:white;">FAQ</h2>
            </div>
        </section>
    <section class="team-one">
            <div class="auto-container">
                <!-- Title Box -->
                <!-- <div class="title-box" style="text-align: center; ">
                    <h2>Have questions? Here you'll find the answers to few of the frequently asked questions.</h2>
                </div> -->
                <!-- Awards One -->
                    <div class="faq">
                        <!-- FAQ Items -->
                        <div class="faq-item">
                            <input type="checkbox" id="faq1">
                            <label class="faq1" for="faq1">What is 3D printing?</label>
                            <div class="faq-content">
                                3D printing is a process of creating three-dimensional objects by layering materials based on a digital
                                model. It is also known as additive manufacturing.
                            </div>
                        </div>
                    
                        <div class="faq-item">
                            <input type="checkbox" id="faq2">
                            <label class="faq1" for="faq2">What types of 3D printing technologies do you offer?</label>
                            <div class="faq-content">
                                We offer various 3D printing technologies, including Fused Deposition Modelling (FDM) and Stereolithography
                                (SLA). Each method has its own advantages depending on the material, finish, and application.
                            </div>
                        </div>
                    
                        <div class="faq-item">
                            <input type="checkbox" id="faq3">
                            <label class="faq1" for="faq3">What materials do you use for 3D printing?</label>
                            <div class="faq-content">
                                We offer a wide range of materials, such as PLA, ABS, PETG, resin, nylon, and more. The choice of material
                                depends on the application and the required properties of the final object.
                            </div>
                        </div>
                    
                        <div class="faq-item">
                            <input type="checkbox" id="faq4">
                            <label class="faq1" for="faq4">What file formats do I need to provide for 3D printing?</label>
                            <div class="faq-content">
                                The most common file format for 3D printing is STL (stereolithography), but we can also accept other formats
                                like OBJ and 3MF depending on the specific project.
                            </div>
                        </div>
                    
                        <div class="faq-item">
                            <input type="checkbox" id="faq5">
                            <label class="faq1" for="faq5">Can you print complex designs or custom objects?</label>
                            <div class="faq-content">
                                Yes, we specialize in custom 3D printing and can print highly detailed and complex designs, provided they
                                are within the capabilities of the selected technology.
                            </div>
                        </div>
                    
                        <div class="faq-item">
                            <input type="checkbox" id="faq6">
                            <label class="faq1" for="faq6">How long does it take to 3D print my object?</label>
                            <div class="faq-content">
                                The printing time depends on factors such as the complexity of the object, size, and material. Small items
                                can take a few hours, while larger, more detailed prints may take several days.
                            </div>
                        </div>
                    
                        <div class="faq-item">
                            <input type="checkbox" id="faq7">
                            <label class="faq1" for="faq7">What is the maximum size you can print?</label>
                            <div class="faq-content">
                                The maximum print size varies by the 3D printing technology and the printer used. For example, FDM printers
                                may have larger build volumes compared to SLA printers. Please contact us with your specifications for exact
                                details.
                            </div>
                        </div>
                    
                        <div class="faq-item">
                            <input type="checkbox" id="faq8">
                            <label class="faq1" for="faq8">What is the cost of 3D printing?</label>
                            <div class="faq-content">
                                The cost of 3D printing depends on the size, material, technology used, and the complexity of the design. We
                                offer free quotes based on your project requirements.
                            </div>
                        </div>
                    
                        <div class="faq-item">
                            <input type="checkbox" id="faq9">
                            <label class="faq1" for="faq9">Are your 3D prints durable and strong?</label>
                            <div class="faq-content">
                                Yes, depending on the material and printing technology used, we can produce prints that are highly durable
                                and suitable for functional use, prototyping, or aesthetic purposes.
                            </div>
                        </div>
                    
                        <div class="faq-item">
                            <input type="checkbox" id="faq10">
                            <label class="faq1" for="faq10">Is 3D printing suitable for industrial applications?</label>
                            <div class="faq-content">
                                Absolutely! 3D printing is widely used in industries such as automotive, aerospace, healthcare, and
                                manufacturing for prototyping, low-volume production, and even end-use parts.
                            </div>
                        </div>
                    
                        <div class="faq-item">
                            <input type="checkbox" id="faq11">
                            <label class="faq1" for="faq11">How do I place an order for 3D printing?</label>
                            <div class="faq-content">
                                You can contact us directly. We’ll provide a quote, discuss your requirements, and begin the printing
                                process once everything is confirmed.
                            </div>
                        </div>
                    
                        <div class="faq-item">
                            <input type="checkbox" id="faq12">
                            <label class="faq1" for="faq12">What is the post-processing involved with 3D printing?</label>
                            <div class="faq-content">
                                Post-processing may include cleaning, curing (for resin prints), support removal, sanding, painting, or
                                assembling parts, depending on the finish you require.
                            </div>
                        </div>
                    
                        <div class="faq-item">
                            <input type="checkbox" id="faq13">
                            <label class="faq1" for="faq13">How can I ensure my 3D print is successful?</label>
                            <div class="faq-content">
                                To ensure the best results, provide us with high-quality 3D models, confirm your material and technology
                                preferences, and discuss your project with our team for expert advice on design optimization.
                            </div>
                        </div>
                    </div>
                    <!-- End Awards One -->
            </div>
        </section>
    <!--End of FAQ-->

    <!-- Main Footer -->
    <?php include('footer.php'); ?>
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
