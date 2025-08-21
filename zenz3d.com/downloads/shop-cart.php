<?php
session_start();
include('../dbconfig.php');

if (!isset($_SESSION['usr_id'])) {
    header("Location: ../login.php");
    exit();
}

$ud_id = $_SESSION['usr_id'];
$ud_name =$_SESSION['usr_name'];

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
$sql_check_purchase="
                    SELECT 
                        p.purchase_id, p.user_id, p.payment_status,pi.model_id 
                    FROM 
                        purchases p 
                    JOIN 
                        purchase_items pi ON p.purchase_id = pi.purchase_id 
                    WHERE
                        p.user_id = $ud_id
                        and
                        p.payment_status='completed'";
$check_purchase=mysqli_query($conn,$sql_check_purchase);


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
    <title>ZENZ | Cart</title>
    <style>
        img {
            display: inline-block;
            max-width: 100px;
            max-height: 100px;
        }
        p {
            color: white;
        }
        .mb-2{
            padding:none !important;
        }
        .summary-info
        {
            background:#151313;
            padding:none !important;
        }
        .justify-content-cart
        {
            justify-content:space-between;
        }
        .bg-dark-1
        {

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

<body class="bg-theme bg-theme1">
    <b class="screen-overlay"></b>
    <div class="wrapper">
        <?php include('header.php'); ?>
        <div class="page-wrapper">
            <div class="page-content">
            <section class="py-3 border-bottom d-none d-md-flex" style="margin-top:80px;">
			<div class="container">
				<div class="page-breadcrumb d-flex align-items-center">
					<h3 class="breadcrumb-title pe-3">Shopping Cart</h3>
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
								<li class="breadcrumb-item active" aria-current="page">Cart</li>
							</ol>
						</nav>
					</div>
				</div>
			</div>
		</section> 
        <section class="py-4">
            <div class="container">
                <div class="shop-cart">
                    <div class="row">
                        <div class="col-12 col-xl-8">
                            <div class="shop-cart-list mb-3 p-3">
                                <?php
                                    $purchased_models = [];
                                    while ($row = mysqli_fetch_assoc($check_purchase)) {
                                        $purchased_models[] = $row['model_id'];
                                    }
                                    foreach ($model_details as $model): 
                                ?>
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
                                                            <span class="me-1 text-decoration-line-through">₹<?php echo number_format($model['model_price'], 2); ?></span>
                                                            <span class="text-white fs-5">₹<?php echo number_format($model['model_discount_price'], 2); ?></span>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="mb-1 product-price">
                                                            <span class="text-white fs-5">₹<?php echo number_format($model['model_price'], 2); ?></span>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        <div class="text-center">
                                            <div class="d-flex gap-2 justify-content-center justify-content-lg-end">
                                                <!-- Disable the 'Remove from Cart' button if the model is already purchased -->
                                                <?php if (in_array($model['model_id'], $purchased_models)): ?>
                                                    <a href="shop-cart.php?action=remove&model_id=<?php echo $model['model_id']; ?>" class="btn btn-light rounded-0 btn-ecomm"style="background-color:red;">
                                                        <i class='bx bx-x-circle'></i> Already Purchased Remove from Cart
                                                    </a>
                                                <?php else: ?>
                                                    <a href="shop-cart.php?action=remove&model_id=<?php echo $model['model_id']; ?>" class="btn btn-light rounded-0 btn-ecomm">
                                                        <i class='bx bx-x-circle'></i> Remove from Cart
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        <div class="text-center">
                                            <div class="d-flex gap-2 justify-content-center justify-content-lg-end">
                                                <?php if (in_array($model['model_id'], $purchased_models)): ?>
                                                    <a href="shop-cart.php?action=remove&model_id=<?php echo $model['model_id']; ?>" class="btn btn-light rounded-0 btn-ecomm"style="background-color:red;">
                                                        <i class='bx bx-x-circle'></i> Already Purchased Remove from Cart
                                                    </a>
                                                <?php else: ?>
                                                    <a href="shop-cart.php?action=wishlist&model_id=<?php echo $model['model_id']; ?>" class="btn btn-light rounded-0 btn-ecomm">
                                                        <i class='bx bx-heart'></i> Move to Wishlist
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="my-4 border-top"></div>
                                <?php endforeach; ?>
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
                </div>
            </div>
        </section>


            </div>
        </div>
    </div>
    <?php include('footer.php'); ?>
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
