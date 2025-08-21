<?php
//testmo_id	test_title	sub_title	test_img	test_desc	addedby	updatedby	last_updated_by	last_added_by	
	
include('inc/dbconnection.php');
if(!isset($_SESSION['user'])){
    // Redirect to index page if session is not valid
    header('Location:https://zenz3d.com/admin');
    exit();  // Make sure to call exit after redirect to stop the script execution

}
  //title,subtitle,editor
///////////update query///////////////////

if (isset($_POST['submit']))
{
    $test_title=$_POST['title'];
    $test_subtitle= $_POST['subtitle'];
	 $test_dis= $_POST['editor'];
    
   $test_img=$_FILES['img']['name'];
   
	if (!empty($test_img)) 
	{
        $target = 'inc/testmonial_img/';
        $img1 = $target . basename($test_img);
        $type = strtolower(pathinfo($img1, PATHINFO_EXTENSION));
        if ($type == "jpg" || $type == "jpeg" || $type == "png" || $type == "pneg") {
            $size = $_FILES['img']['size'];
            if ($size <= 500000) {
                $tempa = $_FILES['img']['tmp_name'];
                if (move_uploaded_file($tempa, $img1)) {
                    echo "File uploaded successfully!";
                } else
				{
                    echo "<center><h3 style='color:red;'>Error: Could not upload the image</h3></center>";
                    exit;
                }
            } else 
			{
                echo "<center><h3 style='color:red;'>Error: Upload Image Below 500KB</h3></center>";
                exit;
            }
		}        else 
				{
					echo "<center><h3 style='color:red;'>Error: Upload only JPG, JPEG, PNG, or PNEG files</h3></center>";
					exit;
				}
    }

    // Insert the new accessory if it doesn't already exist
	$testmonial_insert= "SELECT * FROM inam_testmonial WHERE test_title='$test_title' AND sub_title='$test_subtitle'";
    $monial_conn= mysqli_query($conn,$testmonial_insert);
    $test_count=mysqli_num_rows($monial_conn);
    if ( $test_count==1) 
	{
        echo "<script>alert('Data Already Exists in the database');</script>";
        header("location:insertview_services.php");
    } else 
	{
        $insert_test="INSERT INTO inam_testmonial(test_title,sub_title,test_img,test_desc) 
                              VALUES ('$test_title','$test_subtitle','$test_img','$test_dis')";
							 
								$test_conn= mysqli_query($conn,$insert_test);
									if ($test_conn) 
									{
										header("location:testmonials.php?ack=1");
									} 
    }
}
/////////////////////////editquery/////////
if(!empty($_REQUEST['edit_id']))
{
	$inam_edit=$_REQUEST['edit_id'];
	$test_edit=mysqli_query($conn,"select * from inam_testmonial where testmo_id='$inam_edit'");
	$inam_fetch=mysqli_fetch_assoc($test_edit);
}

