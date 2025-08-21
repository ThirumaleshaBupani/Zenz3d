<?php 
session_start();
include('inc/dbconnection.php');

// if(!isset($_SESSION['user'])){
//     // Redirect to index page if session is not valid
//     header('Location:https://zenz3d.com/admin');
//     exit();  // Make sure to call exit after redirect to stop the script execution

// }

if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true)
 {

 }
 else
 {
   echo '<h2>Access Is Denied</h2>';
   echo '<h3>Login to continue</h3>';
   exit;
 }
// Helper function to handle image upload
function handleImageUpload($file, $target_dir, $existing_image = '') {
    if (empty($file['name'])) return $existing_image;

    $target = $target_dir . basename($file['name']);
    $type = strtolower(pathinfo($target, PATHINFO_EXTENSION));

    if (!in_array($type, ['jpg', 'jpeg', 'png', 'pneg'])) {
        throw new Exception("Please upload only jpeg, jpg, png, or pneg files");
    }

    if ($file['size'] > 50000000) {
        throw new Exception("Please upload images less than 500KB");
    }

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new Exception("Could not upload image");
    }

    return $file['name'];
}

// Handle form submission
if(isset($_POST['submit']) || isset($_POST['update'])) {
    try {
        $service_gal_name = $_POST['service_gal_name'];
        $service_gal_image = '';

        if(isset($_POST['update'])) {
            // Fetch existing image if updating
            $service_gal_id = $_REQUEST['edit_id'];
            $query = "SELECT service_gal_img FROM service_gal WHERE service_gal_id = $service_gal_id";
            $result = mysqli_query($conn, $query);
            $row = mysqli_fetch_assoc($result);
            $existing_image = $row['service_gal_img'];
        }

        // Handle image upload
        if (!empty($_FILES['service_gal_img']['name'])) {
            $service_gal_image = handleImageUpload($_FILES['service_gal_img'], 'inc/service_gallery_imgs/');
        } else if (isset($existing_image)) {
            $service_gal_image = $existing_image;
        }

        if(isset($_POST['submit'])) {
            $insert_query = "INSERT INTO service_gal (service_gal_name, service_gal_img) VALUES ('$service_gal_name', '$service_gal_image')";
            if(!mysqli_query($conn, $insert_query)) {
                throw new Exception("Database operation failed");
            }
        } else {
            $service_gal_id = $_REQUEST['edit_id'];
            $update_query = "UPDATE service_gal SET service_gal_name = '$service_gal_name', service_gal_img = '$service_gal_image' WHERE service_gal_id = $service_gal_id";
            if(!mysqli_query($conn, $update_query)) {
                throw new Exception("Database operation failed");
            }
        }

        header("location:insertview_service_gallery.php?ack=" . (isset($_POST['submit']) ? "1" : "2"));
        exit();

    } catch (Exception $e) {
        echo "<script>alert('" . $e->getMessage() . "');</script>";
    }
}

// Handle delete operation
if(!empty($_REQUEST['delete_id'])) {
    $delete_id = $_REQUEST['delete_id'];
    $delete_query = "DELETE FROM service_gal WHERE service_gal_id = $delete_id";
    if(mysqli_query($conn, $delete_query)) {
        header("location:insertview_service_gallery.php?ack=3");
        exit();
    } else {
        echo "<script>alert('Delete operation failed');</script>";
    }
}

// Fetch record for editing
$service_fetch = [];
if(!empty($_REQUEST['edit_id'])) {
    $edit_id = $_REQUEST['edit_id'];
    $query = "SELECT * FROM service_gal WHERE service_gal_id = $edit_id";
    $result = mysqli_query($conn, $query);
    $service_fetch = mysqli_fetch_assoc($result);
}
?>

<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->

    <!-- loader-->
    <link href="assets/css/pace.min.css" rel="stylesheet" />
    <script src="assets/js/pace.min.js"></script>

    <!--plugins-->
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

    <!--Theme Styles-->
    <link href="assets/css/dark-theme.css" rel="stylesheet" />
    <link href="assets/css/semi-dark.css" rel="stylesheet" />
    <link href="assets/css/header-colors.css" rel="stylesheet" />

    <?php include('inc/title.php'); ?>
