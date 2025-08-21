
<?php
include('dbconnection.php');

if (isset($_POST['submit'])) {
    $acessories_name = $_POST['acessoriename'];
    $acessories_dis = $_POST['editor'];

    // Check if the accessory already exists in the database
    $accessories = "SELECT * FROM inam_accessories WHERE asscessori_name='$acessories_name' AND asscessori_dis='$acessories_dis'";
    $accessories_conn = mysqli_query($con, $accessories);
    $acess_count=mysqli_num_rows($accessories_conn);

    // Handle image upload safely
    $acessories_image = '';
    if (isset($_FILES['pic']) && $_FILES['pic']['error'] == 0) {
        $acessories_image = $_FILES['pic']['name'];
        $target = 'abt_imgs/';
        $img1 = $target . basename($acessories_image);
        $type = strtolower(pathinfo($img1, PATHINFO_EXTENSION));

        // Check if the file is of a valid type
        if ($type == "jpg" || $type == "jpeg" || $type == "png" || $type == "pneg") {
            $size = $_FILES['pic']['size'];
            if ($size <= 500000) {
                $tempa = $_FILES['pic']['tmp_name'];
                if (move_uploaded_file($tempa, $img1)) {
                    echo "File uploaded successfully!";
                } else {
                    echo "<center><h3 style='color:red;'>Error: Could not upload the image</h3></center>";
                    exit;
                }
            } else {
                echo "<center><h3 style='color:red;'>Error: Upload Image Below 500KB</h3></center>";
                exit;
            }
        } else {
            echo "<center><h3 style='color:red;'>Error: Upload only JPG, JPEG, PNG, or PNEG files</h3></center>";
            exit;
        }
    }

    // Insert the new accessory if it doesn't already exist
    if ($acess_count==1) {
        echo "<script>alert('Data Already Exists in the database');</script>";
        header("location:insertview_accessories.php");
    } else {
        $insert_acessories = "INSERT INTO inam_accessories(asscessori_name, asscessori_img, asscessori_dis) 
                              VALUES ('$acessories_name', '$acessories_image', '$acessories_dis')";
        
        $acessories_conn = mysqli_query($con, $insert_acessories);
        
        if ($acessories_conn) {
            header("location:insertview_accessories.php");
        } else {
            echo "<center><h3 style='color:red;'>Error: Could not insert the data into the database.</h3></center>";
            header("location:insertview_accessories.php");
        }
    }
}
/////////////////////////editquery/////////
if(!empty($_REQUEST['edit_id']))
{
	$inam_edit=$_REQUEST['edit_id'];
	$accessories_edit=mysqli_query($con,"select * from inam_accessories where id='$inam_edit'");
	$inam_fetch=mysqli_fetch_assoc($accessories_edit);
}
if(!empty($_REQUEST['delete_id']))
{
	$inam_delete=$_REQUEST['delete_id'];
	$accessories_delete=mysqli_query($con,"delete from inam_accessories where id='$inam_delete'");
}
//////////////////////////////////////update query////////////////////

