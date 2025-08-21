<?php
session_start();
include('../dbconfig.php');

if (!isset($_SESSION['usr_id'])) {
    header("Location: ../login.php");
    exit();
}

$ud_id = $_SESSION['usr_id'];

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
$sql_cart_count = "SELECT COUNT(*) AS number_of_rows FROM cart";
$cart_count = mysqli_query($conn, $sql_cart_count);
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
            max-width:100%;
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

<body class="bg-theme bg-theme1">	<b class="screen-overlay"></b>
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
										if ($cart_count) {
											$row = mysqli_fetch_assoc($cart_count);
											echo $row['number_of_rows'];
										} else {
											echo "Error: " . mysqli_error($conn);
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
									<div class="checkout-details">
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
													
													<a class="step-item active current" href="checkout-payment.php">
														<div class="step-progress"><span class="step-count">3</span>
														</div>
														<div class="step-label"><i class='bx bx-credit-card'></i>Payment</div>
													</a>
													<a class="step-item" href="checkout-review.php">
														<div class="step-progress"><span class="step-count">4</span>
														</div>
														<div class="step-label"><i class='bx bx-check-circle'></i>Review</div>
													</a>
												</div>
											</div>
										</div>
										<div class="card rounded-0 shadow-none">
											<div class="card-header border-bottom">
												<h2 class="h5 my-2">Choose Payment Method</h2>
											</div>
											<div class="card-body">
												<ul class="nav nav-pills mb-3 border p-3" role="tablist">
													<li class="nav-item" role="presentation">
														<a class="nav-link active rounded-0" data-bs-toggle="pill" href="#credit-card" role="tab" aria-selected="true">
															<div class="d-flex align-items-center">
																<div class="tab-icon"><i class='bx bx-credit-card font-18 me-1'></i>
																</div>
																<div class="tab-title">Credit Card</div>
															</div>
														</a>
													</li>
													<li class="nav-item" role="presentation">
														<a class="nav-link rounded-0" data-bs-toggle="pill" href="#paypal-payment" role="tab" aria-selected="false">
															<div class="d-flex align-items-center">
																<div class="tab-icon"><i class='bx bxl-paypal font-18 me-1'></i>
																</div>
																<div class="tab-title">Paypal</div>
															</div>
														</a>
													</li>
													<li class="nav-item" role="presentation">
														<a class="nav-link rounded-0" data-bs-toggle="pill" href="#net-banking" role="tab" aria-selected="false">
															<div class="d-flex align-items-center">
																<div class="tab-icon"><i class='bx bx-mobile font-18 me-1'></i>
																</div>
																<div class="tab-title">Net Banking</div>
															</div>
														</a>
													</li>
												</ul>
												<div class="tab-content" id="pills-tabContent">
													<div class="tab-pane fade show active" id="credit-card" role="tabpanel">
														<div class="p-3 border">
															<form>
																<div class="mb-3">
																	<label class="form-label">Card Owner</label>
																	<input type="text" class="form-control rounded-0" placeholder="Card Owner name">
																</div>
																<div class="mb-3">
																	<label class="form-label">Card number</label>
																	<div class="input-group">
																		<input type="text" class="form-control rounded-0" placeholder="Card number">	<span class="input-group-text rounded-0"><img src="assets/images/icons/mastercard.png" width="35" alt=""></span>
																		<span class="input-group-text rounded-0"><img src="assets/images/icons/visa.png" width="35" alt=""></span>
																		<span class="input-group-text rounded-0"><img src="assets/images/icons/american-express.png" width="35" alt=""></span>
																	</div>
																</div>
																<div class="row">
																	<div class="col-12 col-lg-8">
																		<div class="mb-3">
																			<label class="form-label">Expiration Date</label>
																			<div class="input-group">
																				<input type="text" class="form-control rounded-0" placeholder="MM">
																				<input type="text" class="form-control rounded-0" placeholder="YY">
																			</div>
																		</div>
																	</div>
																	<div class="col-12 col-lg-4">
																		<div class="mb-3">
																			<label class="form-label">CVV</label>
																			<input type="text" class="form-control rounded-0" placeholder="Three digit CCV number">
																		</div>
																	</div>
																</div>
																<div class="row">
																	<div class="col-md-12">
																		<div class="d-grid">	<a href="javascript:;" class="btn btn-white btn-ecomm rounded-0">Confirm Payment</a>
																		</div>
																	</div>
																</div>
															</form>
														</div>
													</div>
													<div class="tab-pane fade" id="paypal-payment" role="tabpanel">
														<div class="p-3 border">
															<div class="mb-3">
																<p>Select your Paypal Account type</p>
																<div class="form-check form-check-inline">
																	<input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1">
																	<label class="form-check-label" for="inlineRadio1">Domestic</label>
																</div>
																<div class="form-check form-check-inline">
																	<input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2">
																	<label class="form-check-label" for="inlineRadio2">International</label>
																</div>
															</div>
															<div class="mb-3">
																<div class="d-block">	<a href="javscript:;" class="btn btn-light rounded-0"><i class='bx bxl-paypal'></i>Login to my Paypal</a>
																</div>
															</div>
															<div class="mb-3">
																<p class="mb-0">Note: After clicking on the button, you will be directed to a secure gateway for payment. After completing the payment process, you will be redirected back to the website to view details of your order.</p>
															</div>
														</div>
													</div>
													<div class="tab-pane fade" id="net-banking" role="tabpanel">
														<div class="p-3 border">
															<div class="mb-3">
																<p>Select your Bank</p>
																<select class="form-select rounded-0" aria-label="Default select example">
																	<option selected>--Please Select Your Bank--</option>
																	<option value="1">Bank Name 1</option>
																	<option value="2">Bank Name 2</option>
																	<option value="3">Bank Name 3</option>
																</select>
															</div>
															<div class="mb-3">
																<div class="d-block"> <a href="javscript:;" class="btn btn-light rounded-0"><i class='bx bxl-paypal'></i>Login to my Paypal</a>
																</div>
															</div>
															<div class="mb-3">
																<p class="mb-0">Note: After clicking on the button, you will be directed to a secure gateway for payment. After completing the payment process, you will be redirected back to the website to view details of your order.</p>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="card rounded-0 shadow-none">
											<div class="card-body">
												<div class="row">
													<div class="col-md-6">
														<div class="d-grid">	<a href="checkout-details.php" class="btn btn-light btn-ecomm"><i class="bx bx-chevron-left"></i>Back to Shipping</a>
														</div>
													</div>
													<div class="col-md-6">
														<div class="d-grid">	<a href="checkout-review.php" class="btn btn-white btn-ecomm">Review Your Order<i class="bx bx-chevron-right"></i></a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<!-- Checkout Summary -->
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
                                                    <a href="checkout-details.php" class="btn btn-primary w-100">Complete Payment</a>
                                                </div>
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
		
		<!--Start Back To Top Button--> <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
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