</head>
<body>
    <!--start wrapper-->
    <div class="wrapper">
    <?php include('inc/header.php'); ?>
    <?php include('inc/sidebar.php'); ?>

    <!-- start page content wrapper-->
    <div class="page-content-wrapper">
    <!-- start page content-->
    <div class="page-content">

    <!--start breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Service Gallery</div>
        <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0 align-items-center">
            <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a></li>
            <li class="breadcrumb-item active" aria-current="page">Add Service Gallery</li>
            </ol>
        </nav>
        </div>
    </div>
    <!--end breadcrumb-->

    <div class="row">
        <div class="col-lg-8 mx-auto">
        <div class="card shadow-lg border-light rounded-3">
            <div class="card-header px-4 py-3 card-header bg-primary text-white text-center py-4">
            <h5 class="mb-0">Add Service Gallery Information</h5>
            </div>
            <div class="card-body p-4">
            <form id="eventForm" method="POST" action="" enctype="multipart/form-data">

                <div class="row mb-3">
                <label for="input35" class="col-sm-3 col-form-label">Service Gallery Name</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" id="service_gal_name" value="<?php if(!empty($_REQUEST['edit_id'])) echo $service_fetch['service_gal_name']; ?>" name="service_gal_name" placeholder="Enter Service Gallery Name" required>
                </div>
                </div>
                <!-- Event Image -->
                <div class="row mb-3">
                <label for="service_gal_img" class="col-sm-3 col-form-label">Image Uploads</label>
                <div class="col-sm-9">
                    <input type="file" class="form-control" id="service_gal_img" name="service_gal_img" accept="image/*">
                    <?php if(!empty($_REQUEST['edit_id'])): ?>
                    <img src="inc/service_gallery_imgs/<?php echo $service_fetch['service_gal_img']; ?>" alt="Service Gallery Image" width="100">
                    <?php endif; ?>
                </div>
                </div>
                
                <!-- Submit & Reset -->
                <div class="row">
                <label class="col-sm-3 col-form-label"></label>
                <div class="col-sm-9">
                    <div class="d-md-flex d-grid align-items-center gap-3">
                    <?php if(!empty($_REQUEST['edit_id'])): ?>
                        <button type="submit" name="update" class="btn btn-primary px-4">Update</button>
                    <?php else: ?>
                        <button type="submit" name="submit" class="btn btn-primary px-4">Submit</button>
                    <?php endif; ?>   
                    <button type="reset" class="btn btn-light px-4">Reset</button>
                    </div>
                </div>
                </div>

            </form>
            </div>
        </div>
        </div>

       <!--start breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Service Gallery</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0 align-items-center">
                <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a></li>
                <li class="breadcrumb-item active" aria-current="page">List</li>
            </ol>
        </nav>
    </div>
</div>
<!--end breadcrumb-->

<h6 class="mb-0 text-uppercase">Service Gallery List</h6>
<hr/>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="example2" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Service Gallery ID</th>
                        <th>Name</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php          
                $service_type_fetch = 'SELECT * FROM service_gal';
                $type_connection = mysqli_query($conn, $service_type_fetch);
                while($fetch_type = mysqli_fetch_assoc($type_connection)) {
                ?>
                    <tr>
                        <td><?php echo $fetch_type['service_gal_id']; ?></td>
                        <td><?php echo $fetch_type['service_gal_name']; ?></td>
                        <td><img src="inc/service_gallery_imgs/<?php echo $fetch_type['service_gal_img']; ?>" alt="Service Gallery Image" width="100"></td>
                        <td>
                            <a href='?edit_id=<?php echo $fetch_type['service_gal_id']; ?>' class='btn btn-info btn-sm'>Edit</a>
                            <a href='?delete_id=<?php echo $fetch_type['service_gal_id']; ?>' class='btn btn-danger btn-sm' onclick='return confirm("Are you sure you want to delete this?")'>Delete</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Back To Top Button-->
<a href="javaScript:;" class="back-to-top"><ion-icon name="arrow-up-outline"></ion-icon></a>
<!-- End Back To Top Button-->
<!--start footer-->
<?php include('inc/footer.php'); ?>
<!--end footer-->
</div>
</div>

<!-- JS Files-->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<!--plugins-->
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<script src="assets/plugins/validation/jquery.validate.min.js"></script>
<script src="assets/plugins/validation/validation-script.js"></script>
<script src="assets/plugins/datetimepicker/js/picker.date.js"></script>
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
<script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
<script src="assets/js/table-datatable.js"></script>
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<script src="assets/plugins/datetimepicker/js/legacy.js"></script>
<script src="assets/plugins/datetimepicker/js/picker.js"></script>
<script src="assets/plugins/datetimepicker/js/picker.time.js"></script>
<script src="assets/plugins/datetimepicker/js/picker.date.js"></script>
<script src="assets/plugins/bootstrap-material-datetimepicker/js/moment.min.js"></script>
<script src="assets/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.min.js"></script>
<script src="assets/js/form-date-time-pickes.js"></script>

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
if(!empty($_REQUEST['ack'])) {
    if($_REQUEST['ack']==1) {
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
            setTimeout(function(){window.location='insertview_service_gallery.php';},3000);
        });
        </script>
        <?php
    }
}

?>

<?php 
if(!empty($_REQUEST['ack'])) {
    if($_REQUEST['ack']==2) {
        ?>
        <script>
        $(document).ready(function(){
            swal.fire({
                title:'Success!',
                text:'Data Updated Successfully',
                icon:'success',
                confirmButton:'Okey'
            });
            //redirect after 3 seconds
            setTimeout(function(){window.location='insertview_service_gallery.php';},3000);
        });
        </script>
        <?php
    }
}

?>

<?php 
if(!empty($_REQUEST['ack'])) {
    if($_REQUEST['ack']==3) {
        ?>
        <script>
        $(document).ready(function(){
            swal.fire({
                title:'Success!',
                text:'Data Deleted Successfully',
                icon:'success',
                confirmButton:'Okey'
            });
            //redirect after 3 seconds
            setTimeout(function(){window.location='insertview_service_gallery.php';},3000);
        });
        </script>
        <?php
    }
}
?>
</body>
</html>
