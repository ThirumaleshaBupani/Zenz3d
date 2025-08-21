<?php 
session_start(); 
include('../dbconfig.php'); 


// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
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
    $user_id = $_SESSION['user_id'];
    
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
    $user_id = $_SESSION['user_id'];
    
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
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
    </style>
</head>

<body>
    <?php include('header.php'); ?>
    
    <!-- Display any error or success messages -->
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?php 
                echo $_SESSION['error']; 
                unset($_SESSION['error']);
            ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?php 
                echo $_SESSION['success']; 
                unset($_SESSION['success']);
            ?>
        </div>
    <?php endif; ?>

    <!-- Your existing sections, but with updated product cards -->
    <section class="py-4">
        <div class="container">
            <!-- Latest Products Section -->
            <div class="d-flex align-items-center">
                <h5 class="text-uppercase mb-0">Latest PRODUCTS</h5>
                <a href="javascript:;" class="btn btn-light ms-auto rounded-0">More Products<i class='bx bx-chevron-right'></i></a>
            </div>
            <hr />
            <div class="product-grid">
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4">
                    <?php
                    if ($new_arrivals_models->num_rows > 0) {
                        while ($row = $new_arrivals_models->fetch_assoc()) {
                            ?>
                            <div class='col'>
                                <div class='card rounded-0 product-card'>
                                    <div class='card-header bg-transparent border-bottom-0'>
                                        <div class='d-flex align-items-center justify-content-end gap-3'>
                                            <a href='index_fix.php?wishlist_id=<?php echo $row["model_id"]; ?>'>
                                                <div class='product-wishlist'><i class='bx bx-heart'></i></div>
                                            </a>
                                        </div>
                                    </div>
                                    <a href='product-details.php?model_id=<?php echo $row["model_id"]; ?>'>
                                        <img src='../admin/inc/model_imgs<?php echo $row["model_img"]; ?>' class='card-img-top' alt='<?php echo $row["model_name"]; ?>'>
                                    </a>
                                    <div class='card-body'>
                                        <div class='product-info'>
                                            <a href='javascript:;'>
                                                <h6 class='product-name mb-2'><?php echo $row["model_name"]; ?></h6>
                                            </a>
                                            <div class='d-flex align-items-center'>
                                                <div class='mb-1 product-price'>
                                                    <?php if ($row["is_discounted"] == 1): ?>
                                                        <span class='me-1 text-decoration-line-through'>$<?php echo $row["model_price"]; ?></span>
                                                        <span class='text-white fs-5'>$<?php echo $row["model_discount_price"]; ?></span>
                                                    <?php else: ?>
                                                        <span class='text-white fs-5'>$<?php echo $row["model_price"]; ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class='product-action mt-2'>
                                                <div class='d-grid gap-2'>
                                                    <a href='index_fix.php?cart_id=<?php echo $row["model_id"]; ?>' class='btn btn-light btn-ecomm'>
                                                        <i class='bx bxs-cart-add'></i>Add to Cart
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo "<p>No Latest products found.</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Repeat similar structure for Trending and Discounted products sections -->
    
    <?php include('footer.php'); ?>
</body>
</html>