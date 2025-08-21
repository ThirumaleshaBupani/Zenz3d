<?php
session_start();
include('inc/dbconnection.php');

if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
} else {
    echo '<h2>Access Is Denied</h2>';
    echo '<h3>Login to continue</h3>';
    exit;
}

function handleFileUpload($file, $target_dir, $existing_file = '') {
    if (empty($file['name'])) return $existing_file;

    $target = $target_dir . basename($file['name']);
    $type = strtolower(pathinfo($target, PATHINFO_EXTENSION));

    if (!in_array($type, ['stl', 'obj', 'zip', 'png', 'jpeg', 'jpg' , ''])) {
        throw new Exception("Please upload only STL, OBJ, or ZIP files");
    }

    if ($file['size'] > 50000000) { // 50MB limit
        throw new Exception("Please upload files less than 50MB");
    }

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new Exception("Could not upload file");
    }

    return $file['name'];
}

if (isset($_POST['submit']) || isset($_POST['update'])) {
    try {
        $model_name = $_POST['model_name'];
        $model_meta_tags = $_POST['meta_tags'];
        $model_meta_description = $_POST['meta_description'];
        $model_desc = $_POST['model_desc'];
        $model_price = $_POST['model_price'];
        $model_discount_price = $_POST['model_discount_price'];
        $is_latest = isset($_POST['is_latest']) ? 1 : 0;
        $is_trending = isset($_POST['is_trending']) ? 1 : 0;
        $is_discounted = isset($_POST['is_discounted']) ? 1 : 0;
        $model_image = '';
        $model_image_1 = '';
        $model_image_2 = '';
        $model_image_3 = '';
        $model_file = '';

        if (isset($_POST['update'])) {
            $model_id = $_REQUEST['edit_id'];
            $query = "SELECT model_img, model_img_1, model_img_2, model_img_3, model_file FROM 3d_models WHERE model_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $model_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            $existing_image = $row['model_img'];
            $existing_image_1 = $row['model_img_1'];
            $existing_image_2 = $row['model_img_2'];
            $existing_image_3 = $row['model_img_3'];
            $existing_file = $row['model_file'];
        }

        // Handle image uploads
        if (!empty($_FILES['model_img']['name'])) {
            $model_image = handleFileUpload($_FILES['model_img'], 'inc/model_imgs/', $existing_image ?? '');
        } else {
            $model_image = $existing_image ?? '';
        }

        if (!empty($_FILES['model_img_1']['name'])) {
            $model_image_1 = handleFileUpload($_FILES['model_img_1'], 'inc/model_imgs/', $existing_image_1 ?? '');
        } else {
            $model_image_1 = $existing_image_1 ?? '';
        }

        if (!empty($_FILES['model_img_2']['name'])) {
            $model_image_2 = handleFileUpload($_FILES['model_img_2'], 'inc/model_imgs/', $existing_image_2 ?? '');
        } else {
            $model_image_2 = $existing_image_2 ?? '';
        }

        if (!empty($_FILES['model_img_3']['name'])) {
            $model_image_3 = handleFileUpload($_FILES['model_img_3'], 'inc/model_imgs/', $existing_image_3 ?? '');
        } else {
            $model_image_3 = $existing_image_3 ?? '';
        }

        if (!empty($_FILES['model_file']['name'])) {
            $model_file = handleFileUpload($_FILES['model_file'], 'inc/model_files/', $existing_file ?? '');
        } else {
            $model_file = $existing_file ?? '';
        }


        if (isset($_POST['submit'])) {
         $insert_query = "INSERT INTO 3d_models (model_name, model_desc, model_price, model_discount_price, is_latest, is_trending, is_discounted, model_img, model_img_1, model_img_2, model_img_3, model_file, meta_tags, meta_description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
           
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("ssiiiiisssssss", $model_name, $model_desc, $model_price, $model_discount_price, $is_latest, $is_trending, $is_discounted, $model_image, $model_image_1, $model_image_2, $model_image_3, $model_file, $model_meta_tags, $model_meta_description);
            if (!$stmt->execute()) {
                throw new Exception("Database operation failed");
            }
        } else {
            $model_id = $_REQUEST['edit_id'];
            $update_query = "UPDATE 3d_models SET model_name = ?, model_desc = ?, model_price = ?, model_discount_price = ?, is_latest = ?, is_trending = ?, is_discounted = ?, model_img = ?, model_img_1 = ?, model_img_2 = ?, model_img_3 = ?, model_file = ?, meta_tags = ?, meta_description = ? WHERE model_id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("ssiiiiiissssssi", $model_name, $model_desc, $model_price, $model_discount_price, $is_latest, $is_trending, $is_discounted, $model_image, $model_image_1, $model_image_2, $model_image_3, $model_file, $model_meta_tags, $model_meta_description, $model_id);
            if (!$stmt->execute()) {
                throw new Exception("Database operation failed");
            }
        }

        header("location:insert_downloads.php?ack=" . (isset($_POST['submit']) ? "1" : "2"));
        exit();
    } catch (Exception $e) {
        echo "<script>alert('" . $e->getMessage() . "');</script>";
    }
}

