<?php
session_start();
include('../dbconfig.php');

if (!isset($_SESSION['usr_id'])) {
    header("Location: ../login.php");
    exit();
}

function handleFileUpload($file, $target_dir, $existing_file = '') {
    if (empty($file['name'])) return $existing_file;

    $target = $target_dir . basename($file['name']);
    $type = strtolower(pathinfo($target, PATHINFO_EXTENSION));

    if (!in_array($type, [ 'png', 'jpeg', 'jpg' ])) {
        throw new Exception("Please upload only 'png', 'jpeg', 'jpg' files");
    }

    if ($file['size'] > 5000000) { // 5MB limit
        throw new Exception("Please upload files less than 50MB");
    }

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new Exception("Could not upload file");
    }

    return $file['name'];
}

$ud_id = $_SESSION['usr_id'];

$sql_user_details = 'SELECT * FROM users WHERE user_id=' . $ud_id;
$user_details = mysqli_query($conn, $sql_user_details);
$fetch_user = mysqli_fetch_assoc($user_details);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle profile picture upload
    if (isset($_FILES['profile_picture'])) {
        $file = $_FILES['profile_picture'];
        $target_dir = "../admin/inc/profile_picture/";  // Correct folder path

        if (is_uploaded_file($file['tmp_name'])) {
            try {
                // Call handleFileUpload to upload the image
                $uploaded_file_name = handleFileUpload($file, $target_dir, $fetch_user['user_profile_picture']);
                
                if ($uploaded_file_name) {
                    // Update the database with the new profile picture
                    $update_sql = "UPDATE users SET user_profile_picture = '$uploaded_file_name' WHERE user_id = '$ud_id'";
                    if (mysqli_query($conn, $update_sql)) {
                        echo "<script>alert('Profile picture updated successfully.'); window.location.href='account-user-details.php';</script>";
                    } else {
                        echo "<script>alert('Error updating profile picture.');</script>";
                    }
                }
            } catch (Exception $e) {
                echo "<script>alert('" . $e->getMessage() . "');</script>";
            }
        }
    }

    // Handle account details update
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (password_verify($current_password, $fetch_user['user_pswd'])) {
        if (!empty($new_password) && $new_password === $confirm_password) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_sql = "UPDATE users SET user_first_name = '$first_name', user_last_name = '$last_name', user_email = '$email', user_pswd = '$hashed_password' WHERE user_id = '$ud_id'";
        } else {
            $update_sql = "UPDATE users SET user_first_name = '$first_name', user_last_name = '$last_name', user_email = '$email' WHERE user_id = '$ud_id'";
        }

        if (mysqli_query($conn, $update_sql)) {
            echo "<script>alert('Account details updated successfully.'); window.location.href='account-user-details.php';</script>";
        } else {
            echo "<script>alert('Error updating account.');</script>";
        }
    } else {
        echo "<script>alert('Current password is incorrect.');</script>";
    }
}

// Get cart count for user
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
    <title>ZENZ | Account</title>
    <style>
        /* Additional Styles for Password Visibility and Form */
        label::after {
            content: " ";
            position: relative;
            font-size: 18px;
            transform: none;
            transition: none;
        }

        label {
            padding: 0px 0px !important;
        }

        label:hover {
            background: none !important;
            color: rgb(224, 215, 215);
        }

        p {
            color: rgb(224, 215, 215);
        }

        .justify-content-cart {
            justify-content: space-between;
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
        .profile-img {
            border-radius: 50%;
            width: 25%;    
            aspect-ratio: 1;
        }

    </style>
</head>

<body class="bg-theme bg-theme1">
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
				<section class="py-3 border-bottom d-none d-md-flex" style="margin-top:80px;">
					<div class="container">
						<div class="page-breadcrumb d-flex align-items-center">
							<h3 class="breadcrumb-title pe-3">Account Downloads</h3>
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
                <section class="py-4">
                    <div class="container">
                        <h3 class="d-none">Account</h3>
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <?php include('sidebar.php'); ?>
                                    <div class="col-lg-8">
                                        <div class="card shadow-none mb-0">
                                            <div class="card-body">
                                                <form method="POST" class="row g-3" enctype="multipart/form-data">
                                                    <div class="col-md-10">
                                                        <label class="form-label">Profile Picture</label>
                                                        <div class="profile-picture-container position-relative">
                                                            <?php if (!empty($fetch_user['user_profile_picture'])): ?>
                                                                <img src="../admin/inc/profile_picture/<?php echo $fetch_user['user_profile_picture']; ?>" class="profile-img" alt="Profile Picture">
                                                            <?php else: ?>
                                                                <div class="upload-placeholder text-center">Upload your image</div>
                                                            <?php endif; ?>
                                                            <button type="button" class="btn btn-light btn-edit-profile"  data-bs-toggle="modal" data-bs-target="#editProfilePictureModal">
                                                                <i class="bx bx-pencil"></i> 
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">First Name</label>
                                                        <input type="text" class="form-control" name="first_name" value="<?php echo $fetch_user['user_first_name'] ?>" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Last Name</label>
                                                        <input type="text" class="form-control" name="last_name" value="<?php echo $fetch_user['user_last_name'] ?>" required>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">Display Name</label>
                                                        <input type="text" class="form-control" value="<?php echo $fetch_user['user_first_name'] ?>" readonly>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">Email address</label>
                                                        <input type="email" class="form-control" name="email" value="<?php echo $fetch_user['user_email'] ?>" required>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">Current Password</label>
                                                        <input type="password" class="form-control" name="current_password" required>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">New Password</label>
                                                        <input type="password" class="form-control" name="new_password">
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">Confirm New Password</label>
                                                        <input type="password" class="form-control" name="confirm_password">
                                                    </div>
                                                    <div class="col-12">
                                                        <button type="submit" class="btn btn-light btn-ecomm">Save Changes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Modal for editing profile picture -->
                <div class="modal fade" id="editProfilePictureModal" tabindex="-1" aria-labelledby="editProfilePictureModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editProfilePictureModalLabel">Edit Profile Picture</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label for="profile_picture" class="form-label">Upload New Profile Picture</label>
                                        <label for="profile_picture" class="form-label" style="color:red;">enter the current password inorder to change already updated profile picture</label>
                                        <input type="file" class="form-control" name="profile_picture" accept="image/*" required>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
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
