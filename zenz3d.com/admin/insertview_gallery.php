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
        $producttype = $_POST['producttype'];
        $img_name = $_POST['imgName'];
        $product_image = '';

        if(isset($_POST['update'])) {
            // Fetch existing image if updating
            $product_id = $_REQUEST['edit_id'];
            $query = "SELECT gal_img FROM gallery WHERE gal_id = $product_id";
            $result = mysqli_query($conn, $query);
            $row = mysqli_fetch_assoc($result);
            $existing_image = $row['gal_img'];
        }

        // Handle image upload
        if (!empty($_FILES['productimg']['name'])) {
            $product_image = handleImageUpload($_FILES['productimg'], 'inc/gallery_imgs/');
        } else if (isset($existing_image)) {
            $product_image = $existing_image;
        }

        if(isset($_POST['submit'])) {
            $insert_query = "INSERT INTO gallery (gal_cat_id, gal_name, gal_img) VALUES ('$producttype', '$img_name', '$product_image')";
            if(!mysqli_query($conn, $insert_query)) {
                throw new Exception("Database operation failed");
            }
        } else {
            $product_id = $_REQUEST['edit_id'];
            $update_query = "UPDATE gallery SET gal_cat_id = '$producttype', gal_name = '$img_name', gal_img = '$product_image' WHERE gal_id = $product_id";
            if(!mysqli_query($conn, $update_query)) {
                throw new Exception("Database operation failed");
            }
        }

        header("location:insertview_gallery.php?ack=" . (isset($_POST['submit']) ? "1" : "2"));
        exit();

    } catch (Exception $e) {
        echo "<script>alert('" . $e->getMessage() . "');</script>";
    }
}

// Handle delete operation
if(!empty($_REQUEST['delete_id'])) {
    $delete_id = $_REQUEST['delete_id'];
    $delete_query = "DELETE FROM gallery WHERE gal_id = $delete_id";
    if(mysqli_query($conn, $delete_query)) {
        header("location:insertview_gallery.php?ack=3");
        exit();
    } else {
        echo "<script>alert('Delete operation failed');</script>";
    }
}

