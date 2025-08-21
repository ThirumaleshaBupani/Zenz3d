<?php 
session_start(); 
include('../dbconfig.php'); 

function isLoggedIn() {
    return isset($_SESSION['usr_id']);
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

// Handle search logic
$search_term = '';
$models = [];

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_term = mysqli_real_escape_string($conn, $_GET['search']);
    $sql_search = "SELECT * FROM 3d_models WHERE model_name LIKE ? ORDER BY model_id DESC";
    $stmt = mysqli_prepare($conn, $sql_search);
    $search_query = "%" . $search_term . "%";
    mysqli_stmt_bind_param($stmt, "s", $search_query);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $models = mysqli_fetch_all($result, MYSQLI_ASSOC);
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
    <title>ZENZ | Search Results</title>
    <!-- Add other necessary CSS files -->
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
        .row>* {
        max-width: 250px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <?php include('header.php'); ?>

    <!-- Search Results -->
    <div class="container py-4">
        <h3 style="margin-top:80px;">Search Results for: <?php echo htmlspecialchars($search_term); ?></h3>

        <?php if (count($models) > 0): ?>
            <div class="row">
                <?php foreach ($models as $row): ?>
                    <div class="col">
                        <div class="card rounded-0 product-card">
                            <div class="card-header bg-transparent border-bottom-0">
                                <div class="d-flex align-items-center justify-content-end gap-3">
                                    <!-- Add to Wishlist Button -->
                                    <a href="search.php?wishlist_id=<?php echo $row['model_id']; ?>">
                                        <div class="product-wishlist"><i class="bx bx-heart"></i></div>
                                    </a>
                                </div>
                            </div>
                            <a href="product-details.php?model_id=<?php echo $row['model_id']; ?>">
                                <img src="../admin/inc/model_imgs/<?php echo $row['model_img']; ?>" class="card-img-top" alt="<?php echo $row['model_name']; ?>">
                            </a>
                            <div class="card-body">
                                <h6 class="product-name mb-2"><?php echo $row['model_name']; ?></h6>
                                <div class="product-price">
                                    <?php if ($row['is_discounted'] == 1): ?>
                                        <span class="me-1 text-decoration-line-through">₹ <?php echo $row['model_price']; ?></span>
                                        <span class="text-white fs-5">₹ <?php echo $row['model_discount_price']; ?></span>
                                    <?php else: ?>
                                        <span class="text-white fs-5">₹ <?php echo $row['model_price']; ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="product-action mt-2">
                                    <a href="search.php?cart_id=<?php echo $row['model_id']; ?>" class="btn btn-light btn-ecomm">
                                        <i class="bx bxs-cart-add"></i> Add to Cart
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>No products found for your search.</p>
        <?php endif; ?>
    </div>

    <!-- Footer -->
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

<script src="../assets/js/jquery.js"></script>
<script src="../assets/js/popper.min.js"></script>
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
