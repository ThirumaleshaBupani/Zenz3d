<?php
include('dbconfig.php');

if (isset($_GET['query'])) {
    $query = $_GET['query'];
    $sql_search = "SELECT * FROM 3d_models WHERE model_name LIKE '%$query%' OR model_desc LIKE '%$query%' ORDER BY model_id DESC";
    $search_results = mysqli_query($conn, $sql_search);
}
?>
<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ZENZ3D | Search Results</title>
<!-- Stylesheets -->
<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">
<link rel="icon" href="assets/images/favicon.png" type="image/x-icon">

<!-- Responsive -->

</head>
<body>
<div class="page-wrapper image-layer">    
    <!-- Main Header -->
    <?php include('header.php'); ?>
    <!-- End Main Header -->

    <section class="page-title"> 
        <div class="auto-container"> 
            <h1 class="page-title_heading">Search Results</h1> 
        </div> 
    </section> 
    <!-- End Page Title -->

    <section class="search-results">
        <div class="auto-container">
            <?php if (isset($search_results) && mysqli_num_rows($search_results) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($search_results)): ?>
                    <div class="model-card">
                        <div class="model-img">
                            <img src="<?php echo $row['model_img']; ?>" alt="<?php echo $row['model_name']; ?>">
                        </div>
                        <div class="model-name">
                            <h2><?php echo $row['model_name']; ?></h2>
                        </div>
                        <div class="model-desc">
                            <p><?php echo $row['model_desc']; ?></p>
                        </div>
                        <div class="model-price">
                            <?php if ($row['is_discounted']): ?>
                                <p class="discounted-price">₹<?php echo $row['model_discount_price']; ?></p>
                                <p class="original-price">₹<?php echo $row['model_price']; ?></p>
                            <?php else: ?>
                                <p class="price">₹<?php echo $row['model_price']; ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="model-actions">
                            <a href="downloads.php?wishlist_id=<?php echo $row['model_id']; ?>" class="add-to-wishlist">Add to Wishlist</a>
                            <a href="downloads.php?cart_id=<?php echo $row['model_id']; ?>" class="add-to-cart">Add to Cart</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No models found matching your query.</p>
            <?php endif; ?>
        </div>
    </section>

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
