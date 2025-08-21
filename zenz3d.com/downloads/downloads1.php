<?php 
session_start(); 
include('../dbconfig.php'); 

// Check if user is logged in (You can define the isLoggedIn function properly)
if (!isset($_SESSION['usr_id'])) {
    // Redirect to login page if session is not set
    $_SESSION['error'] = "You need to login first.";
    header("Location: ../login.php");
    exit();
}

$ud_id = $_SESSION['usr_id']; // Using the correct session variable
echo $ud_id; // Just for debugging, remove it when you're done

// Function to check if user is logged in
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

// Fetch featured, discounted, and new arrivals models from the database 
$sql_trending = "SELECT * FROM 3d_models WHERE is_trending = 1 ORDER BY model_id DESC"; 
$sql_discounted = "SELECT * FROM 3d_models WHERE is_discounted = 1 ORDER BY model_id DESC"; 
$sql_new_arrivals = "SELECT * FROM 3d_models WHERE is_latest = 1 ORDER BY model_id DESC"; 
$sql_all_models ="SELECT * FROM 3d_models ORDER BY model_id DESC";

$trending_models = mysqli_query($conn, $sql_trending); 
$discounted_models = mysqli_query($conn, $sql_discounted); 
$new_arrivals_models = mysqli_query($conn, $sql_new_arrivals); 
$all_models = mysqli_query($conn, $sql_all_models);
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
    </style>
</head>
<body>
    <!-- Header -->
    <?php include('header.php'); ?>

    <!-- Page Title -->
    <section class="page-title">
        <div class="auto-container">
            <h1 class="page-title_heading">Downloads</h1>
        </div>
    </section>
    <!--wrapper-->
    <div class="wrapper">
        <!--start page wrapper -->
        <div class="page-wrapper">
            <div class="page-content">
            





            
            
            <!--start All Products-->
                <section class="py-4">
                    <div class="container">
                        <div class="d-flex align-items-center">
                            <h5 class="text-uppercase mb-0" style="padding-left: 0px;">All PRODUCTS</h5>
                            <a href="javascript:;" class="btn btn-light ms-auto rounded-0">More Products<i class='bx bx-chevron-right'></i></a>
                        </div>
                        <hr />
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
                                                        <a href='downloads1.php?wishlist_id=" . $row["model_id"] . "'>
                                                            <div class='product-wishlist'><i class='bx bx-heart'></i></div>
                                                        </a>
                                                    </div>
                                                </div>
                                                <a href='product-details.php?model_id=" . $row["model_id"] . "'>
                                                    <img src='../admin/inc/model_imgs" . $row["model_img"] . "' class='card-img-top' alt='" . $row["model_name"] . "'>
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
                                                                        <span class='me-1 text-decoration-line-through'>$" . $row["model_price"] . "</span>
                                                                        <span class='text-white fs-5'>$" . $row["model_discount_price"] . "</span>
                                                                    </div>
                                                                </div>";
                                                        } else {
                                                            echo "<div class='d-flex align-items-center'>
                                                                    <div class='mb-1 product-price'>
                                                                        <span class='text-white fs-5'>$" . $row["model_price"] . "</span>
                                                                    </div>
                                                                </div>";
                                                        }

                                                        echo "<div class='product-action mt-2'>
                                                                <div class='d-grid gap-2'>
                                                                    <!-- Add to Cart Button -->
                                                                    <a href='downloads1.php?cart_id=" . $row["model_id"] . "' class='btn btn-light btn-ecomm'>
                                                                        <i class='bx bxs-cart-add'></i>Add to Cart
                                                                    </a>
                                                                    <a href='javascript:;' class='btn btn-link btn-ecomm' data-bs-toggle='modal' data-bs-target='#QuickViewProduct'>
                                                                        <i class='bx bx-zoom-in'></i>Quick View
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
                    </div>
                </section>
                <hr />
                <!--end All Products-->
                <!-- Footer -->
                <?php include('footer.php'); ?>
            </div>
        </div>
        <!--end page wrapper -->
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
    <script src="assets/js/downloads1.js"></script>
</body>
</html>
