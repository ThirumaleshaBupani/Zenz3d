<?php
session_start();
include('zenz3d.com/dbconfig.php');

// Fetch latest, trending, discounted, and all models from the database
$sql_latest = "SELECT * FROM 3d_models WHERE is_latest = 1 ORDER BY model_id DESC";
$sql_trending = "SELECT * FROM 3d_models WHERE is_trending = 1 ORDER BY model_id DESC";
$sql_discounted = "SELECT * FROM 3d_models WHERE is_discounted = 1 ORDER BY model_id DESC";
$sql_all_models = "SELECT * FROM 3d_models ORDER BY model_id DESC";

$latest_models = mysqli_query($conn, $sql_latest);
$trending_models = mysqli_query($conn, $sql_trending);
$discounted_models = mysqli_query($conn, $sql_discounted);
$all_models = mysqli_query($conn, $sql_all_models);

// Handle adding to wishlist
// if (isset($_GET['wishlist_id'])) {
//     $model_id = $_GET['wishlist_id'];
//     $user_id = $_SESSION['user_id'];
//     $query = "INSERT INTO wishlist (user_id, model_id) VALUES ('$user_id', '$model_id')";
//     mysqli_query($conn, $query);
//     header('Location: downloads.php');
// }

// // Handle adding to cart
// if (isset($_GET['cart_id'])) {
//     $model_id = $_GET['cart_id'];
//     $user_id = $_SESSION['user_id'];
//     $query = "INSERT INTO cart (user_id, model_id) VALUES ('$user_id', '$model_id')";
//     mysqli_query($conn, $query);
//     header('Location: downloads.php');
// }
?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!--favicon-->
    <link rel="icon" href="assets/images/favicon-32x32.png" type="image/png" />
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
</head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-2BNVVJD6H2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-2BNVVJD6H2');
</script>

