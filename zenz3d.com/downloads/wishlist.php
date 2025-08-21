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

    // Check if the item is already in the cart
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

    // Instead of redirecting to the HTTP_REFERER, let's redirect to the wishlist page.
    header('Location: wishlist.php');
    exit();
}

// Fetch models for the wishlist page
$sql_all_models = "SELECT * FROM 3d_models ORDER BY model_id DESC";
$all_models = mysqli_query($conn, $sql_all_models);
if (!$all_models) {
    die('Error executing query: ' . mysqli_error($conn));
}

$sql_wishlist_models = "SELECT * FROM wishlist WHERE user_id = '$ud_id' ORDER BY added_date DESC";
$wishlist_models = mysqli_query($conn, $sql_wishlist_models);
if (!$wishlist_models) {
    die('Error executing query: ' . mysqli_error($conn));
}

if (isset($_GET['action'])) {
    $model_id = $_GET['model_id'];
    $action = $_GET['action'];
    if ($action == 'add') {
        $sql_add = "INSERT INTO wishlist (user_id, model_id, added_date) VALUES ('$ud_id', '$model_id', NOW())";
        mysqli_query($conn, $sql_add);
    } elseif ($action == 'remove') {
        $sql_remove = "DELETE FROM wishlist WHERE user_id = '$ud_id' AND model_id = '$model_id'";
        mysqli_query($conn, $sql_remove);
    }
    header("Location: wishlist.php");
    exit();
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
    <link rel="icon" href="../assets/images/zenz_logo.png" type="image/png" />
    <link href="../assets/css/bootstrap.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="assets/plugins/OwlCarousel/css/owl.carousel.min.css" rel="stylesheet" />
    <link href="assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
    <link href="assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
    <link href="assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
    <link href="assets/css/pace.min.css" rel="stylesheet" />
    <script src="assets/js/pace.min.js"></script>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <title>ZENZ | Wishlist</title>
    <style>
        img {
            display: inline-block;
            max-width: 100%;
            height: auto;
        }

        body {
            background-color: #252525;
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
					<h3 class="breadcrumb-title pe-3">Wishlist</h3>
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

						<div class="account-icon me-3">
							<a href="/account">
								<i class="bx bx-user"></i>
							</a>
						</div>

						<!-- Breadcrumb navigation -->
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="https://www.zenz3d.com/"><i class="bx bx-home-alt"></i> Home</a></li>
								<li class="breadcrumb-item"><a href="../downloads/">Downloads</a></li>
								<li class="breadcrumb-item active" aria-current="page">Wishlist</li>
							</ol>
						</nav>
					</div>
				</div>
			</div>
		</section>
    <section class="py-4">
        <div class="container">
            <div class="product-grid">
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-3">
                    <?php while ($model = mysqli_fetch_assoc($wishlist_models)) {
                        $model_id = $model['model_id'];
                        $sql_model = "SELECT * FROM 3d_models WHERE model_id = '$model_id'";
                        $result_model = mysqli_query($conn, $sql_model);
                        $model_details = mysqli_fetch_assoc($result_model);
                    ?>
                        <div class="col">
                            <div class="card rounded-0 product-card">
                                <a href="product-details.php?model_id=<?php echo $model_details['model_id']; ?>">
                                    <img src="../admin/inc/model_imgs/<?php echo htmlspecialchars($model_details['model_img'], ENT_QUOTES, 'UTF-8'); ?>" class="card-img-top" alt="...">
                                </a>
                                <div class="card-body">
                                    <div class="product-info">
                                        <a href="product-details.php?model_id=<?php echo $model_details['model_id']; ?>">
                                            <h6 class="product-name mb-2"><?php echo htmlspecialchars($model_details['model_name'], ENT_QUOTES, 'UTF-8'); ?></h6>
                                        </a>
                                        <div class="d-flex align-items-center">
                                            <?php
                                            if ($model_details["is_discounted"] == 1) {
                                                echo "<div class='mb-1 product-price'>
                                                        <span class='me-1 text-decoration-line-through'>₹" . $model_details["model_price"] . "</span>
                                                        <span class='text-white fs-5'>₹" . $model_details["model_discount_price"] . "</span>
                                                      </div>";
                                            } else {
                                                echo "<div class='mb-1 product-price'>
                                                        <span class='text-white fs-5'>₹" . $model_details["model_price"] . "</span>
                                                      </div>";
                                            }
                                            ?>
                                        </div>
                                        <div class="product-action mt-2">
                                            <div class="d-grid gap-2">
                                                <a href="wishlist.php?action=remove&model_id=<?php echo $model_details['model_id']; ?>" class="btn btn-light btn-ecomm">
													<i class="fa fa-times-circle" aria-hidden="true"></i>Remove From List
                                                </a>
                                                <a href='wishlist.php?cart_id=<?php echo $model_details["model_id"]; ?>' class='btn btn-light btn-ecomm'>
                                                    <i class='bx bxs-cart-add'></i> Add to Cart
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
    </div>
        </div>

        <?php include('footer.php'); ?>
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