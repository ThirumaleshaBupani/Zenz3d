<?php 
session_start();
include('dbconfig.php');
$sql = "SELECT * FROM blog order by blog_id desc";
$blog_conn = mysqli_query($conn, $sql);

// if ($blog_conn) {
//     echo "Connected and retrieved data";
// } else {
//     echo "Error: " . $sql . "<br>" . mysqli_error($conn);
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ZENZ3D | BLOG</title>
<!-- Stylesheets -->
<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900 & display=swap" rel="stylesheet">
<link rel="shortcut icon" href="assets/images/zenz_logo.png" type="image/x-icon">
<link rel="icon" href="assets/images/favicon.png" type="image/x-icon">
<!-- Responsive -->


<style>
    .share-btn {
        width: 100px;
        height: 50px;
        margin-left: 20px;
        background: linear-gradient(50deg, #12DAF7, #0456A5, #10208a);
        color: white;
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
<div class="page-wrapper">
    <!-- Main Header -->
    <?php include('header.php'); ?>
    <!-- Header Closed -->

    <!-- Page Title -->
    <section class="page-title">
        <div class="auto-container">
            <h1 class="page-title_heading">BLOG</h1>
        </div>
    </section>
    <!-- End Page Title -->

    <!-- Blog Section -->
    <?php
if (mysqli_num_rows($blog_conn) > 0) 
{
    while ($row = mysqli_fetch_assoc($blog_conn)) 
    {
        echo '<section class="blog-card" style="border: solid 1px white; margin-bottom:10px;">
                <div class="auto-container">
                    <div class="row clearfix">
                        <div class="column col-lg-6 col-md-12 col-sm-12">
                            <h2 class="blog-card_title">' . htmlspecialchars($row['blog_title']) . '</h2>
                            <p>' . htmlspecialchars($row['blog_date']) . '</p>
                            <p>' . htmlspecialchars($row['blog_desc']) . '</p>  
                            <p><a href="' . htmlspecialchars($row['blog_vid']) . '">' . htmlspecialchars($row['blog_vid']) . '</a><p>

                            <!-- Share Button -->
                            <button class="share-btn" onclick="shareBlog()"> <i class="fas fa-share"></i> Share </button>
                        </div>
                        <!-- Column -->
                        <div class="column col-lg-6 col-md-12 col-sm-12">
                            <div class="blog-card_image">
                                <img src="admin/inc/blog_img/' . htmlspecialchars($row['blog_img']) . '" alt="" />
                            </div>
                        </div>
                        <!-- Column -->
                    </div>
                </div>
        </section>';
    }
}
    else 
    {
        echo '<p>No blog posts available.</p>';
    }
    ?>
    <!-- End Blog Section -->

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
<script>
function shareBlog() {
    if (navigator.share) {
        navigator.share({
            title: document.title,
            url: window.location.href
        }).then(() => {
            console.log('Blog shared successfully');
        }).catch((error) => {
            console.error('Error sharing blog:', error);
        });
    } else {
        alert('Sharing is not supported in this browser.');
    }
}
</script>
<!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
<!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->

</body>
</html>
