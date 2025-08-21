<?php 
session_start(); 
include('../dbconfig.php'); 

function isLoggedIn() {
    return isset($_SESSION['usr_id']); // Check if the session variable exists
}

// Function to check if item exists in wishlist
function isInWishlist($conn, $user_id, $model_id) {
    $query = "SELECT * FROM wishlist WHERE user_id = ? AND model_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $model_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_num_rows($result) > 0;
}

// Function to check if item exists in cart
function isInCart($conn, $user_id, $model_id) {
    $query = "SELECT * FROM cart WHERE user_id = ? AND model_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $model_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_num_rows($result) > 0;
}

// Handle adding to wishlist
if (isset($_GET['wishlist_id'])) {

    if (!isLoggedIn()) {
        $_SESSION['error'] = "Please login to add items to your wishlist";
        header('Location: ../login.php');
        exit();
    }
    
    $model_id = mysqli_real_escape_string($conn, $_GET['wishlist_id']);
    $user_id = $_SESSION['usr_id'];
    
    
    if (!isInWishlist($conn, $user_id,$model_id)) {
        $query = "INSERT INTO wishlist (user_id, model_id) VALUES (?,?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $model_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = "Item added to wishlist successfully";
        } else {
            $_SESSION['error'] = "Error adding item to wishlist";
        }
    } else {
        $_SESSION['error'] = "Item already in wishlist";
    }
    
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}

// Handle adding to cart
if (isset($_GET['cart_id'])) {
    if (!isLoggedIn()) {
        $_SESSION['error'] = "Please login to add items to your cart";
        header('Location: ../login.php');
        exit();
    }
    
    $model_id = mysqli_real_escape_string($conn, $_GET['cart_id']);
    $user_id = $_SESSION['usr_id'];
    
    if (!isInCart($conn, $user_id, $model_id)) {
        $query = "INSERT INTO cart (user_id, model_id) VALUES (?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $model_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = "Item added to cart successfully";
        } else {
            $_SESSION['error'] = "Error adding item to cart";
        }
    } else {
        $_SESSION['error'] = "Item already in cart";
    }
    
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}

// Fetch model details based on model_id in URL
$model_id = isset($_GET['model_id']) ? $_GET['model_id'] : '';