<body>
    <!-- Header -->
    <?php include('zenz3d.com/header.php'); ?>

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
                <!--start Featured product-->
                <section class="py-4">
                    <div class="container">
                        <div class="d-flex align-items-center">
                            <h5 class="text-uppercase mb-0">FEATURED PRODUCTS</h5>
                            <a href="javascript:;" class="btn btn-light ms-auto rounded-0">More Products<i class='bx bx-chevron-right'></i></a>
                        </div>
                        <hr />
                        <div class="product-grid">
                            <!--start Latest Products-->
                            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4">
                                <h5 class="text-uppercase mb-0">LATEST PRODUCTS</h5>
                                <?php
                                if ($latest_models->num_rows > 0) {
                                    while ($row = $latest_models->fetch_assoc()) {
                                        echo "<div class='col'>
                                                <div class='card rounded-0 product-card'>
                                                    <div class='card-header bg-transparent border-bottom-0'>
                                                        <div class='d-flex align-items-center justify-content-end gap-3'>
                                                            <a href='javascript:;'>
                                                                <div class='product-compare'><span><i class='bx bx-git-compare'></i> Compare</span></div>
                                                            </a>
                                                            <a href='javascript:;'>
                                                                <div class='product-wishlist'><i class='bx bx-heart'></i></div>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <a href='product-details.php?model_id=" . $row["model_id"] . "'>
                                                        <img src='" . $row["model_img"] . "' class='card-img-top' alt='" . $row["model_name"] . "'>
                                                    </a>
                                                    <div class='card-body'>
                                                        <div class='product-info'>
                                                            <a href='javascript:;'>
                                                                <p class='product-catergory font-13 mb-1'>" . $row["model_tags"] . "</p>
                                                            </a>
                                                            <a href='javascript:;'>
                                                                <h6 class='product-name mb-2'>" . $row["model_name"] . "</h6>
                                                            </a>
                                                            <div class='d-flex align-items-center'>
                                                                <div class='mb-1 product-price'>
                                                                    <span class='me-1 text-decoration-line-through'>$" . $row["model_price"] . "</span>
                                                                    <span class='text-white fs-5'>$" . $row["model_discount_price"] . "</span>
                                                                </div>
                                                            </div>
                                                            <div class='product-action mt-2'>
                                                                <div class='d-grid gap-2'>
                                                                    <a href='javascript:;' class='btn btn-light btn-ecomm'><i class='bx bxs-cart-add'></i>Add to Cart</a>
                                                                    <a href='javascript:;' class='btn btn-link btn-ecomm' data-bs-toggle='modal' data-bs-target='#QuickViewProduct'><i class='bx bx-zoom-in'></i>Quick View</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>";
                                    }
                                } else {
                                    echo "No latest products found.";
                                }
                                ?>
                            </div>
                            <hr />
                            <!--end Latest Products-->
                            
                            <!--start Trending Products-->
                            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4">
                                <h5 class="text-uppercase mb-0">TRENDING PRODUCTS</h5>
                                <?php
                                if ($trending_models->num_rows > 0) {
                                    while ($row = $trending_models->fetch_assoc()) {
                                        echo "<div class='col'>
                                                <div class='card rounded-0 product-card'>
                                                    <div class='card-header bg-transparent border-bottom-0'>
                                                        <div class='d-flex align-items-center justify-content-end gap-3'>
                                                            <a href='javascript:;'>
                                                                <div class='product-compare'><span><i class='bx bx-git-compare'></i> Compare</span></div>
                                                            </a>
                                                            <a href='javascript:;'>
                                                                <div class='product-wishlist'><i class='bx bx-heart'></i></div>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <a href='product-details.php?model_id=" . $row["model_id"] . "'>
                                                        <img src='" . $row["model_img"] . "' class='card-img-top' alt='" . $row["model_name"] . "'>
                                                    </a>
                                                    <div class='card-body'>
                                                        <div class='product-info'>
                                                            <a href='javascript:;'>
                                                                <p class='product-catergory font-13 mb-1'>" . $row["model_tags"] . "</p>
                                                            </a>
                                                            <a href='javascript:;'>
                                                                <h6 class='product-name mb-2'>" . $row["model_name"] . "</h6>
                                                            </a>
                                                            <div class='d-flex align-items-center'>
                                                                <div class='mb-1 product-price'>
                                                                    <span class='me-1 text-decoration-line-through'>$" . $row["model_price"] . "</span>
                                                                    <span class='text-white fs-5'>$" . $row["model_discount_price"] . "</span>
                                                                </div>
                                                            </div>
                                                            <div class='product-action mt-2'>
                                                                <div class='d-grid gap-2'>
                                                                    <a href='javascript:;' class='btn btn-light btn-ecomm'><i class='bx bxs-cart-add'></i>Add to Cart</a>
                                                                    <a href='javascript:;' class='btn btn-link btn-ecomm' data-bs-toggle='modal' data-bs-target='#QuickViewProduct'><i class='bx bx-zoom-in'></i>Quick View</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>";
                                    }
                                } else {
                                    echo "<div class='col'>
                                    <div class='card rounded-0 product-card'>
                                        <div class='card-header bg-transparent border-bottom-0'>
                                            <div class='d-flex align-items-center justify-content-end gap-3'>
                                                <a href='javascript:;'>
                                                    <div class='product-compare'><span><i class='bx bx-git-compare'></i> Compare</span></div>
                                                </a>
                                                <a href='javascript:;'>
                                                    <div class='product-wishlist'><i class='bx bx-heart'></i></div>
                                                </a>
                                            </div>
                                        </div>
                                        <a href='product-details.php?model_id=" . $row["model_id"] . "'>
                                            <img src='" . $row["model_img"] . "' class='card-img-top' alt='" . $row["model_name"] . "'>
                                        </a>
                                        <div class='card-body'>
                                            <div class='product-info'>
                                                <a href='javascript:;'>
                                                    <p class='product-catergory font-13 mb-1'>" . $row["model_tags"] . "</p>
                                                </a>
                                                <a href='javascript:;'>
                                                    <h6 class='product-name mb-2'>" . $row["model_name"] . "</h6>
                                                </a>
                                                <div class='d-flex align-items-center'>
                                                    <div class='mb-1 product-price'>
                                                        <span class='me-1 text-decoration-line-through'>$" . $row["model_price"] . "</span>
                                                        <span class='text-white fs-5'>$" . $row["model_discount_price"] . "</span>
                                                    </div>
                                                </div>
                                                <div class='product-action mt-2'>
                                                    <div class='d-grid gap-2'>
                                                        <a href='javascript:;' class='btn btn-light btn-ecomm'><i class='bx bxs-cart-add'></i>Add to Cart</a>
                                                        <a href='javascript:;' class='btn btn-link btn-ecomm' data-bs-toggle='modal' data-bs-target='#QuickViewProduct'><i class='bx bx-zoom-in'></i>Quick View</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>";
                        }
                    } else {
                        echo "No trending products found.";
                    }
                    ?>
                </div>
                <hr />
                <!--end Trending Products-->
                
                <!--start Discounted Products-->
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4">
                    <h5 class="text-uppercase mb-0">DISCOUNTED PRODUCTS</h5>
                    <?php
                    if ($discounted_models->num_rows > 0) {
                        while ($row = $discounted_models->fetch_assoc()) {
                            echo "<div class='col'>
                                    <div class='card rounded-0 product-card'>
                                        <div class='card-header bg-transparent border-bottom-0'>
                                            <div class='d-flex align-items-center justify-content-end gap-3'>
                                                <a href='javascript:;'>
                                                    <div class='product-compare'><span><i class='bx bx-git-compare'></i> Compare</span></div>
                                                </a>
                                                <a href='javascript:;'>
                                                    <div class='product-wishlist'><i class='bx bx-heart'></i></div>
                                                </a>
                                            </div>
                                        </div>
                                        <a href='product-details.php?model_id=" . $row["model_id"] . "'>
                                            <img src='" . $row["model_img"] . "' class='card-img-top' alt='" . $row["model_name"] . "'>
                                        </a>
                                        <div class='card-body'>
                                            <div class='product-info'>
                                                <a href='javascript:;'>
                                                    <p class='product-catergory font-13 mb-1'>" . $row["model_tags"] . "</p>
                                                </a>
                                                <a href='javascript:;'>
                                                    <h6 class='product-name mb-2'>" . $row["model_name"] . "</h6>
                                                </a>
                                                <div class='d-flex align-items-center'>
                                                    <div class='mb-1 product-price'>
                                                        <span class='me-1 text-decoration-line-through'>$" . $row["model_price"] . "</span>
                                                        <span class='text-white fs-5'>$" . $row["model_discount_price"] . "</span>
                                                    </div>
                                                </div>
                                                <div class='product-action mt-2'>
                                                    <div class='d-grid gap-2'>
                                                        <a href='javascript:;' class='btn btn-light btn-ecomm'><i class='bx bxs-cart-add'></i>Add to Cart</a>
                                                        <a href='javascript:;' class='btn btn-link btn-ecomm' data-bs-toggle='modal' data-bs-target='#QuickViewProduct'><i class='bx bx-zoom-in'></i>Quick View</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>";
                        }
                    } else {
                        echo "No discounted products found.";
                    }
                    ?>
                </div>
                <hr />
                <!--end Discounted Products-->
                
                <!--start All Products-->
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4">
                    <h5 class="text-uppercase mb-0">ALL PRODUCTS</h5>
                    <?php
                    if ($all_models->num_rows > 0) {
                        while ($row = $all_models->fetch_assoc()) {
                            echo "<div class='col'>
                                    <div class='card rounded-0 product-card'>
                                        <div class='card-header bg-transparent border-bottom-0'>
                                            <div class='d-flex align-items-center justify-content-end gap-3'>
                                                <a href='javascript:;'>
                                                    <div class='product-compare'><span><i class='bx bx-git-compare'></i> Compare</span></div>
                                                </a>
                                                <a href='javascript:;'>
                                                    <div class='product-wishlist'><i class='bx bx-heart'></i></div>
                                                </a>
                                            </div>
                                        </div>
                                        <a href='product-details.php?model_id=" . $row["model_id"] . "'>
                                            <img src='" . $row["model_img"] . "' class='card-img-top' alt='" . $row["model_name"] . "'>
                                        </a>
                                        <div class='card-body'>
                                            <div class='product-info'>
                                                <a href='javascript:;'>
                                                    <p class='product-catergory font-13 mb-1'>" . $row["model_tags"] . "</p>
                                                </a>
                                                <a href='javascript:;'>
                                                    <h6 class='product-name mb-2'>" . $row["model_name"] . "</h6>
                                                </a>
                                                <div class='d-flex align-items-center'>
                                                    <div class='mb-1 product-price'>
                                                        <span class='me-1 text-decoration-line-through'>$" . $row["model_price"] . "</span>
                                                        <span class='text-white fs-5'>$" . $row["model_discount_price"] . "</span>
                                                    </div>
                                                </div>
                                                <div class='product-action mt-2'>
                                                    <div class='d-grid gap-2'>
                                                        <a href='javascript:;' class='btn btn-light btn-ecomm'><i class='bx bxs-cart-add'></i>Add to Cart</a>
                                                        <a href='javascript:;' class='btn btn-link btn-ecomm' data-bs-toggle='modal' data-bs-target='#QuickViewProduct'><i class='bx bx-zoom-in'></i>Quick View</a>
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
                    $conn->close();
                    ?>
                </div>
                <!--end All Products-->
            </div>
        </div>
    </section>
</div>
</div>
<!--end page wrapper -->
</div>
<!--end wrapper-->
</body>

</html>
