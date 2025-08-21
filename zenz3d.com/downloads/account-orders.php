<?php
session_start();
include('../dbconfig.php');

if (!isset($_SESSION['usr_id'])) {
    header("Location: ../login.php");
    exit();
}

$ud_id = $_SESSION['usr_id'];

if (isset($_SESSION['usr_id'])) {
    $cart_count_query = "SELECT COUNT(*) AS number_of_rows FROM cart WHERE user_id = $ud_id";
    $cart_count_result = mysqli_query($conn, $cart_count_query);

    if ($cart_count_result) {
        $cart_count_row = mysqli_fetch_assoc($cart_count_result);
        $cart_count = $cart_count_row['number_of_rows'];
    }
}

$sql_orders='select * from purchases where user_id='.$ud_id;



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
    <title>ZENZ | Account</title>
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
											<?php echo $cart_count; ?>
										</span>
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
				<!--end breadcrumb-->
				<!--start shop cart-->
				<section class="py-4">
					<div class="container">
						<h3 class="d-none">Account</h3>
						<div class="card">
							<div class="card-body">
								<div class="row">
									<div class="col-lg-4">
										<div class="card shadow-none mb-3 mb-lg-0">
											<div class="card-body">
												<div class="list-group list-group-flush">	<a href="account-dashboard.php" class="list-group-item d-flex justify-content-cart align-items-center bg-transparent" style="color:white;">Dashboard <i class='bx bx-tachometer fs-5'></i></a>
													<a href="account-orders.php" class="list-group-item active d-flex justify-content-cart align-items-center" style="color:white;">Orders <i class='bx bx-cart-alt fs-5'></i></a>
													<a href="account-downloads.php" class="list-group-item d-flex justify-content-cart align-items-center bg-transparent" style="color:white;">Downloads <i class='bx bx-download fs-5'></i></a>
													<a href="account-addresses.php" class="list-group-item d-flex justify-content-cart align-items-center bg-transparent" style="color:white;">Addresses <i class='bx bx-home-smile fs-5'></i></a>
													<a href="#" class="list-group-item d-flex justify-content-cart align-items-center bg-transparent" style="color:white;">Payment Methods <i class='bx bx-credit-card fs-5'></i></a>
													<a href="account-user-details.php" class="list-group-item d-flex justify-content-cart align-items-center bg-transparent" style="color:white;">Account Details <i class='bx bx-user-circle fs-5'></i></a>
													<a href="../logout.php" class="list-group-item d-flex justify-content-cart align-items-center bg-transparent" style="color:white;">Logout <i class='bx bx-log-out fs-5'></i></a>
												</div>
											</div>
										</div>
									</div>
									<div class="col-lg-8">
										<div class="card shadow-none mb-0">
											<div class="card-body">
												<div class="table-responsive">
													<table class="table">
														<thead class="table-light">
															<tr>
																<th>Order</th>
																<th>Date</th>
																<th>Status</th>
																<th>Total</th>
															</tr>
														</thead>
														<tbody>
															<?php
															
															$result = mysqli_query($conn, $sql_orders);
															
															if ($result && mysqli_num_rows($result) > 0) {
																while ($row = mysqli_fetch_assoc($result)) {
																	$purchase_id = $row['purchase_id'];
																	$purchase_date = date('F j, Y', strtotime($row['purchase_date'])); 
																	$payment_status = $row['payment_status'];
																	$total_price = '₹' . number_format($row['total_price'], 2); 
															?>
																	<tr>
																		<td>#<?php echo $purchase_id; ?></td>
																		<td><?php echo $purchase_date; ?></td>
																		<td>
																			<?php 
																			if ($payment_status == 'completed') {
																				echo "<div class='badge rounded-pill bg-success w-100'>Completed</div>";
																			} elseif ($payment_status == 'failed') {
																				echo "<div class='badge rounded-pill bg-danger w-100'>Failed</div>";
																			} else {
																				echo "<div class='badge rounded-pill bg-warning w-100'>Pending</div>";
																			}
																			?>
																		</td>
																		<td><?php echo $total_price; ?></td>
																	</tr>
															<?php
																}
															} else {
																echo "<tr><td colspan='4'>No orders found</td></tr>";
															}
															?>
														</tbody>
													</table>
												</div>
											</div>
										</div>
									</div>
								</div>
								<!--end row-->
							</div>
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