if (!empty($_REQUEST['delete_id'])) {
    $delete_id = $_REQUEST['delete_id'];
    $delete_query = "DELETE FROM 3d_models WHERE model_id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        header("location:insert_downloads.php?ack=3");
        exit();
    } else {
        echo "<script>alert('Delete operation failed');</script>";
    }
}

$model_fetch = [];
if (!empty($_REQUEST['edit_id'])) {
    $edit_id = $_REQUEST['edit_id'];
    $query = "SELECT * FROM 3d_models WHERE model_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $model_fetch = $result->fetch_assoc();
}
?>



<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->

    <!-- Loader -->
    <link href="assets/css/pace.min.css" rel="stylesheet" />
    <script src="assets/js/pace.min.js"></script>

    <!-- Plugins -->
    <link href="assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
    <link href="assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
    <link href="assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="assets/plugins/datatable/css/dataTables.bootstrap5.min.css" rel="stylesheet" />

    <!-- CSS Files -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/bootstrap-extended.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">

    <!-- Theme Styles -->
    <link href="assets/css/dark-theme.css" rel="stylesheet" />
    <link href="assets/css/semi-dark.css" rel="stylesheet" />
    <link href="assets/css/header-colors.css" rel="stylesheet" />

    <?php include('inc/title.php'); ?>
</head>
<body>

