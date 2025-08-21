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
    
    if (!isInWishlist($conn, $user_id, $model_id)) {
        $query = "INSERT INTO wishlist (user_id, model_id) VALUES (?, ?)";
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




$sql_all_models ="SELECT * FROM 3d_models ORDER BY model_id DESC";
$all_models = mysqli_query($conn, $sql_all_models);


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
        img 
        {
        display: inline-block;
        max-width: 100%; 
        height: auto;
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
    </style>
</head>
<body>
    <!-- Header -->
    <?php include('header.php'); ?>
	<!--wrapper-->
	<div class="wrapper">
		<!--start top header wrapper-->
		
		<!--end top header wrapper-->
		<!--start page wrapper -->
		<div class="page-wrapper">
			<div class="page-content">
				<!--start breadcrumb-->
				<section class="py-3 border-bottom d-none d-md-flex">
			<div class="container">
				<div class="page-breadcrumb d-flex align-items-center">
					<h3 class="breadcrumb-title pe-3">Downloads</h3>
					<div class="ms-auto d-flex align-items-center">
						<div class="search-bar me-3">
							<input type="text" class="form-control" placeholder="Search..." />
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
								<li class="breadcrumb-item active" aria-current="page">Downloads</li>
							</ol>
						</nav>
					</div>
				</div>
			</div>
	</section>
				<!--end breadcrumb-->
				<!--start shop area-->
				<section class="py-4">
					<div class="container">
						<div class="row">
							<div class="col-12 col-xl-12">
								<div class="product-wrapper">
									<div class="toolbox d-lg-flex align-items-center mb-3 gap-2 p-3 bg-dark-1">
										<div class="d-flex flex-wrap flex-grow-1 gap-1">

											<div class="">
												<select class="form-select rounded-0">
													<option selected="selected">Price</option>
													<option>$5 to $49</option>
													<option>$49 to $99</option>
													<option>$99 to $149</option>
													<option>$149 to $300</option>
													<option>$300 to $500</option>
													<option>Above $1000</option>
												</select>
											</div>
											<div class="d-flex align-items-center flex-nowrap">
												<select class="form-select rounded-0">
													<option value="menu_order" selected="selected">Default sorting</option>
													<option value="date">Sort by newness</option>
													<option value="price">Sort by price: low to high</option>
													<option value="price-desc">Sort by price: high to low</option>
												</select>
											</div>
											<!-- <div class="">
												<button type="button" class="btn btn-light rounded-0 text-uppercase">Search</button>
											</div> -->
										</div>
										<!-- <div class="d-flex flex-wrap">
											<div class="d-flex align-items-center flex-nowrap">
												<p class="mb-0 font-13 text-nowrap text-white">Show:</p>
												<select class="form-select ms-3 rounded-0">
													<option>9</option>
													<option>12</option>
													<option>16</option>
													<option>20</option>
													<option>50</option>
													<option>100</option>
												</select>
											</div>
										</div> -->
									</div>
                                
									<div class="product-grid">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4">
                <?php
                if ($all_models->num_rows > 0) {
                    while ($row = $all_models->fetch_assoc()) {
                        echo "<div class='col'>
                            <div class='card rounded-0 product-card'>
                                <div class='card-header bg-transparent border-bottom-0'>
                                    <div class='d-flex align-items-center justify-content-end gap-3'>
                                        <!-- Add to Wishlist Button -->
                                        <a href='index.php?wishlist_id=" . $row["model_id"] . "'>
                                            <div class='product-wishlist'><i class='bx bx-heart'></i></div>
                                        </a>
                                    </div>
                                </div>
                                <a href='product-details.php?model_id=" . $row["model_id"] . "'>
                                    <img src='../admin/inc/model_imgs/" . $row["model_img"] . "' class='card-img-top' alt='" . $row["model_name"] . "'>
                                </a>
                                <div class='card-body'>
                                    <div class='product-info'>
                                        <a href='javascript:;'>
                                            <h6 class='product-name mb-2' style='padding-left: 0px;'>" . $row["model_name"] . "</h6>
                                        </a>";

                                        // Check if the model has a discount
                                        if ($row["is_discounted"] == 1) {
                                            echo "<div class='d-flex align-items-center'>
                                                    <div class='mb-1 product-price'>
                                                        <span class='me-1 text-decoration-line-through'>₹ " . $row["model_price"] . "</span>
                                                        <span class='text-white fs-5'>₹ " . $row["model_discount_price"] . "</span>
                                                    </div>
                                                </div>";
                                        } else {
                                            echo "<div class='d-flex align-items-center'>
                                                    <div class='mb-1 product-price'>
                                                        <span class='text-white fs-5'>₹ " . $row["model_price"] . "</span>
                                                    </div>
                                                </div>";
                                        }

                                        echo "<div class='product-action mt-2'>
                                                <div class='d-grid gap-2'>
                                                    <!-- Add to Cart Button -->
                                                    <a href='index.php?cart_id=" . $row["model_id"] . "' class='btn btn-light btn-ecomm'>
                                                        <i class='bx bxs-cart-add'></i>Add to Cart
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>";
                    }
                } else {
                    echo "No products found.";
                }
                ?>
            </div>
            <!--end row-->
        </div>
									<hr>
									<!-- <nav class="d-flex justify-content-between" aria-label="Page navigation">
										<ul class="pagination">
											<li class="page-item"><a class="page-link" href="javascript:;"><i class='bx bx-chevron-left'></i> Prev</a>
											</li>
										</ul>
										<ul class="pagination">
											<li class="page-item active d-none d-sm-block" aria-current="page"><span class="page-link">1<span class="visually-hidden">(current)</span></span>
											</li>
											<li class="page-item d-none d-sm-block"><a class="page-link" href="javascript:;">2</a>
											</li>
											<li class="page-item d-none d-sm-block"><a class="page-link" href="javascript:;">3</a>
											</li>
											<li class="page-item d-none d-sm-block"><a class="page-link" href="javascript:;">4</a>
											</li>
											<li class="page-item d-none d-sm-block"><a class="page-link" href="javascript:;">5</a>
											</li>
										</ul>
										<ul class="pagination">
											<li class="page-item"><a class="page-link" href="javascript:;" aria-label="Next">Next <i class='bx bx-chevron-right'></i></a>
											</li>
										</ul>
									</nav> -->
								</div>
							</div>
						</div>
						<!--end row-->
					</div>
				</section>
				<!--end shop area-->
			</div>
		</div>
		<!--end page wrapper -->
		<!--start footer section-->
		<?php include('footer.php'); ?>
		<!--end footer section-->
		<!--start quick view product-->
		
		<!--Start Back To Top Button--> <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
		<!--End Back To Top Button-->
	</div>
	<!--end wrapper-->
	<!--start switcher-->
	
	<!--end switcher-->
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