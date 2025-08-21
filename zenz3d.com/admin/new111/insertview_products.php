
<?php            
 include('dbconnection.php');
 
 /////////////////////////insert query/////////////////////////////
 
 if(isset($_POST['submit']))
 { 
	$product_type=$_POST['name'];
    $product_name=$_POST['productname'];	
	$product_dispriction=$_POST['editor'];
	$product_image=$_FILES['productPhoto']['name'];
	

//id	product_type	product_name	product_img	product_discription	addedby	updatedby	last_added_by	last_updated_by	time_date	

	$product_select="select * from inam_products where product_name='$product_name' and product_discription='$product_dispriction'";
	$select_con=mysqli_query($con,$product_select);
	$increment=mysqli_num_rows($select_con);
if($increment==1)
{
	echo "Data Aready Exist in database";
}
else{
 $insert_products="INSERT into inam_products (product_type,product_name,product_discription)values('$product_type','$product_name','$product_dispriction')";

   $product_con=mysqli_query($con,$insert_products);
        if ($product_con) {   
            header("Location:insertview_products.php"); 
            exit; 
        } else {
            $message = "Error inserting data";
            echo "<script>alert('$message');</script>";				
        }
} 
 }

 /////////////////////edit quety/////////////////////////
 
 if(!empty($_REQUEST['edit_id']))
 {
	 $edit=$_REQUEST['edit_id'];
      $edit_con=mysqli_query($con,"select * from inam_products where id='$edit'");
	  $res=mysqli_fetch_assoc($edit_con);  
	  header("location:insertview_products.php");
 }
//////////////////////////delete query//////////////////////
 if(!empty($_REQUEST['delete_id']))
 {
	 $delete=$_REQUEST['delete_id'];
	 $delete_con=mysqli_query($con,"DELETE from  inam_products where id='$delete'");
	 $result=mysqli_fetch_assoc($delete_con);
 }
 
 //////////////////////////update qrery//////////////////////////////////
 
  if(isset($_POST['update']))
 { 
	$product_type=$_POST['name'];
    $product_name=$_POST['productname'];	
	$product_dispriction=$_POST['editor']; 
  $update_user="UPDATE inam_products set  product_type='$product_type',product_name='$product_name',product_discription='$product_dispriction'";
  $row=mysqli_query($con,$update_user);
 if($row)
 {
	 
	 $message="Updated sucessfully";
	 echo "<script>alert('$message');</script>";
 }
 else{
	 echo "failed to update";
 }
  header("location:insertview_products.php");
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

    <title>Inam-Drilling-Solutions</title>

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
                    <div class="breadcrumb-title pe-3">Products</div>
                   
                    <div class="ms-auto">
                        <div class="btn-group toggle-btns">
						    <button type="button" class="btn btn-outline-primary" id="viewBtn">View</button>
                            <button type="button" class="btn btn-outline-primary" id="insertBtn">Insert</button>
                            <!-----<button type="button" class="btn btn-outline-primary" id="viewBtn">View</button>--->
                        </div>
                    </div>
                </div>
                <!-- End breadcrumb -->

                <!-- Form container for Insert form -->
                <div class="form-container " id="insertForm">
                    <div class="row">
                        <div class="col-lg-8 mx-auto">
                            <div class="card shadow-lg border-light rounded-3">
                                <div class="card-header px-4 py-3 card-header bg-primary text-white text-center py-4">
                                    <h5 class="mb-0">Products Information</h5>                                </div>
                                <div class="card-body p-4">
                                    <form id="jQueryValidationForm" method="POST" action="">
                                        <div class="row mb-3">
                                            <label for="input35" class="col-sm-3 col-form-label">Product</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="input35" name="name"  value="<?php if(!empty($_REQUEST['edit_id'])) echo $res['product_type'];   ?>" placeholder="Enter Your Product">
                                            </div>
                                        </div>
                                        
                                        <div class="row mb-3">
    <label for="input36" class="col-sm-3 col-form-label">Product Name</label>
    <div class="col-sm-9">
       <input type="text" class="form-control" id="input36" name="productname" value="<?php if(!empty($_REQUEST['edit_id'])) echo $res['product_name']; ?>" placeholder="Enter Your Product Name" autocomplete="off">

    </div>
</div>

                                        <div class="row mb-3">
                                            <label for="productPhoto" class="col-sm-3 col-form-label">Product Photo</label>
                                            <div class="col-sm-9">
                                                <input type="file" class="form-control" id="productPhoto" name="productPhoto" accept="image/*" placeholder="Choose Product Photo">
                                            </div>
                                        </div>

                                      
                                        <div class="row mb-3">
                                            <label for="input35" class="col-sm-3 col-form-label">Description</label>
                                            <div class="col-sm-9">
                                                <script src="https://cdn.ckeditor.com/ckeditor5/11.0.1/classic/ckeditor.js"></script>
                                                <textarea name="editor" id="editor" rows="4" required>
												<?php 
												  if(!empty($_REQUEST['edit_id'])) echo $res['product_discription'];
												?>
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
                                                    <?php 
				if(!empty($_REQUEST['edit_id']))
				{?>
			<button type="submit" id="update" name="update" class="btn btn-primary px-4">Update</button>
				<?php }else{ ?>
                  <button type="submit" id="submit" name="submit" class="btn btn-primary px-4">Submit</button>
				<?php } ?>
                                                    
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
                                   <div class="form-container active" id="viewForm">
                    <h3>View Products</h3>
					
					
					   <h6 class="mb-0 text-uppercase">DataTable Import</h6>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">	
							<table id="example2" class="table table-striped table-bordered">
							
                    <thead class="table-light">
                     <tr>
					 <th>Sno</th>
                       <th>Product</th>
                       <th>Photo</th>
					   <th>Product Name</th>
					   <th>Description</th>
					   <th>Action</th>
                     </tr>
                     </thead>
                     <tbody>
					 
					 	<?php     
												
						////////////////////////fetech query//////////////////////
						
						 $product_fetech=('select * from inam_products order by id');
						 $product_con=mysqli_query($con, $product_fetech);
                         $i='1';
						 while($result=mysqli_fetch_assoc($product_con))
						 {
						?>	
	 <tr>
	 <td><?php echo $i;?></td>
      <td><?php echo $result['product_type']; ?></td>
      <td><img src="assets/images/products/drill_rig.jpg" alt="Hydraulic Drilling Rig" class="img-fluid" width="100"></td>
      <td><?php echo $result['product_name']; ?></td>
      <td><?php echo $result['product_discription'];  ?></td>
	  <td>
         <a href='?edit_id=<?php echo $result['id'];?>' class='btn btn-info btn-sm'>Edit</a>
         <a href='?delete_id=<?php echo $result['id'];?>' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a>
      </td>

 </tr>
 <?php 
 $i++;
 }
 ?> 
 </tbody>
</table>
	
	
                    <!-- Add your View form content here, such as a table of products or other content -->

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
