<?php
session_start();
include('../dbconfig.php');

// define("RECIPIENT_NAME", "ZENZ3D");
// define("RECIPIENT_EMAIL", "purchase@zenz3d.com");

if (!isset($_SESSION['usr_id'])) {
    header("Location: ../login.php");
    exit();
}

$ud_id = $_SESSION['usr_id'];
$ud_name = $_SESSION['usr_name'];
$ud_phno = $_SESSION['usr_phno'];
$ud_adrs = $_SESSION['usr_addr'];
function isLoggedIn() {
    return isset($_SESSION['usr_id']);
}

function isInCart($conn, $user_id, $model_id) {
    $query = "SELECT * FROM cart WHERE user_id = ? AND model_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $model_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_num_rows($result) > 0;
}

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

    header('Location: shop-cart.php');
    exit();
}

$sql_cart_models = "SELECT * FROM cart WHERE user_id = '$ud_id' ORDER BY added_date DESC";
$cart_models = mysqli_query($conn, $sql_cart_models);
if (!$cart_models) {
    die('Error executing query: ' . mysqli_error($conn));
}

$models_in_cart = [];
while ($row = mysqli_fetch_assoc($cart_models)) {
    $models_in_cart[] = $row['model_id'];
}

$model_details = [];
if (!empty($models_in_cart)) {
    $placeholders = implode(',', array_fill(0, count($models_in_cart), '?'));
    $sql_model_details = "SELECT * FROM 3d_models WHERE model_id IN ($placeholders)";
    $stmt = mysqli_prepare($conn, $sql_model_details);
    $types = str_repeat('i', count($models_in_cart));
    mysqli_stmt_bind_param($stmt, $types, ...$models_in_cart);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($model = mysqli_fetch_assoc($result)) {
        $model_details[] = $model;
    }
}


$subtotal = 0;
$tax_rate = 0.18; 
$discount = 0; 

foreach ($model_details as $model) {
    if ($model['is_discounted'] == 1) {
        $subtotal += $model['model_discount_price'];
    } else {
        $subtotal += $model['model_price'];
    }
}

$taxes = $subtotal * $tax_rate;
$total = $subtotal + $taxes  - $discount;