// Fetch record for editing
$product_fetch = [];
if(!empty($_REQUEST['edit_id'])) {
    $edit_id = $_REQUEST['edit_id'];
    $query = "SELECT * FROM gallery WHERE gal_id = $edit_id";
    $result = mysqli_query($conn, $query);
    $product_fetch = mysqli_fetch_assoc($result);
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
    <?php 
	 include('inc/header.php'); 
     include('inc/sidebar.php');
	 ?>
        <!-- start page content wrapper-->
        <div class="page-content-wrapper">
          <!-- start page content-->
         <div class="page-content">

             <!--start breadcrumb-->
           
              
              
            <!--end breadcrumb-->

                <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
              <div class="breadcrumb-title pe-3">Gallery Category</div>
              <div class="ps-3">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb mb-0 p-0 align-items-center">
                    <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Add Gallery Category Type</li>
                  </ol>
                </nav>
              </div>
              <!-- <div class="ms-auto">
                <div class="btn-group">
                  <button type="button" class="btn btn-outline-primary">Settings</button>
                  <button type="button" class="btn btn-outline-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                    <span class="visually-hidden">Toggle Dropdown</span>
                  </button>
                </div>
              </div> -->
            </div>
            <!--end breadcrumb-->

            <div class="row">
              <div class="col-lg-8 mx-auto">
                <div class="card shadow-lg border-light rounded-3">
                  <div class="card-header px-4 py-3 card-header bg-primary text-white text-center py-4">
                    <h5 class="mb-0">Add Gallery information</h5>
                  </div>
                  <div class="card-body p-4">
                    <form id="eventForm" method="POST" action="" enctype="multipart/form-data">
    
									  <div class="row mb-3">
							<label for="input35" class="col-sm-3 col-form-label">Gallery Category</label>
							<div class="col-sm-9">
							<select class="form-control" id="producttype" name="producttype" >
								  <option value="">Select Gallery Category</option>
								  <?php 
								     
									 $select_type="select * from gallery_cat ";
									 $type_con=mysqli_query($conn,$select_type);
									 if($type_con){
									 
									 while($fetch_variable=mysqli_fetch_assoc($type_con)){
								  ?>
								  
								  <option value="<?php echo $fetch_variable['gal_cat_id']; ?>"><?php echo $fetch_variable['gal_cat_name']; ?></option>
									 <?php } }?>
								</select>
							</div>
						</div>
				  <!-- Event Image -->
				  <div class="row mb-3">
				<label for="socialicon" class="col-sm-3 col-form-label">Image Uploads</label>
				<div class="col-sm-9">
					<input type="file" class="form-control" id="productdimg" name="productimg" accept="image/*">
					<?php if(!empty($_REQUEST['edit_id'])): ?>
						<img src="inc/gallery_imgs/<?php echo $product_fetch['gal_img']; ?>" alt="Event Image" width="100">
					<?php endif; ?>
				</div>
			</div>
			<div class="row mb-3">
											<label for="imgName" class="col-sm-3 col-form-label">Image Name</label>
											<div class="col-sm-9">
											  <input type="text" class="form-control" id="imgName" value="<?php if(!empty($_REQUEST['edit_id'])) echo $product_fetch['gal_name']; ?>" name="imgName" placeholder="Enter Image Name" required>
											</div>
									  </div>
							
					
									  			
									  

										  <!-- Submit & Reset -->
									  <div class="row">
												<label class="col-sm-3 col-form-label"></label>
												<div class="col-sm-9">
												  <div class="d-md-flex d-grid align-items-center gap-3">
												  <?php if(!empty($_REQUEST['edit_id'])) {
													  ?><button type="submit" name="update" class="btn btn-primary px-4">Update</button>
													  <?php  }
													  else{?>
													<button type="submit" name="submit" class="btn btn-primary px-4">Submit</button>
													  <?php }?>	  
													<button type="reset" class="btn btn-light px-4">Reset</button>
												  </div>
												</div>
									  </div>
					
				 </form>
                  </div>
                </div>
              </div>
<!------------------------------Tables-------------------------------->
 
           <!--start breadcrumb-->
          <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Gallery</div>
            <div class="ps-3">
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0 align-items-center">
                  <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page">List</li>
                </ol>
              </nav>
            </div>
            <!--<div class="ms-auto">-->
            <!--  <div class="btn-group">-->
            <!--    <button type="button" class="btn btn-outline-primary">Settings</button>-->
            <!--    <button type="button" class="btn btn-outline-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">	<span class="visually-hidden">Toggle Dropdown</span>-->
            <!--    </button>-->
            <!--    <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end">	<a class="dropdown-item" href="javascript:;">Action</a>-->
            <!--      <a class="dropdown-item" href="javascript:;">Another action</a>-->
            <!--      <a class="dropdown-item" href="javascript:;">Something else here</a>-->
            <!--      <div class="dropdown-divider"></div>	<a class="dropdown-item" href="javascript:;">Separated link</a>-->
            <!--    </div>-->
            <!--  </div>-->
            <!--</div>-->
          </div>
          <!--end breadcrumb-->


        
				<h6 class="mb-0 text-uppercase">Gallery-List</h6>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example2" class="table table-striped table-bordered">
								<thead>
									<tr>
			  <th>Gallery IMG ID</th>
              <th> CatogeryType</th>
			  <th>Name</th>
              <th>Image</th>
              <!-- <th>Description</th> -->
			  <th>Action</th>
									</tr>
								</thead>
								<tbody>
								<?php          
								
								$product_type_fetch='select gallery_cat.gal_cat_name,gallery .* from gallery,gallery_cat where gallery.gal_cat_id=gallery_cat.gal_cat_id';
								$type_connection=mysqli_query($conn,$product_type_fetch);
								while($fetch_type=mysqli_fetch_assoc($type_connection))
								{
								?>
									 <tr>
									 <td><?php echo $fetch_type['gal_id']; ?></td>
    <td><?php echo $fetch_type['gal_cat_name']; ?></td>
    <td><?php echo $fetch_type['gal_name']; ?></td>
    <td><img src="inc/gallery_imgs/<?php echo $fetch_type['gal_img']; ?>" alt="Event Image" width="100"></td>
	 <!-- <td></td> -->
<td>   <a href='?edit_id=<?php echo $fetch_type['gal_id'];?>' class='btn btn-info btn-sm'>Edit</a>
         <a href='?delete_id=<?php echo $fetch_type['gal_id'];?>' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a></td>
        
  </tr>
  <?php  		
 }
  
  ?>
</tbody>
</table>
</div>
</div>
</div>
			  
            </div>

         <!-- Back To Top Button-->
         <a href="javaScript:;" class="back-to-top"><ion-icon name="arrow-up-outline"></ion-icon></a>
         <!-- End Back To Top Button-->
          <!--start footer-->
		  <?php
    include("inc/footer.php");
    ?>
    <!--end footer-->
         <!--start switcher-->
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
            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="DarkTheme" value="option2" >
            <label class="form-check-label" for="DarkTheme">Dark</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="SemiDark" value="option3">
            <label class="form-check-label" for="SemiDark">Semi Dark</label>
          </div>
          <hr />
          <h6 class="mb-0">Header Colors</h6>
          <hr />
          <div class="header-colors-indigators">
            <div class="row row-cols-auto g-3">
              <div class="col">
                <div class="indigator headercolor1" id="headercolor1"></div>
              </div>
              <div class="col">
                <div class="indigator headercolor2" id="headercolor2"></div>
              </div>
              <div class="col">
                <div class="indigator headercolor3" id="headercolor3"></div>
              </div>
              <div class="col">
                <div class="indigator headercolor4" id="headercolor4"></div>
              </div>
              <div class="col">
                <div class="indigator headercolor5" id="headercolor5"></div>
              </div>
              <div class="col">
                <div class="indigator headercolor6" id="headercolor6"></div>
              </div>
              <div class="col">
                <div class="indigator headercolor7" id="headercolor7"></div>
              </div>
              <div class="col">
                <div class="indigator headercolor8" id="headercolor8"></div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
    <!--end switcher-->
  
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
		setTimeout(function(){window.location='insertview_gallery.php';},3000);
			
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
		setTimeout(function(){window.location='insertview_gallery.php';},3000);
			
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
		setTimeout(function(){window.location='insertview_gallery.php';},3000);
			
		});
		</script>
		
		<?php
		
	}
}

?>



  </body>
</html>
   
