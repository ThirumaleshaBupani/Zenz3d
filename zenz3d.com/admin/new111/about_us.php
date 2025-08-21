<!---title  ,editor,image,phone,email,address,submit-->
	<!---------id	aboutus_title	aboutus_dis	aboutus_Img	aboutus_phno	aboutus_email	aboutus_address	--->	
<?php               

include('dbconnection.php');

if (isset($_POST['submit'])) 
{
    $aboutus_title = $_POST['title'];
    $aboutus_dis = $_POST['editor'];
	$aboutus_img=$_POST['pic'];
    $aboutus_contact = $_POST['phone'];
    $aboutus_email = $_POST['email'];
    $aboutus_address = $_POST['address'];
    
    // Database query to check for existing data
    $aboutus = "SELECT * FROM inam_aboutus";
    $abts = mysqli_query($con, $aboutus);
    $abt_count = mysqli_num_rows($abts);
    
    // Handle image upload
   $boutus_image = $_FILES['pic']['name'];
	
    if (!empty($boutus_image)) {
        // Ensure the directory exists
        $target = 'abt_imgs/';
        $img1 = $target . basename($boutus_image);
        
        // Get the file extension
        $type = strtolower(pathinfo($img1, PATHINFO_EXTENSION));
        
        // Validate file type
        if ($type == "jpg" || $type == "jpeg" || $type == "png" || $type == "pneg") {
            $size = $_FILES['pic']['size'];
            
            // Validate file size (<= 500KB)
            if ($size <= 500000) {
                // Get the temporary file name
                $tempa = $_FILES['pic']['tmp_name'];
                
                // Move the uploaded file
                if (move_uploaded_file($tempa, $img1)) {
                    // Successfully uploaded the file
                    echo "File uploaded successfully!";
                } else {
                    // Error uploading file
                    echo "<center><h3 style='color:red;'>Error: Could not upload the image</h3></center>";
                    exit;
                }
            } else {
                // File size exceeds limit
                echo "<center><h3 style='color:red;'>Error: Upload Image Below 500KB</h3></center>";
                exit;
            }
			
        } else {
            // Invalid file type
            echo "<center><h3 style='color:red;'>Error: Upload only JPG, JPEG, PNG, or PNEG files</h3></center>";
            exit;
        }
    }
    
    // If no existing record
    if ($abt_count == 1) {
        echo "<script>alert('Data Already Exists in the database');</script>";
        header("location:about_us.php");
    } else {
        // Insert the data
       $insert_aboutus = "INSERT INTO inam_aboutus(aboutus_title, aboutus_dis, aboutus_Img, aboutus_phno, aboutus_email, aboutus_address) 
            VALUES ('" . $aboutus_title . "', '" . $aboutus_dis . "', '" . $boutus_image . "', '" . $aboutus_contact . "', '" . $aboutus_email . "', '" . $aboutus_address . "')";
       
        $aboutus_conn = mysqli_query($con, $insert_aboutus);
        
        if ($aboutus_conn) {
            header("location:about_us.php");
        } else {
            echo "<center><h3 style='color:red;'>Error: Could not insert the data into the database.</h3></center>";
        }
    }
}
//////////////////////////////////////edit query////////////////////////