<!-- start wrapper -->
<div class="wrapper">
    <?php 
    include('inc/header.php'); 
    include('inc/sidebar.php');
    ?>
    <!-- start page content wrapper -->
    <div class="page-content-wrapper">
        <!-- start page content -->
        <div class="page-content">

            <!-- start breadcrumb -->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">3D Models</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0 align-items-center">
                            <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add/Edit 3D Models</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!-- end breadcrumb -->

            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card shadow-lg border-light rounded-3">
                        <div class="card-header px-4 py-3 bg-primary text-white text-center py-4">
                            <h5 class="mb-0">Add/Edit 3D Models</h5>
                        </div>
                        <div class="card-body p-4">
                            <form id="modelForm" method="POST" action="" enctype="multipart/form-data">

                                <div class="row mb-3">
                                    <label for="model_name" class="col-sm-3 col-form-label">Model Name</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="model_name" name="model_name" value="<?php echo $model_fetch['model_name'] ?? ''; ?>" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="model_desc" class="col-sm-3 col-form-label">Model Description</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control" id="model_desc" name="model_desc" required><?php echo $model_fetch['model_desc'] ?? ''; ?></textarea>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label for="meta_tags" class="col-sm-3 col-form-label">Meta Tags</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="meta_tags" name="meta_tags" value="<?php echo $model_fetch['meta_tags'] ?? ''; ?>" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="meta_description" class="col-sm-3 col-form-label">Meta Description</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="meta_description" name="meta_description" value="<?php echo $model_fetch['meta_description'] ?? ''; ?>" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="model_price" class="col-sm-3 col-form-label">Model Price</label>
                                    <div class="col-sm-9">
                                        <input type="number" step="1" class="form-control" id="model_price" name="model_price" value="<?php echo $model_fetch['model_price'] ?? ''; ?>" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="model_discount_price" class="col-sm-3 col-form-label">Discounted Price</label>
                                    <div class="col-sm-9">
                                        <input type="number" step="0.01" class="form-control" id="model_discount_price" name="model_discount_price" value="<?php echo $model_fetch['model_discount_price'] ?? ''; ?>">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="is_latest" class="col-sm-3 col-form-label">Latest Model</label>
                                    <div class="col-sm-9">
                                        <input type="checkbox" id="is_latest" name="is_latest" <?php echo isset($model_fetch['is_latest']) && $model_fetch['is_latest'] ? 'checked' : ''; ?>>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="is_trending" class="col-sm-3 col-form-label">Trending Model</label>
                                    <div class="col-sm-9">
                                        <input type="checkbox" id="is_trending" name="is_trending" <?php echo isset($model_fetch['is_trending']) && $model_fetch['is_trending'] ? 'checked' : ''; ?>>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="is_discounted" class="col-sm-3 col-form-label">Discounted Model</label>
                                    <div class="col-sm-9">
                                        <input type="checkbox" id="is_discounted" name="is_discounted" <?php echo isset($model_fetch['is_discounted']) && $model_fetch['is_discounted'] ? 'checked' : ''; ?>>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="model_img" class="col-sm-3 col-form-label">Model Image</label>
                                    <div class="col-sm-9">
                                        <input type="file" class="form-control" id="model_img" name="model_img" accept="image/*">
                                        <?php if (!empty($model_fetch['model_img'])): ?>
                                            <img src="inc/model_imgs/<?php echo $model_fetch['model_img']; ?>" alt="Model Image" width="100">
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="model_img" class="col-sm-3 col-form-label">Model Image 1</label>
                                    <div class="col-sm-9">
                                        <input type="file" class="form-control" id="model_img_1" name="model_img_1" accept="image/*">
                                        <?php if (!empty($model_fetch['model_img_1'])): ?>
                                            <img src="inc/model_imgs/<?php echo $model_fetch['model_img_1']; ?>" alt="Model Image" width="100">
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="model_img" class="col-sm-3 col-form-label">Model Image 2</label>
                                    <div class="col-sm-9">
                                        <input type="file" class="form-control" id="model_img_2" name="model_img_2" accept="image/*">
                                        <?php if (!empty($model_fetch['model_img_2'])): ?>
                                            <img src="inc/model_imgs/<?php echo $model_fetch['model_img_2']; ?>" alt="Model Image" width="100">
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="model_img" class="col-sm-3 col-form-label">Model Image 3</label>
                                    <div class="col-sm-9">
                                        <input type="file" class="form-control" id="model_img_3" name="model_img_3" accept="image/*">
                                        <?php if (!empty($model_fetch['model_img_3'])): ?>
                                            <img src="inc/model_imgs/<?php echo $model_fetch['model_img_3']; ?>" alt="Model Image" width="100">
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="model_file" class="col-sm-3 col-form-label">Model File</label>
                                    <div class="col-sm-9">
                                        <input type="file" class="form-control" id="model_file" name="model_file" accept=".stl,.obj,.zip">
                                        <?php if (!empty($model_fetch['model_file'])): ?>
                                            <a href="inc/model_files/<?php echo $model_fetch['model_file']; ?>" target="_blank">Download Current File</a>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <?php if (!empty($_REQUEST['edit_id'])): ?>
                                        <button type="submit" name="update" class="btn btn-primary">Update Model</button>
                                    <?php else: ?>
                                        <button type="submit" name="submit" class="btn btn-primary">Add Model</button>
                                    <?php endif; ?>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <h6 class="mb-0 text-uppercase">3D Models List</h6>
            <hr/>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example2" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Model ID</th>
                                    <th>Model Name</th>
                                    <th>Category</th>
                                    <th>Image</th>
                                    <th>Image 1</th>
                                    <th>Image 2</th>
                                    <th>Image 3</th>
                                    <th>Meta Tags</th>
                                    <th>Meta description</th>
                                    <th>Price</th>
                                    <th>Discounted Price</th>
                                    <th>Model File</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php          
                                $model_fetch_query = 'SELECT model_id, model_name, model_img, model_img_1, model_img_2, model_img_3, meta_tags, meta_description, model_price, model_discount_price, model_file,
                                    CASE 
                                        WHEN is_latest THEN "Latest" 
                                        WHEN is_trending THEN "Trending" 
                                        WHEN is_discounted THEN "Discounted" 
                                    END AS category 
                                    FROM 3d_models';
                                $model_result = mysqli_query($conn, $model_fetch_query);
                                while ($row = mysqli_fetch_assoc($model_result)) {
                                ?>
                                    <tr>
                                        <td><?php echo $row['model_id']; ?></td>
                                        <td><?php echo $row['model_name']; ?></td>
                                        <td><?php echo $row['category']; ?></td>
                                        <td><img src="inc/model_imgs/<?php echo $row['model_img']; ?>" alt="Model Image" width="100"></td>
                                        <td><img src="inc/model_imgs/<?php echo $row['model_img_1']; ?>" alt="Model Image" width="100"></td>
                                        <td><img src="inc/model_imgs/<?php echo $row['model_img_2']; ?>" alt="Model Image" width="100"></td>
                                        <td><img src="inc/model_imgs/<?php echo $row['model_img_3']; ?>" alt="Model Image" width="100"></td>
                                        <td><?php echo $row['meta_tags']; ?></td>
                                        <td><?php echo $row['meta_description']; ?></td>
                                        <td><?php echo $row['model_price']; ?></td>
                                        <td><?php echo $row['model_discount_price']; ?></td>
                                        <td><?php echo $row['model_file']; ?></td>
                                        <td>
                                            <a href='?edit_id=<?php echo $row['model_id'];?>' class='btn btn-info btn-sm'>Edit</a>
                                            <a href='?delete_id=<?php echo $row['model_id'];?>' class='btn btn-danger btn-sm' onclick='return confirm("Are you sure you want to delete this?")'>Delete</a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Back To Top Button -->
            <a href="javascript:;" class="back-to-top"><ion-icon name="arrow-up-outline"></ion-icon></a>
            <!-- End Back To Top Button -->

            <!-- Start footer -->
            <?php include("inc/footer.php"); ?>
            <!-- End footer -->

        </div>
    </div>
    <!-- end page content wrapper -->
</div>
<!-- end wrapper -->

<!-- Start switcher -->
<div class="switcher-body">
    <button class="btn btn-primary btn-switcher shadow-sm" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasScrolling" aria-controls="offcanvasScrolling">
        <ion-icon name="color-palette-outline" class="me-0"></ion-icon>
    </button>
    <div class="offcanvas offcanvas-end shadow border-start-0 p-2" data-bs-scroll="true" data-bs-backdrop="false"
         tabindex="-1" id="offcanvasScrolling">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" id="offcanvasScrollingLabel">Theme Customizer</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <h6 class="mb-0">Theme Variation</h6>
            <hr>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="LightTheme" value="option1" checked>
                <label class="form-check-label" for="LightTheme">Light</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="DarkTheme" value="option2">
                <label class="form-check-label" for="DarkTheme">Dark</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="SemiDark" value="option3">
                <label class="form-check-label" for="SemiDark">Semi Dark</label>
            </div>
            <hr />
            <h6 class="mb-0">Header Colors</h6>
            <hr />
            <div class="header-colors-indicators">
                <div class="row row-cols-auto g-3">
                    <div class="col">
                        <div class="indicator headercolor1" id="headercolor1"></div>
                    </div>
                    <div class="col">
                        <div class="indicator headercolor2" id="headercolor2"></div>
                    </div>
                    <div class="col">
                        <div class="indicator headercolor3" id="headercolor3"></div>
                    </div>
                    <div class="col">
                        <div class="indicator headercolor4" id="headercolor4"></div>
                    </div>
                    <div class="col">
                        <div class="indicator headercolor5" id="headercolor5"></div>
                    </div>
                    <div class="col">
                        <div class="indicator headercolor6" id="headercolor6"></div>
                    </div>
                    <div class="col">
                        <div class="indicator headercolor7" id="headercolor7"></div>
                    </div>
                    <div class="col">
                        <div class="indicator headercolor8" id="headercolor8"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End switcher -->

<!-- JS Files-->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

<!-- Plugins -->
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<script src="assets/plugins/validation/jquery.validate.min.js"></script>
<script src="assets/plugins/validation/validation-script.js"></script>
<script src="assets/plugins/datetimepicker/js/picker.js"></script>
<script src="assets/plugins/datetimepicker/js/picker.time.js"></script>
<script src="assets/plugins/datetimepicker/js/picker.date.js"></script>
<script src="assets/plugins/bootstrap-material-datetimepicker/js/moment.min.js"></script>
<script src="assets/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.min.js"></script>



<!-- Main JS-->
<script src="assets/js/main.js"></script>


<script>
      // Example starter JavaScript for disabling form submissions if there are invalid fields
        (function () {
          'use strict'
    
          // Fetch all the forms we want to apply custom Bootstrap validation styles to
          var forms = document.querySelectorAll('.needs-validation')
    
          // Loop over them and prevent submission
          Array.prototype.slice.call(forms)
          .forEach(function (form) {
            form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
              event.preventDefault()
              event.stopPropagation()
            }
    
            form.classList.add('was-validated')
            }, false)
          })
        })()