//////////////////////////////////////update query////////////////////
if (isset($_POST['update']))
{
    $test_title=$_POST['title'];
    $test_subtitle= $_POST['subtitle'];
	 $test_dis= $_POST['editor'];
    
   $test_img=$_FILES['img']['name'];
				if (!empty($test_img)) 
				{
					$target = 'inc/testmonial_img/';
					$img1 = $target . basename($test_img);
					$type = strtolower(pathinfo($img1, PATHINFO_EXTENSION));
					if ($type == "jpg" || $type == "jpeg" || $type == "png" || $type == "pneg")
					{
						$size = $_FILES['img']['size'];
						if ($size <= 500000) 
						{
							$tempa = $_FILES['img']['tmp_name'];
							if (move_uploaded_file($tempa, $img1)) 
							{
								echo "File uploaded successfully!";
							} else
							{
								echo "<center><h3 style='color:red;'>Error: Could not upload the image</h3></center>";
								exit;
							}
						} else 
							{
								echo "<center><h3 style='color:red;'>Error: Upload Image Below 500KB</h3></center>";
								exit;
							}
					}        else 
							{
								echo "<center><h3 style='color:red;'>Error: Upload only JPG, JPEG, PNG, or PNEG files</h3></center>";
								exit;
							}
				}

    

						$insert_test="update inam_testmonial set test_title='$test_title',sub_title='$test_subtitle',test_img='$test_img',test_desc='$test_dis' where testmo_id='$inam_edit'"; 			
                              
								$test_conn= mysqli_query($conn,$insert_test);
									if ($test_conn) 
									{
										header("location:testmonials.php?ack=2");
									} 

}
//////////////////delete query///////////////////
if(!empty($_REQUEST['delete_id']))
{
	$inam_delete=$_REQUEST['delete_id'];
	$test_delete=mysqli_query($conn,"delete from inam_testmonial where testmo_id ='$inam_delete'");
	header("location:testmonials.php?ack=3");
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
    
    <link href="assets/plugins/datetimepicker/css/classic.css" rel="stylesheet" />
    <link href="assets/plugins/datetimepicker/css/classic.time.css" rel="stylesheet" />
    <link href="assets/plugins/datetimepicker/css/classic.date.css" rel="stylesheet" />
    <link rel="stylesheet" href="assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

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
              <div class="breadcrumb-title pe-3">Service-Type</div>
              <div class="ps-3">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb mb-0 p-0 align-items-center">
                    <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Add Service-type</li>
                  </ol>
                </nav>
              </div>
              <div class="ms-auto">
                <div class="btn-group">
                  <button type="button" class="btn btn-outline-primary">Settings</button>
                  <button type="button" class="btn btn-outline-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                    <span class="visually-hidden">Toggle Dropdown</span>
                  </button>
                </div>
              </div>
            </div>
            <!--end breadcrumb-->

            <div class="row">
              <div class="col-lg-8 mx-auto">
                <div class="card shadow-lg border-light rounded-3">
                  <div class="card-header px-4 py-3 card-header bg-primary text-white text-center py-4">
                    <h5 class="mb-0">Add Testmonial Information</h5>
                  </div>
                  <div class="card-body p-4">
                    <form id="eventForm" method="POST" action="" enctype="multipart/form-data">
				<div class="row mb-3">
    <label for="input36" class="col-sm-3 col-form-label">Testmonail Title</label>
    <div class="col-sm-9">
       <input type="text" class="form-control" id="title" name="title" value="<?php if(!empty($_REQUEST['edit_id'])) echo $inam_fetch['test_title']; ?>" placeholder="Enter Your service Name" autocomplete="off">

    </div>
</div> 	


          <div class="row mb-3">
    <label for="input36" class="col-sm-3 col-form-label"> SubTitle</label>
    <div class="col-sm-9">
       <input type="text" class="form-control" id="subtitle" name="subtitle" value="<?php if(!empty($_REQUEST['edit_id'])) echo $inam_fetch['sub_title']; ?>" placeholder="Enter Your service Name" autocomplete="off">

    </div>
</div>
					

									  <!-- Event Image -->
												  <div class="row mb-3">
				<label for="socialicon" class="col-sm-3 col-form-label">Image</label>
				<div class="col-sm-9">
					<input type="file" class="form-control" id="img" name="img" accept="image/*">
					<?php if(!empty($_REQUEST['edit_id'])): ?>
						<img src="inc/testmonial_img/<?php echo $inam_fetch['test_img']; ?>" alt="testmonial Image" width="100">
					<?php endif; ?>
				</div>
			</div>
			
			
			
			
			
									  <!-- Event Description -->
									  <div class="row mb-3">
															<label for="input35" class="col-sm-3 col-form-label">Discription</label>
															<div class="col-sm-9">
															  <script src="https://cdn.ckeditor.com/ckeditor5/11.0.1/classic/ckeditor.js"></script>


										<textarea name="editor" id="editor" rows= "4" required>
<?php if(!empty($_REQUEST['edit_id'])) echo $inam_fetch['test_desc']; ?>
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
									  </div>	
					
									  <!-- Event Status -->
									  
		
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
            <div class="breadcrumb-title pe-3">service</div>
            <div class="ps-3">
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0 align-items-center">
                  <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page">List</li>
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


        
				<h6 class="mb-0 text-uppercase">service-List</h6>
				<hr/>
				
<div class="card">
					<div class="card-body">
						<div class="table-responsive">
					  
					  
					  <table id= "example2" class="table table-striped table-bordered">
                    <thead class="table-light">
                     <tr>
					 <th>Sno</th>
                       <th>TestmonialTitle</th>
                       <th>SubTitle</th>
					   <th>Image</th>
					   <th>Description</th>
					   <th>Action</th>
                     </tr>
                     </thead>
                     <tbody>
					 
					 <?php 
								
	
					 
					 ////////////////Ftech Query/////////////////
					 $insert_testmonial="select * from inam_testmonial";
					 $testmonial_con=mysqli_query($conn,$insert_testmonial);
					 $i='1';
					 while($test_fetch=mysqli_fetch_assoc($testmonial_con))
					 {
					 ?>
    <tr>
	<td><?php  echo $i;    ?></td>
      <td><?php echo $test_fetch['test_title']; ?></td>
	  
	  <td><?php echo $test_fetch['sub_title']; ?></td>
	  
	  <td><img src="inc/testmonial_img/<?php echo $test_fetch['test_img'];?>" alt="testmonial Image" width="100"></td>
	  
      <td><?php echo $test_fetch['test_desc']; ?></td>
	  <td>
		<a href='?edit_id=<?php echo $test_fetch['testmo_id']; ?>' class='btn btn-info btn-sm'>Edit</a>
         <a href='?delete_id=<?php echo $test_fetch['testmo_id'];?>' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a>
</td>

    </tr>
	 
	 <?php      
      $i++;
	 }
	 ?>
                    <!-- Add your View form content here, such as a table of products or other content -->

  </div>
</div>
</div>
			  
            </div>

         <!-- Back To Top Button-->
         <a href="javaScript:;" class="back-to-top"><ion-icon name="arrow-up-outline"></ion-icon></a>
         <!-- End Back To Top Button-->
  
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
		setTimeout(function(){window.location='testmonials.php';},3000);
			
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
		setTimeout(function(){window.location='testmonials.php';},3000);
			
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
		setTimeout(function(){window.location='testmonials.php';},3000);
			
		});
		</script>
		
		<?php
		
	}
}

?>



  </body>
</html>
   
