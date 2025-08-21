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


// Fetch existing billing address if available
$billing_address = [];
$query = "SELECT * FROM billing_address WHERE user_id = $ud_id";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) > 0) {
    $billing_address = mysqli_fetch_assoc($result);
}

// Handle form submission to update billing address
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'];
    $billing_mail = $_POST['billing_mail'];
    $phone = $_POST['phone'];
    $company = $_POST['company'];
    $country = $_POST['country'];
    $zip = $_POST['zip'];
    $address_lane = $_POST['address_lane'];
    $address_city = $_POST['address_city'];

    if (!empty($billing_address)) {
        // Update existing address
        $update_query = "UPDATE billing_address SET 
            billing_name   =   '$first_name',
            billing_mail = '$billing_mail',
            streetaddress = '$address_lane', 
            city = '$address_city', 
            postalcode = '$zip', 
            country = '$country', 
            company = '$company' ,
            phonenumber = '$phone' ,
            WHERE user_id = '$ud_id'";
        mysqli_query($conn, $update_query);
    } else {
        // Insert new address
        $insert_query = "INSERT INTO billing_address (user_id,billing_name,billing_mail,streetaddress, city, postalcode, country, phonenumber) VALUES 
            ('$ud_id','$first_name','$billing_mail', '$address_lane', '$address_city','$zip', '$country', '$phone')";
        mysqli_query($conn, $insert_query);
    }
    // Redirect to payment page
    header('Location: checkout-review.php');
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
										<li class="breadcrumb-item active" aria-current="page">Account Downloads</li>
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
													<a class="step-item active current" href="checkout-details.php">
														<div class="step-progress"><span class="step-count">2</span>
														</div>
														<div class="step-label"><i class='bx bx-user-circle'></i>Details</div>
													</a>
													<!-- <a class="step-item" href="checkout-payment.php">
														<div class="step-progress"><span class="step-count">3</span>
														</div>
														<div class="step-label"><i class='bx bx-credit-card'></i>Payment</div>
													</a> -->
													<a class="step-item" href="checkout-review.php">
														<div class="step-progress"><span class="step-count">3</span>
														</div>
														<div class="step-label"><i class='bx bx-check-circle'></i>Review</div>
													</a>
												</div>
											</div>
										</div>
										<div class="card rounded-0">
                                            <div class="card-body">
                                                <div class="border p-3">
                                                    <h2 class="h5 mb-0">Billing Address</h2>
                                                    <div class="my-3 border-bottom"></div>
                                                    <div class="form-body">
                                                        <form class="row g-3" method="POST">
                                                            <div class="col-md-6">
                                                                <label class="form-label">Billing Name</label>
                                                                <input type="text" class="form-control rounded-0" name="first_name" value="<?php echo isset($billing_address['billing_name']) ? $billing_address['billing_name'] : ''; ?>" required>
                                                            </div>
                                                            <!-- <div class="col-md-6">
                                                                <label class="form-label">Last Name</label>
                                                                <input type="text" class="form-control rounded-0" name="last_name" value=">" required>
                                                            </div> -->
                                                            <div class="col-md-6">
                                                                <label class="form-label">E-mail id</label>
                                                                <input type="text" class="form-control rounded-0" name="billing_mail" value="<?php echo isset($billing_address['billing_mail']) ? $billing_address['billing_mail'] : ''; ?>" required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label">Phone Number</label>
                                                                <input type="text" class="form-control rounded-0" name="phone" value="<?php echo isset($billing_address['phonenumber']) ? $billing_address['phonenumber'] : ''; ?>" required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label">Purchase For</label>
                                                                <select class="form-select rounded-0" name="company" required>
                                                                    <option value="Self" <?php echo (isset($billing_address['Company']) && $billing_address['Company'] === 'Self') ? 'selected' : ''; ?>>Self</option>
                                                                    <option value="Establish" <?php echo (isset($billing_address['Company']) && $billing_address['Company'] === 'Establish') ? 'selected' : ''; ?>>Establish</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label">country</label>
                                                                <select class="form-select rounded-0" name="country" id="country" required>
                                                                    <option value="">Select country</option>
                                                                    <option value="India" <?php echo (isset($billing_address['country']) && $billing_address['country'] === 'India') ? 'selected' : ''; ?>>India</option>
                                                                    <option value="United states" <?php echo (isset($billing_address['country']) && $billing_address['country'] === 'United states') ? 'selected' : ''; ?>>United states</option>
                                                                    <option value="China" <?php echo (isset($billing_address['country']) && $billing_address['country'] === 'China') ? 'selected' : ''; ?>>China</option>
                                                                    <option value="Turkey" <?php echo (isset($billing_address['country']) && $billing_address['country'] === 'Turkey') ? 'selected' : ''; ?>>Turkey</option>
                                                                    <option value="United Kingdom" <?php echo (isset($billing_address['country']) && $billing_address['country'] === 'United Kingdom') ? 'selected' : ''; ?>>United Kingdom</option>
                                                                    <option value="Canada" <?php echo (isset($billing_address['country']) && $billing_address['country'] === 'Canada') ? 'selected' : ''; ?>>Canada</option>
                                                                    <option value="Australia" <?php echo (isset($billing_address['country']) && $billing_address['country'] === 'Australia') ? 'selected' : ''; ?>>Australia</option>
                                                                </select>
                                                            </div>
                                                            <!-- <div class="col-md-6">
                                                                <label class="form-label">state/Province</label>
                                                                <select class="form-select rounded-0" name="state" id="state">
                                                                    <option value="">Select country First</option>
                                                                    
                                                                </select>
                                                            </div>
                                                            <script>
                                                                $(document).ready(function() {
                                                                    var states = {
                                                                        "India": ["Andhra Pradesh", "Telangana", "Tamil Nadu", "Maharashtra"],
                                                                        "United states": ["California", "Texas", "New York", "Florida"],
                                                                        "China": ["Beijing", "Shanghai", "Guangdong"],
                                                                        "Turkey": ["Istanbul", "Ankara", "Izmir"],
                                                                        "United Kingdom": ["England", "Scotland", "Wales"],
                                                                        "Canada": ["Ontario", "Quebec", "British Columbia"],
                                                                        "Australia": ["New South Wales", "Victoria", "Queensland"]
                                                                    };

                                                                    $("#country").change(function() {
                                                                        var country = $(this).val();
                                                                        var stateOptions = states[country] || [];
                                                                        var stateSelect = $("#state");
                                                                        stateSelect.empty();
                                                                        stateSelect.append('<option value="">Select state/Province</option>');
                                                                        for (var i = 0; i < stateOptions.length; i++) {
                                                                            stateSelect.append('<option value="' + stateOptions[i] + '">' + stateOptions[i] + '</option>');
                                                                        }
                                                                    });
                                                                });
                                                            </script> -->
                                                            <div class="col-md-6">
                                                                <label class="form-label">Zip/Postal Code</label>
                                                                <input type="text" class="form-control rounded-0" name="zip" value="<?php echo isset($billing_address['postalcode']) ? $billing_address['postalcode'] : ''; ?>" required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label">Address</label>
                                                                <textarea class="form-control rounded-0" name="address_lane"  required><?php echo isset($billing_address['streetaddress']) ? $billing_address['streetaddress'] : ''; ?></textarea>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label">city</label>
                                                                <textarea class="form-control rounded-0" name="address_city" required><?php echo isset($billing_address['city']) ? $billing_address['city'] : ''; ?></textarea>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="d-grid">
                                                                    <a href="shop-cart.php" class="btn btn-light btn-ecomm"><i class='bx bx-chevron-left'></i>Back to Cart</a>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="d-grid">
                                                                    <button type="submit" class="btn btn-white btn-ecomm">Proceed to Checkout<i class='bx bx-chevron-right'></i></button>
                                                                </div>
                                                            </div>
                                                        </form>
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
                                                    <a href="checkout-details.php" class="btn btn-primary w-100">Proceed to Checkout</a>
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