///////////////////////////delete query////////////////////////
if(!empty($_REQUEST['delete_id']))
{
	$delete=$_REQUEST['delete_id'];
	$aboutus_delete="delete from inam_aboutus where id='$delete'";
	$aboutus=mysqli_query($aboutus_delete);
}
//////////////////////update query///////////////////////
if (isset($_POST['update'])) 
{
    $aboutus_title = $_POST['title'];
    $aboutus_dis = $_POST['editor'];
	$aboutus_img=$_POST['pic'];
    $aboutus_contact = $_POST['phone'];
    $aboutus_email = $_POST['email'];
    $aboutus_address = $_POST['address'];
    $aboutus = "update  inam_aboutus set aboutus_title=' $aboutus_title',aboutus_dis='$aboutus_dis',aboutus_Img='$aboutus_img',aboutus_phno='$aboutus_contact',aboutus_email='$aboutus_email',aboutus_address='$aboutus_address'";
    $abts = mysqli_query($con, $aboutus);
	if($abts)
	{
		echo "<script>alert('Data inserted sucessfully');</script>";
		header("location:about_us.php");
	}
	else{
				echo "<script>alert('check the data base connection');</script>";
               header("location:about_us.php");
	}
}
if(!empty($_REQUEST['edit_id']))
{
	$edit=$_REQUEST['edit_id'];
	$aboutus_edit=mysqli_query($con,"select * from inam_aboutus where id='$edit'");
	$aboutus_con=mysqli_fetch_assoc($aboutus_edit);
	
}
?>
	
	
 <!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- loader-->
	  <link href="assets/css/pace.min.css" rel="stylesheet" />
	  <script src="assets/js/pace.min.js"></script>

    <!--plugins-->
    <link href="assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
    <link href="assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
    <link href="assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />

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

    <title>Inam-Drilling-solutions</title>
  </head>
  <body>
    

 <!--start wrapper-->
    <div class="wrapper">
	
	<?php
	include('header.php');
	include('sidebar.php');
	?>
        <!-- start page content wrapper-->
        <div class="page-content-wrapper">
          <!-- start page content-->
         <div class="page-content">

             <!--start breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
              <div class="breadcrumb-title pe-3">About Us</div>
              <div class="ps-3">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb mb-0 p-0 align-items-center">
                    <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Insert</li>
                  </ol>
                </nav>
              </div>
              <div class="ms-auto">
                <div class="btn-group">
                  <button type="button" class="btn btn-outline-primary">Settings</button>
                  <button type="button" class="btn btn-outline-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">	<span class="visually-hidden">Toggle Dropdown</span>
                  </button>
                  <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end">	<a class="dropdown-item" href="javascript:;">Action</a>
                    <a class="dropdown-item" href="javascript:;">Another action</a>
                    <a class="dropdown-item" href="javascript:;">Something else here</a>
                    <div class="dropdown-divider"></div>	<a class="dropdown-item" href="javascript:;">Separated link</a>
                  </div>
                </div>
              </div>
            </div>
            <!--end breadcrumb-->
           <div class="row">
  <div class="col-xl-8 mx-auto">
    <div class="card shadow-lg border-light rounded-3">
      <div class="card shadow-lg border-0"> 
		  <div class="card-header bg-primary text-white text-center py-4"> 
		  <h3 class="mb-0"> Add About Us Information</h3> 

		  </div>
      <div class="card-body p-4">
      
				<form class="needs-validation" method="POST" action="" enctype="multipart/form-data"> 
				  <!-- Title Field -->
					  <div class="mb-3">
							<label for="bsTitle" class="form-label fs-6">Title</label>
							<input type="text" class="form-control shadow-sm" id="title" name="title" value="<?php if(!empty($_REQUEST['edit_id'])) echo $aboutus_con['aboutus_title']; ?>" placeholder="Enter a title" required>
							<div class="invalid-feedback">Please provide a title.</div>
					  </div>
			<!---------id	aboutus_title	aboutus_dis	aboutus_Img	aboutus_phno	aboutus_email	aboutus_address	--->	
				  <!-- Description Field -->
						  <div class="mb-3">
							<label for="bsDescription" class="form-label fs-6">Description</label>

								<script src="https://cdn.ckeditor.com/ckeditor5/11.0.1/classic/ckeditor.js"></script>
									<textarea name="editor" id="editor" rows= "4" required>
									<?php if(!empty($_REQUEST['edit_id'])) echo $aboutus_con['aboutus_dis']; ?>
									</textarea>
								<script>
									ClassicEditor
									.create( document.querySelector( '#editor' ) )
									.catch( error => {
									console.error( error );
									} );
								</script>
							<div class="invalid-feedback">Please provide a description.</div>
							
						  </div>

				  <!-- Image Upload Field -->
							  <div class="mb-3">
								<label for="bsImage" class="form-label fs-6">Upload Image</label>
								<input type="file" class="form-control shadow-sm" id="pic" name="pic" value="<?php if(!empty($_REQUEST['edit_id'])) echo $aboutus_con['aboutus_Img']; ?>" accept="image/*" >
								<div class="invalid-feedback">Please upload an image file.</div>
							  </div>

					  <!-- Phone Number Field -->
							  <div class="mb-3">
								<label for="bsPhone" class="form-label fs-6">Phone Number</label>
								<input type="number" class="form-control shadow-sm" id="phone"  name="phone" value="<?php if(!empty($_REQUEST['edit_id'])) echo $aboutus_con['aboutus_phno']; ?>"placeholder="Enter phone number" required>
								<div class="invalid-feedback">Please provide a valid phone number.</div>
							  </div>

					  <!-- Email Field -->
							  <div class="mb-3">
								<label for="bsEmail" class="form-label fs-6">Email</label>
								<input type="email" class="form-control shadow-sm" id="email" name="email" value="<?php if(!empty($_REQUEST['edit_id'])) echo $aboutus_con['aboutus_email']; ?>" placeholder="Enter email address" required>
								<div class="invalid-feedback">Please provide a valid email address.</div>
							  </div>

					  <!-- Address Field -->
							  <div class="mb-3">
								<label for="bsAddress" class="form-label fs-6">Address</label>
								<textarea class="form-control shadow-sm" id="address" name="address" 
								 rows="3" required><?php if(!empty($_REQUEST['edit_id'])) echo $aboutus_con['aboutus_address'];?>
								</textarea>
								<div class="invalid-feedback">Please provide a valid address.</div>
							  </div>

					  <!-- Form Actions -->
							  <div class="d-flex justify-content-between">
							 <?php    
					  if(!empty($_REQUEST['edit_id']))
					  {?>
						  
					     <button type="submit" name="update" id="update" class="btn btn-primary">Update</button>
					<?php  }
					  else{?>
						  <button type="submit" name="submit" id="submit" class="btn btn-primary">Submit</button>
						  
					<?php  }		  
					  ?>	
							  </div>
				</form>
      </div>
    </div>
  </div>
  
  <!--start breadcrumb-->
          <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Aboutus LIST</div>
            <div class="ps-3">
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0 align-items-center">
                  <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page">Aboutus Data</li>
                </ol>
              </nav>
            </div>
           <!-- <div class="ms-auto">
              <div class="btn-group">
                <button type="button" class="btnbtn-outline-primary">Settings</button>
                <button type="button" class="btn btn-outline-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">	<span class="visually-hidden">Toggle Dropdown</span>
                </button>
                <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end">	<a class="dropdown-item" href="javascript:;">Action</a>
                  <a class="dropdown-item" href="javascript:;">Another action</a>
                  <a class="dropdown-item" href="javascript:;">Something else here</a>
                  <div class="dropdown-divider"></div>	<a class="dropdown-item" href="javascript:;">Separated link</a>
                </div>
              </div>
            </div>-->
          </div>
          <!--end breadcrumb-->
		 <!--- <h6 class="mb-0 text-uppercase">DataTable Import</h6>-->
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example2" class="table table-striped table-bordered">
								<thead>
									<tr>
									<th>Sno</th>
										<th>Title</th>
              <th>Description</th>
              <th>Image</th>
              <th>Phone Number</th>
              <th>Email Address</th>
              <th>Address</th>
              <th>Action</th>
									</tr>
								</thead>
								<tbody>
								<?php         
								
								$aboutus_fetch='select * from  inam_aboutus';
								$aboutus_conn=mysqli_query($con,$aboutus_fetch);
								//$aboutus=mysqli_fetch_assoc($aboutus_conn);
								$i='1';
								while($aboutus=mysqli_fetch_assoc($aboutus_conn))
								{
	
								?>
								
								<tr>
								     <td> <?php  echo $i;     ?></td>
									 <td><?php echo $aboutus['aboutus_title']; ?></td>
              <td><?php echo $aboutus['aboutus_dis']; ?></td>
              <td><?php echo $aboutus['aboutus_Img']   ?></td>
              <td><?php echo $aboutus['aboutus_phno']; ?></td>
              <td><?php echo $aboutus['aboutus_email']; ?></td>
              <td><?php echo $aboutus['aboutus_address']; ?></td>
              <td>
			  <a href='?edit_id=<?php echo $aboutus['id'];?>' class='btn btn-info btn-sm'>Edit</a>
         <a href='?delete_id=<?php echo $aboutus['id'];?>' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a>
</td>

            </tr>
								<?php  $i++; }   ?>		
					</tbody>
					</table>
						</div>
					</div>
				</div>
								
								
								
								
								
  
</div>

<!-- Back To Top Button -->
<a href="javascript:;" class="back-to-top" style="position: fixed; right: 20px; bottom: 20px; background-color: #007bff; color: white; padding: 12px; border-radius: 50%; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);"><ion-icon name="arrow-up-outline"></ion-icon></a>





         <!--start overlay-->
          <div class="overlay nav-toggle-icon"></div>
         <!--end overlay-->

     </div>
  <!--end wrapper-->


  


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


  </body>
</html>