if (isset($_POST['update'])) {
    $acessories_name =$_POST['acessoriename'];
    $acessories_dis = $_POST['editor'];

    $accessories_update = "update inam_accessories set asscessori_name='$acessories_name',asscessori_img='$acessories_image',asscessori_dis='$acessories_dis'";
    $accessories_connection= mysqli_query($con,$accessories_update);
	
	 $acessories_image = '';
    if (isset($_FILES['pic']) && $_FILES['pic']['error'] == 0) {
        $acessories_image = $_FILES['pic']['name'];
        $target = 'abt_imgs/';
        $img1 = $target . basename($acessories_image);
        $type = strtolower(pathinfo($img1, PATHINFO_EXTENSION));
        // Check if the file is of a valid type
        if ($type == "jpg" || $type == "jpeg" || $type == "png" || $type == "pneg") {
            $size = $_FILES['pic']['size'];
            if ($size <= 500000) {
                $tempa = $_FILES['pic']['tmp_name'];
                if (move_uploaded_file($tempa, $img1)) {
                    echo "File uploaded successfully!";
                } else {
                    echo "<center><h3 style='color:red;'>Error: Could not upload the image</h3></center>";
                    exit;
                }
            } else {
                echo "<center><h3 style='color:red;'>Error: Upload Image Below 500KB</h3></center>";
                exit;
            }
        } else {
            echo "<center><h3 style='color:red;'>Error: Upload only JPG, JPEG, PNG, or PNEG files</h3></center>";
            exit;
        }
    }

	
	if($accessories_connection)
	{
		echo "<script>alert('Data inserted sucessfully');</script>";
	}
    else{
		echo "<script>alert('Check the dtabase connection');</script>";
	}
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
    <link href="assets/plugins/datetimepicker/css/classic.css" rel="stylesheet" />
    <link href="assets/plugins/datetimepicker/css/classic.time.css" rel="stylesheet" />
    <link href="assets/plugins/datetimepicker/css/classic.date.css" rel="stylesheet" />
    <link rel="stylesheet" href="assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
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

    <title>Fobia - Bootstrap5 Admin Template</title>

    <style>
        .form-container {
            display: none;
        }

        .form-container.active {
            display: block;
        }

        .toggle-btns {
            position: absolute;
            top: 15px;
            right: 30px;
        }
    </style>

</head>

<body>
  

    <!-- Start wrapper -->
    <div class="wrapper">
	
	<?php 
	 include('header.php'); 
     include('sidebar.php');
	 ?>
        <!-- Start page content wrapper-->
        <div class="page-content-wrapper">
            <!-- Start page content-->
            <div class="page-content">

                <!-- Start breadcrumb -->
                <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                    <div class="breadcrumb-title pe-3">Accessories</div>
                   
                    <div class="ms-auto">
                        <div class="btn-group toggle-btns">
                            <button type="button" class="btn btn-outline-primary" id="insertBtn">Insert</button>
                            <button type="button" class="btn btn-outline-primary" id="viewBtn">View</button>
                        </div>
                    </div>
                </div>
                <!-- End breadcrumb -->

                <!-- Form container for Insert form -->
                <div class="form-container active" id="insertForm">
                    <div class="row">
                        <div class="col-lg-8 mx-auto">
                            <div class="card shadow-lg border-light rounded-3">
                                <div class="card-header px-4 py-3 card-header bg-primary text-white text-center py-4">
                                    <h5 class="mb-0">Accessories Information</h5>
                                </div>
                                <div class="card-body p-4">
                                    <form method="POST" action="" enctype="multipart/form-data"> 
                                        <div class="row mb-3">
    <label for="input36" class="col-sm-3 col-form-label">Accessory Name</label>
    <div class="col-sm-9">
       <input type="text" class="form-control" id="acessoriename" name="acessoriename" placeholder="Enter Your Product Name" value="<?php if(!empty($_REQUEST['edit_id'])) echo $inam_fetch['asscessori_name']; ?>" autocomplete="off">

    </div>
</div>

                                        <div class="row mb-3">
                                            <label for="productPhoto" class="col-sm-3 col-form-label">Photo</label>
                                            <div class="col-sm-9">
                                                <input type="file" class="form-control" id="pic" name="pic" accept="image/*"  value="<?php if(!empty($_REQUEST['edit_id'])) echo $inam_fetch['sscessori_img']; ?>"placeholder="Choose Product Photo">
                                            </div>
                                        </div>

                                      
                                        <div class="row mb-3">
                                            <label for="input35" class="col-sm-3 col-form-label">Description</label>
                                            <div class="col-sm-9">
                                                <script src="https://cdn.ckeditor.com/ckeditor5/11.0.1/classic/ckeditor.js"></script>
                                                <textarea name="editor" id="editor" rows="4" required>
                                                    <?php if(!empty($_REQUEST['edit_id'])) echo $inam_fetch['asscessori_dis']; ?>
                                                </textarea>
                                                <script>
                                                    ClassicEditor
                                                        .create(document.querySelector('#editor'))
                                                        .catch(error => {
                                                            console.error(error);
                                                        });
                                                </script>
                                                <div class="invalid-feedback">Please provide a description.</div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label class="col-sm-3 col-form-label"></label>
                                            <div class="col-sm-9">
                                                <div class="d-md-flex d-grid align-items-center gap-3">
												<?php if(!empty($_REQUEST['edit_id']))     
												{
											       ?>
                                                    <button type="submit" class="btn btn-primary px-4" name="update">Update</button>
												<?php }     
												else{?>
                                                   <button type="submit" class="btn btn-primary px-4" name="submit">Submit</button>
												   <?php  
												}
												   ?>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
			
                <!-- Form container for View form (This can be a table or list view of the products) -->
                               <div class="form-container" id="viewForm">
                    <h3>View Accessories</h3>
					
					
					   <h6 class="mb-0 text-uppercase">DataTable Import</h6>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example2" class="table table-striped table-bordered">
      
                    <thead class="table-light">
					
                     <tr>
					 <th>Sno</th>
                       <th>Accessory Name</th>
                       <th>Photo</th>
					   <th>Description</th>
					   <th>Action</th>
                     </tr>
                     </thead>
                     <tbody>
					 <?php         
					$inam_acess='select * from inam_accessories';
					$inam_select=mysqli_query($con,$inam_acess);
					$i='1';
					while($acessories_fetch=mysqli_fetch_assoc($inam_select))	
					{
					?>
    <tr>
	<td><?php  echo $i; ?></td>
      <td><?php echo $acessories_fetch['asscessori_name']; ?></td>
      <td><?php echo $acessories_fetch['asscessori_img']; ?></td>
      <td><?php echo $acessories_fetch['asscessori_dis']; ?></td>
	  <td>
   <a href='?edit_id=<?php echo $acessories_fetch['id'];?>' class='btn btn-info btn-sm'>Edit</a>
         <a href='?delete_id=<?php echo $acessories_fetch['id'];?>' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a>
</td>

    </tr>
                    <!-- Add your View form content here, such as a table of products or other content -->
<?php    
$i++;
					}
?>
                </div>
            </div>
            <!-- End page content-->
        </div>
        <!-- End page content wrapper-->
    </div>
    <!-- End wrapper -->

   
	
	  <!-- JS Files-->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
    <script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <!--plugins-->
    <script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
    <script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
    <script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
    <script src="assets/js/table-datatable.js"></script>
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

    <script>
        // Toggle between Insert and View form
        document.getElementById('insertBtn').addEventListener('click', function() {
            document.getElementById('insertForm').classList.add('active');
            document.getElementById('viewForm').classList.remove('active');
        });

        document.getElementById('viewBtn').addEventListener('click', function() {
            document.getElementById('viewForm').classList.add('active');
            document.getElementById('insertForm').classList.remove('active');
        });
    </script>
	
	

</body>
</html>