</script>

<!-- Main JS-->
<script src="assets/js/main.js"></script>
	
<?php 
if(!empty($_REQUEST['ack']))
{
	if($_REQUEST['ack']==1)
	{
		?>
		<script>
		$(document).ready(function(){
			swal.fire({
				
			title:'Success!',
			text:'Data Registered or Submitted',
			icon:'success',
			confirmButton:'Okey'
			});
			//redirect after 3 seconds
		setTimeout(function(){window.location='insert_downloads.php';},3000);
			
		});
		</script>
		
		<?php
		
	}
}

?>

<?php 
if(!empty($_REQUEST['ack']))
{
	if($_REQUEST['ack']==2)
	{
		?>
		<script>
		$(document).ready(function(){
			swal.fire({
				
			title:'Success!',
			text:'Data Updated Succesfully',
			icon:'success',
			confirmButton:'Okey'
			});
			//redirect after 3 seconds
		setTimeout(function(){window.location='insert_downloads.php';},3000);
			
		});
		</script>
		
		<?php
		
	}
}

?>

<?php 
if(!empty($_REQUEST['ack']))
{
	if($_REQUEST['ack']==3)
	{
		?>
		<script>
		$(document).ready(function(){
			swal.fire({
				
			title:'Success!',
			text:'Data Deleted Succesfully',
			icon:'success',
			confirmButton:'Okey'
			});
			//redirect after 3 seconds
		setTimeout(function(){window.location='insert_downloads.php';},3000);
			
		});
		</script>
		
		<?php
		
	}
}

?>

</body>
</html>