if ($model_id) {
    $sql_model_details = "SELECT * FROM 3d_models WHERE model_id = ?";
    $stmt = $conn->prepare($sql_model_details);
    $stmt->bind_param("i", $model_id);
    $stmt->execute();
    $model_result = $stmt->get_result();
    $model_details = $model_result->fetch_assoc();
    $stmt->close();
}
if (isLoggedIn())
{
    $user_id = $_SESSION['usr_id'];
    $sql_cart_count = "SELECT COUNT(*) AS number_of_rows FROM cart WHERE user_id = " . $user_id;
    $cart_count = mysqli_query($conn, $sql_cart_count);
}
?>
<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <!--favicon-->
    <link rel="icon" href="../assets/images/zenz_logo.png" type="image/png" />
    <link href="../assets/css/bootstrap.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <!--plugins-->
    <link href="assets/plugins/OwlCarousel/css/owl.carousel.min.css" rel="stylesheet" />
    <link href="assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
    <link href="assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
    <link href="assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
    <!-- loader-->
    <link href="assets/css/pace.min.css" rel="stylesheet" />
    <script src="assets/js/pace.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <title>ZENZ | Downloads</title>
    <style>
        img {
            display: inline-block;
            max-width: 100%; 
            height: auto;
        }
        .mb-0 {
            color:white;
        }
        .badge {
        padding-left: 9px;
        padding-right: 9px;
        -webkit-border-radius: 9px;
        -moz-border-radius: 9px;
        border-radius: 9px;
        }

        .label-warning[href],
        .badge-warning[href] {
        background-color: #c67605;
        }
        #lblCartCount {
            font-size: 12px;
            background: #ff0000;
            color: #fff;
            padding: 0 5px;
            vertical-align: top;
            margin-left: -10px; 
        }
        .py-3
        {
            margin-top:80px;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <?php include('header.php'); ?>
    
    <div class="page-wrapper">
        <div class="page-content">
        <section class="py-3 border-bottom d-none d-md-flex">
			<div class="container">
				<div class="page-breadcrumb d-flex align-items-center">
                    <h3 class="breadcrumb-title pe-3"><?php echo $model_details['model_name']; ?></h3>
					<div class="ms-auto d-flex align-items-center">
                        <div class="search-bar me-3">
                            <form method="GET" action="search.php">
                                <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" />
                                </div>
                            </form>
                        </div>
						
						<div class="wishlist-icon me-3">
							<a href="wishlist.php">
								<i class="bx bx-heart"></i> 
							</a>
						</div>
						

						<div class="cart-icon me-3">
							<a href="shop-cart.php">
								<i class="bx bx-cart"></i>
                                <span class='badge badge-warning' id='lblCartCount'> 
									<?php
										if (isset($_SESSION['usr_id'])) {
                                            if ($cart_count) {
                                                $row = mysqli_fetch_assoc($cart_count);
                                                echo $row['number_of_rows'];
                                            } else {
                                                echo '0';
                                            } 
                                        } else {
                                            echo '0';
                                        }
									?> 
								</span>
							</a>
						</div>

						<!-- Breadcrumb navigation -->
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="https://www.zenz3d.com/"><i class="bx bx-home-alt"></i> Home</a></li>
								<li class="breadcrumb-item"><a href="../downloads/">Downloads</a></li>
								<li class="breadcrumb-item active" aria-current="page"><?php echo $model_details['model_name']; ?></li>
							</ol>
						</nav>
					</div>
				</div>
                
			</div>
	</section>
            <!--end breadcrumb-->
            <!--start product detail-->
            <section class="py-4">
                <div class="container">
                    <div class="product-detail-card">
                        <div class="product-detail-body">
                            <div class="row g-0">
                                <div class="col-12 col-lg-5">
                                    <div class="image-zoom-section">
                                        <div class="product-gallery owl-carousel owl-theme border mb-3 p-3" data-slider-id="1">
                                            <div class="item">
                                                <img src="../admin/inc/model_imgs/<?php echo $model_details['model_img']; ?>" class="img-fluid" alt="">
                                            </div>
                                            <div class="item">
                                                <img src="../admin/inc/model_imgs/<?php echo $model_details['model_img_1']; ?>" class="img-fluid" alt="">
                                            </div>
                                            <div class="item">
                                                <img src="../admin/inc/model_imgs/<?php echo $model_details['model_img_2']; ?>" class="img-fluid" alt="">
                                            </div>
                                            <div class="item">
                                                <img src="../admin/inc/model_imgs/<?php echo $model_details['model_img_3']; ?>" class="img-fluid" alt="">
                                            </div>
                                        </div>
                                        <div class="owl-thumbs d-flex justify-content-center" data-slider-id="1">
                                            <button class="owl-thumb-item">
                                                <img src="../admin/inc/model_imgs/<?php echo $model_details['model_img']; ?>" alt="">
                                            </button>
                                            <button class="owl-thumb-item">
                                                <img src="../admin/inc/model_imgs/<?php echo $model_details['model_img_1']; ?>" alt="">
                                            </button>
                                            <button class="owl-thumb-item">
                                                <img src="../admin/inc/model_imgs/<?php echo $model_details['model_img_2']; ?>" alt="">
                                            </button>
                                            <button class="owl-thumb-item">
                                                <img src="../admin/inc/model_imgs/<?php echo $model_details['model_img_3']; ?>" alt="">
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-7">
                                    <div class="product-info-section p-3">
                                        <h3 class="mt-3 mt-lg-0 mb-0"><?php echo $model_details['model_name']; ?></h3>
                                        <div class="d-flex align-items-center mt-3 gap-2">
                                         <?php if ($model_details['is_discounted']) { ?>
                                                <h5 class="mb-0 text-decoration-line-through text-light-3">₹<?php echo $model_details['model_price']; ?></h5>
                                                <h4 class="mb-0">₹<?php echo $model_details['model_discount_price']; ?></h4>
                                            <?php } else { ?>
                                                <h4 class="mb-0">₹<?php echo $model_details['model_price']; ?></h4>
                                            <?php } ?>
                                        </div>
                                        <div class="mt-3">
                                            <h6>Description :</h6>
                                            <p class="mb-0"><?php echo $model_details['model_desc']; ?></p>
                                        </div>
                                        <dl class="row mt-3">
                                            <dt class="col-sm-3">Product ID</dt>
                                            <dd class="col-sm-9">#<?php echo $model_details['model_id']; ?></dd>
                                        </dl>
                                        <div class="d-flex gap-2 mt-3">
                                            <a href="product-details.php?cart_id=<?php echo $model_details['model_id']; ?>" class="btn btn-white btn-ecomm"><i class="bx bxs-cart-add"></i>Add to Cart</a>
                                            <a href="product-details.php?wishlist_id=<?php echo $model_details['model_id']; ?>" class="btn btn-light btn-ecomm"><i class="bx bx-heart"></i>Add to Wishlist</a>
                                        </div>
                                        <hr/>
                                        <?php
                                            // Get the current URL
                                            $current_url = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
                                            ?>

                                            <div class="product-sharing">
                                                <ul class="list-inline">
                                                    <li class="list-inline-item"><a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($current_url); ?>" target="_blank"><i class='bx bxl-facebook'></i></a></li>
                                                    <li class="list-inline-item"><a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode($current_url); ?>" target="_blank"><i class='bx bxl-linkedin'></i></a></li>
                                                    <li class="list-inline-item"><a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($current_url); ?>" target="_blank"><i class='bx bxl-twitter'></i></a></li>
                                                    <li class="list-inline-item"><a href="https://www.instagram.com/?url=<?php echo urlencode($current_url); ?>" target="_blank"><i class='bx bxl-instagram'></i></a></li>
                                                    <li class="list-inline-item"><a href="https://plus.google.com/share?url=<?php echo urlencode($current_url); ?>" target="_blank"><i class='bx bxl-google'></i></a></li>
                                                    <li class="list-inline-item"><a href="mailto:?subject=Check this out&body=<?php echo urlencode($current_url); ?>"><i class='bx bx-share-alt'></i></a></li>
                                                </ul>
                                            </div>
                                    </div>
                                </div>
                            </div>
                            <!--end row-->
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Footer -->
            <?php include('footer.php'); ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
<script src="assets/js/bootstrap.bundle.min.js"></script>
<!--plugins-->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="assets/plugins/OwlCarousel/js/owl.carousel.min.js"></script>
<script src="assets/plugins/OwlCarousel/js/owl.carousel2.thumbs.min.js"></script>
<script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<!--app JS-->
<script src="assets/js/app.js"></script>
<script src="assets/js/index.js"></script>


<script src="../assets/js/bootstrap.min.js"></script>
<script src="../assets/js/appear.js"></script>
<script src="../assets/js/wow.js"></script>
<script src="../assets/js/swiper.min.js"></script>
<script src="../assets/js/odometer.js"></script>
<script src="../assets/js/gsap.min.js"></script>
<script src="../assets/js/SplitText.min.js"></script>
<script src="../assets/js/ScrollTrigger.min.js"></script>
<script src="../assets/js/ScrollToPlugin.min.js"></script>
<script src="../assets/js/ScrollSmoother.min.js"></script>
<script src="../assets/js/script.js"></script>
<!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
<!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->

</body>
</html>