if (isset($_GET['action'])) {
    $model_id = $_GET['model_id'];
    $action = $_GET['action'];

    if ($action == 'remove') {
        $sql_remove = "DELETE FROM cart WHERE user_id = '$ud_id' AND model_id = '$model_id'";
        mysqli_query($conn, $sql_remove);
    }
    if ($action == 'wishlist') {
        
        $sql_check_wishlist = "SELECT * FROM wishlist WHERE user_id = '$ud_id' AND model_id = '$model_id'";
        $result_check = mysqli_query($conn, $sql_check_wishlist);

        if (mysqli_num_rows($result_check) == 0) {
            
            $sql_move_to_wishlist = "INSERT INTO wishlist (user_id, model_id) VALUES ('$ud_id', '$model_id')";
            if (mysqli_query($conn, $sql_move_to_wishlist)) {
                
                $sql_remove_from_cart = "DELETE FROM cart WHERE user_id = '$ud_id' AND model_id = '$model_id'";
                if (mysqli_query($conn, $sql_remove_from_cart)) {
                    $_SESSION['success'] = "Item moved to wishlist successfully";
                } else {
                    $_SESSION['error'] = "Error removing item from cart";
                }
            } else {
                $_SESSION['error'] = "Error adding item to wishlist";
            }
        } else {
            $_SESSION['error'] = "Item is already in your wishlist";
        }
    }
    header("Location: shop-cart.php");
    exit();

}
if (isset($_SESSION['usr_id'])) {
    $cart_count_query = "SELECT COUNT(*) AS number_of_rows FROM cart WHERE user_id = $ud_id";
    $cart_count_result = mysqli_query($conn, $cart_count_query);

    if ($cart_count_result) {
        $cart_count_row = mysqli_fetch_assoc($cart_count_result);
        $cart_count = $cart_count_row['number_of_rows'];
    }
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
    <title>ZENZ | Checkout</title>
    <style>
        label::after 
        {
        content: " ";
        position: relative;
        font-size: 18px;
        transform: none;
        transition: none;
        }
        label
        {
            padding:0px 0px !important;
        }
        label:hover
        {
            background:none !important;
            color:rgb(224, 215, 215);
        }
        p
        {
            color:rgb(224, 215, 215);
        }
        .justify-content-cart
        {
            justify-content:space-between;
        }
        img
        {
            max-width:100px;
            max-height:100px;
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
	<b class="screen-overlay"></b>
	<!--wrapper-->
	<div class="wrapper">
		<!--start top header wrapper-->
		<?php include('header.php'); ?>
		<!--end top header wrapper-->
		<!--start page wrapper -->
		<div class="page-wrapper">
			<div class="page-content">
				<!--start breadcrumb-->
				<section class="py-3 border-bottom d-none d-md-flex">
					<div class="container">
                        <div class="page-breadcrumb d-flex align-items-center">
                            <h3 class="breadcrumb-title pe-3">Checkout</h3>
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
                                            <?php echo $cart_count; ?>
                                        </span>
                                    </a>
                                </div>

                                <!-- Breadcrumb navigation -->
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0 p-0">
                                        <li class="breadcrumb-item"><a href="https://www.zenz3d.com/"><i class="bx bx-home-alt"></i> Home</a></li>
                                        <li class="breadcrumb-item"><a href="../downloads/">Downloads</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
				    </div>
			    </section>
				<!--end breadcrumb-->
				<!--start shop cart-->
				<section class="py-4">
					<div class="container">
						<div class="shop-cart">
							<div class="row">
								<div class="col-12 col-xl-8">
									<div class="checkout-review">
										<div class="card bg-transparent rounded-0 shadow-none">
											<div class="card-body">
												<div class="steps steps-light">
													<a class="step-item active" href="shop-cart.php">
														<div class="step-progress"><span class="step-count">1</span>
														</div>
														<div class="step-label"><i class='bx bx-cart'></i>Cart</div>
													</a>
													<a class="step-item active" href="checkout-details.php">
														<div class="step-progress"><span class="step-count">2</span>
														</div>
														<div class="step-label"><i class='bx bx-user-circle'></i>Details</div>
													</a>
													<!-- <a class="step-item active" href="checkout-payment.php">
														<div class="step-progress"><span class="step-count">3</span>
														</div>
														<div class="step-label"><i class='bx bx-credit-card'></i>Payment</div>
													</a> -->
													<a class="step-item active  current" href="checkout-review.php">
														<div class="step-progress"><span class="step-count">3</span>
														</div>
														<div class="step-label"><i class='bx bx-check-circle'></i>Review</div>
													</a>
												</div>
											</div>
										</div>
										<div class="card  rounded-0 shadow-none">
											<div class="card-body">
                                            <?php foreach ($model_details as $model): ?>
                                        <div class="row align-items-center g-3">
                                            <div class="col-12 col-lg-6">
                                                <div class="d-lg-flex align-items-center gap-2">
                                                    <div class="cart-img text-center text-lg-start">
                                                        <a href="product-details.php?model_id=<?php echo $model['model_id']; ?>">
                                                            <img src="../admin/inc/model_imgs/<?php echo htmlspecialchars($model['model_img'], ENT_QUOTES, 'UTF-8'); ?>" class="card-img-top" alt="...">
                                                        </a>
                                                    </div>
                                                    <div class="cart-detail text-center text-lg-start">
                                                        <a href="product-details.php?model_id=<?php echo $model['model_id']; ?>">
                                                            <h6 class="product-name mb-2"><?php echo htmlspecialchars($model['model_name'], ENT_QUOTES, 'UTF-8'); ?></h6>
                                                        </a>
                                                        <div class="d-flex align-items-center">
                                                            <?php if ($model['is_discounted'] == 1): ?>
                                                                <div class="mb-1 product-price">
                                                                    <span class="me-1 text-decoration-line-through">₹<?php echo $model['model_price']; ?></span>
                                                                    <span class="text-white fs-5">₹<?php echo $model['model_discount_price']; ?></span>
                                                                </div>
                                                            <?php else: ?>
                                                                <div class="mb-1 product-price">
                                                                    <span class="text-white fs-5">₹<?php echo $model['model_price']; ?></span>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-3">
                                                <div class="text-center">
                                                    <div class="d-flex gap-2 justify-content-center justify-content-lg-end">
                                                        <a href="shop-cart.php?action=remove&model_id=<?php echo $model['model_id']; ?>" class="btn btn-light rounded-0 btn-ecomm"><i class='bx bx-x-circle'></i> Remove from cart</a>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-3">
                                                <div class="text-center">
                                                <div class="d-flex gap-2 justify-content-center justify-content-lg-end">
                                                    <a href="shop-cart.php?action=wishlist&model_id=<?php echo $model['model_id']; ?>" class="btn btn-light rounded-0 btn-ecomm">
                                                        <i class='bx bx-heart'></i> Move to Wishlist
                                                    </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="my-4 border-top"></div>
                                        <?php endforeach; ?>
                                            </div>
										</div>
									</div>
                                    <div class="card rounded-0 shadow-none">
											<div class="card-body">
												<div class="row">
													<div class="col-md-6">
														<div class="shipping-aadress">
															<h5 class="mb-3">Billing to:</h5>
															<p class="mb-1"><span class="text-light">Customer:</span><?php echo $ud_name; ?></p>
															<p class="mb-1"><span class="text-light">Address:</span> <?php echo $ud_adrs; ?></p>
															<p class="mb-1"><span class="text-light">Phone:</span> <?php echo $ud_phno; ?></p>
														</div>
													</div>
													<!-- <div class="col-md-6">
														<div class="payment-mode">
															<h5 class="mb-3">Payment Mode:</h5>
															<img src="assets/images/icons/visa.png" width="150" class="p-2 border bg-light rounded" alt="">
														</div>
													</div> -->
												</div>
											</div>
										</div>
										<div class="card rounded-0 shadow-none">
											<div class="card-body">
												<div class="row">
													<div class="col-md-6">
														<div class="d-grid">	<a href="checkout-details.php" class="btn btn-light btn-ecomm"><i class="bx bx-chevron-left"></i>Back to Payment</a>
														</div>
													</div>
													<div class="col-md-6">
														<div class="d-grid">	<a href="checkout-confirmation.php" class="btn btn-white btn-ecomm">Complete Order<i class="bx bx-chevron-right"></i></a>
														</div>
													</div>
												</div>
											</div>
										</div>
								</div>
								<div class="col-12 col-xl-4">
									<div class="checkout-form p-3 bg-dark-1">
										<div class="card rounded-0 border bg-transparent shadow-none">
											<div class="card-body">
												<p class="fs-5 text-white">Estimate Shipping and Tax</p>
												<div class="my-3 border-top"></div>
												<div class="summary-info">
                                                    <p class="d-flex justify-content-cart mb-2" style="padding-left:0px;">
                                                        <span class="fs-6">Subtotal</span>
                                                        <span class="fs-6">₹<?php echo number_format($subtotal, 2); ?></span>
                                                    </p>
                                                    <p class="d-flex justify-content-cart mb-2" style="padding-left:0px;">
                                                        <span class="fs-6">Tax</span>
                                                        <span class="fs-6">₹<?php echo number_format($taxes, 2); ?></span>
                                                    </p>
                                                    <p class="d-flex justify-content-cart mb-2" style="padding-left:0px;">
                                                        <span class="fs-6">Discount</span>
                                                        <span class="fs-6">₹<?php echo number_format($discount, 2); ?></span>
                                                    </p>
                                                    <div class="my-2 border-top"></div>
                                                    <p class="d-flex justify-content-cart mb-0" style="padding-left:0px;">
                                                        <span class="fs-5">Total</span>
                                                        <span class="fs-5">₹<?php echo number_format($total, 2); ?></span>
                                                    </p>
                                                </div>
                                                <div class="text-center mt-3">
                                                    <a href="checkout-confirmation.php" class="btn btn-primary w-100">Proceed to Payment</a>
                                                </div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<!--end row-->
						</div>
					</div>
				</section>
				<!--end shop cart-->
			</div>
		</div>
		<!--end page wrapper -->
		<!--start footer section-->
		<?php include('footer.php'); ?>
		<!--end footer section-->
		<!--Start Back To Top Button--> 
        <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
		<!--End Back To Top Button-->
	</div>
	<!--end wrapper-->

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
</body>
</html>