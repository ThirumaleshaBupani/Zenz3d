<?php
//id	product_id	product_type	product_name	sub_product_type	subproduct_id	subproduct_name	subproduct_img	subproduct_status	date	key_features	subproduct_disc	Address	addedby	updatedby	last_added_by	last_updated_by	date_time

include('dbconnection.php');
if(isset($_POST['submit2']))
{
	
    $product_type=$_POST['producttype'];
	$product_name=$_POST['productname'];
	 $sub_product_type=$_POST['subproduct'];
	 $sub_product_id=$_POST['subproductid'];
	$subproduct_name=$_POST['subproductname'];
	 $subproduct_status=$_POST['productStatus'];
	 $date=$_POST['date'];
	 $key_features=$_POST['keyfeatures'];
	 $subproduct_dis=$_POST['editor'];
	$address=$_POST['address'];
	
	$sub_products="select * from inam_subproducts where subproduct_id='$sub_product_id' and subproduct_name='$subproduct_name'";
	$products_connect=mysqli_query($con,$sub_products);
	$count=mysqli_num_rows($products_connect);
	
	 $subproduct_image=$_FILES['img']['name'];
	 
	 if (!empty($subproduct_image)) {
        // Ensure the directory exists
        $target = 'abt_imgs/';
        $img1 = $target . basename($subproduct_image);
        
        // Get the file extension
        $type = strtolower(pathinfo($img1, PATHINFO_EXTENSION));
        
        // Validate file type
        if ($type == "jpg" || $type == "jpeg" || $type == "png" || $type == "pneg") {
            $size = $_FILES['img']['size'];
            
            // Validate file size (<= 500KB)
            if ($size <= 500000) {
                // Get the temporary file name
                $tempa = $_FILES['img']['tmp_name'];
                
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
	
	if($count==1)
	{
		$message=" This Data Aready Exist in the Database";
		echo "<script>alert('$message');</script>";
	}
	else{
	$insert_subproducts="insert into inam_subproducts(product_type,product_name,sub_product_type,subproduct_id,subproduct_name,subproduct_img,subproduct_status,date,key_features,subproduct_disc,Address)values
	('$product_type','$product_name','$sub_product_type','$sub_product_id','$subproduct_name',' $subproduct_image','$subproduct_status','$date','$key_features','$subproduct_dis','$address')";
	$sub_connec=mysqli_query($con,$insert_subproducts); 
       if($sub_connec)
	   {
		   $message="Data Succesfully Inserted into Database";
		   echo "<script>alert('$message');</script>";
		   header("location:insert_subproducts.php");
	   }
      else {
		  $message="check the database connection";
		  echo "<script>alert('$message');</script>";
		  header("location:insert_subproducts.php");
	  }		  
	}
   
}
///////////////////////////edit/////////////////////
if(!empty($_REQUEST['edit_id']))
{

     $edit_subproducts=$_REQUEST['edit_id'];
	$edit_sub=mysqli_query($con,"select * from inam_subproducts where id='$edit_subproducts'");
	$edit_products=mysqli_fetch_assoc($edit_sub);
	header("lacation:insert_subproducts.php");	
}
//////////////////deletequery////////////////
 if(!empty($_REQUEST['delete_id']))
 {
	 $delete_id=$_REQUEST['delete_id'];
	 $delete_subproducts=mysqli_query($con,"delete from  inam_subproducts where id='$delete_id'");
	 //header("location:insert_subproducts.php");
 }

////////////////////////////update query//////////////////

if(isset($_POST['update']))
{
	
     $product_type=$_POST['producttype'];
	 $product_name=$_POST['productname'];
	 $sub_product_type=$_POST['subproduct'];
	 $sub_product_id=$_POST['subproductid'];
	 $subproduct_name=$_POST['subproductname'];
	 $subproduct_status=$_POST['productStatus'];
	 $date=$_POST['date'];
	 $key_features=$_POST['keyfeatures'];
	 $subproduct_dis=$_POST['editor'];
	 $address=$_POST['address'];
     $subproduct_image=$_FILES['img']['name'];
	
	$sub_products="update inam_subproducts set product_type=' $product_type',product_name=' $product_name',sub_product_type='$sub_product_type',
	subproduct_id='$sub_product_id',subproduct_name='$subproduct_name',subproduct_img='$subproduct_image',subproduct_status='$subproduct_status',
	date='$date',key_features='$key_features',subproduct_disc=' $subproduct_dis',	Address	=' $address'";
	$subproducts_connect=mysqli_query($con,$sub_products);
	if($subproducts_connect)
	{
		echo "<script>alert('Data inserted Sucessfully');</script>";
		header("location:insert_subproducts.php");
	}
	else{
		echo "<script>alert('check the data base connection')</script>";
		header("location:insert_subproducts.php");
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
    <title>Inam-Drilling-Solutions</title>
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
                    <div class="breadcrumb-title pe-3">Sub-Products</div>
                   
                  <!---  <div class="ms-auto">
                        <div class="btn-group toggle-btns">
                            <button type="button" class="btn btn-outline-primary" id="insertBtn">Insert</button>
                            <button type="button" class="btn btn-outline-primary" id="viewBtn">View</button>
                        </div>
                    </div>---->
                </div>
            <!--end breadcrumb-->
			
			  <div class="form-container" id="viewForm">
                    <h3>insert  Sub-Products</h3>
            <div class="row">
             <div class="col-lg-8 mx-auto">
                <div class="card shadow-lg border-light rounded-3">
                  <div class="card-header px-4 py-3 card-header bg-primary text-white text-center py-4">
                    <h5 class="mb-0">Subproducts Information</h5>
                  </div>
                  <div class="card-body p-4">
                    <form id="jQueryValidationForm" method="POST" action="" enctype="multipart/form-data">
					
					<div class="row mb-3">
							<label for="input35" class="col-sm-3 col-form-label">Product Type</label>
							<div class="col-sm-9">
							 <select class="form-control" id="producttype" name="producttype" >
								  <option value="">Select Product Type</option>
								  <?php 
								     
									 $select_type="select * from inam_products";
									 $type_con=mysqli_query($con,$select_type);
									 if($type_con){
									 
									 while($fetch_variable=mysqli_fetch_assoc($type_con)){
								  ?>
								  
								  <option value="<?php echo $fetch_variable['id']; ?>"><?php echo $fetch_variable['product_type']; ?></option>
									 <?php } }?>
								</select>
							</div>
						</div>
						
					<div class="row mb-3">
                        <label for="input35" class="col-sm-3 col-form-label">Product Name</label>
                        <div class="col-sm-9">
						<select class="form-control" id="productname" name="productname">
                          <option value="">Select Product Name</option>
						  <?php  
						  
						  
									 $select_type="select * from inam_products ";
									 $type_con=mysqli_query($con,$select_type);
									 if( $type_con){
									 
									 while($fetch=mysqli_fetch_assoc($type_con)){
						  
						  ?>
						   <option value="<?php echo $fetch['id']; ?>"><?php echo $fetch['product_name']; ?></option>
									 <?php   }  }   ?>
						   </select>
                        </div>
                      </div>
					  
					   
					  <div class="row mb-3">
                        <label for="input35" class="col-sm-3 col-form-label">Subproduct</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="serviceType" name="subproduct" value="<?php if(!empty($_REQUEST['edit_id'])) echo $edit_products['sub_product_type']; ?>" required>
                            
                        </div>
						
                      </div>
                      <div class="row mb-3">
                        <label for="input35" class="col-sm-3 col-form-label">Subproduct Id</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" id="input35" name="subproductid" value="<?php if(!empty($_REQUEST['edit_id'])) echo $edit_products['subproduct_id']; ?>" placeholder="Enter Your Product Id">
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="input36" class="col-sm-3 col-form-label">Subproduct Name</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" id="input36" name="subproductname" placeholder="Enter Your Product Name" value="<?php if(!empty($_REQUEST['edit_id'])) echo $edit_products['subproduct_name']; ?>">
                        </div>
                      </div>
                     <div class="row mb-3">
    <label for="productPhoto" class="col-sm-3 col-form-label">Subproduct Image</label>
    <div class="col-sm-9">
        <input type="file" class="form-control" id="img" name="img" accept="image/*" placeholder="Choose Product Photo" value="<?php if(!empty($_REQUEST['edit_id'])) echo $edit_products['subproduct_img']; ?>">
    </div>
</div>

<div class="row mb-3">
    <label for="productStatus" class="col-sm-3 col-form-label">Subproduct Status</label>
    <div class="col-sm-9">
        <select class="form-control" id="productStatus" name="productStatus">
            <option value="active" <?php if (!empty($_REQUEST['edit_id']) && $edit_products['subproduct_status'] == 'active') echo 'selected'; ?>>Active</option>
            <option value="inactive" <?php if (!empty($_REQUEST['edit_id']) && $edit_products['subproduct_status'] == 'inactive') echo 'selected'; ?>in>Inactive</option>
        </select>
    </div>
</div>

                      <div class="row mb-3">
                        <label for="input38" class="col-sm-3 col-form-label">Date</label>
                        <div class="col-sm-9">
                           <input class="result form-control" type="text" id="date"  name="date" value="<?php if(!empty($_REQUEST['edit_id'])) echo $edit_products['date']; ?>"  placeholder="Date Picker...">
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="input38" class="col-sm-3 col-form-label">Key Features</label>
                        <div class="col-sm-9">
                          <textarea class="form-control" id="input38" name="keyfeatures" placeholder="Keyfeatures">
						   <?php if(!empty($_REQUEST['edit_id'])) echo $edit_products['key_features']; ?>
						  </textarea>
                        </div>
                      </div>
					  <div class="row mb-3">
                        <label for="input35" class="col-sm-3 col-form-label">Discription</label>
                        <div class="col-sm-9">
                          <script src="https://cdn.ckeditor.com/ckeditor5/11.0.1/classic/ckeditor.js"></script>


    <textarea name="editor" id="editor" rows= "4" required>
	<?php if(!empty($_REQUEST['edit_id'])) echo $edit_products['subproduct_disc']; ?>
       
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
                     
                      <div class="row mb-3">
                        <label for="input40" class="col-sm-3 col-form-label">Address</label>
                        <div class="col-sm-9">
                          <textarea class="form-control" id="input40" name="address" rows="3" placeholder="Address">
						  <?php if(!empty($_REQUEST['edit_id'])) echo $edit_products['Address']; ?>
						  </textarea>
                        </div>
                      </div>
                      <div class="row">
                        <label class="col-sm-3 col-form-label"></label>
                        <div class="col-sm-9">
                          <div class="d-md-flex d-grid align-items-center gap-3">
						  <?php if(!empty($_REQUEST['edit_id'])) {?>
						   <button type="submit" class="btn btn-primary px-4" name="update">Update</button>
						  <?php }else{?>
                            <button type="submit" class="btn btn-primary px-4" name="submit2">Submit</button>
						  <?php }?>
                          </div>
                        </div>
                      </div>
                    </form>
    
                  </div>
                </div>
              </div>
            </div>
			
			<!----------------------------------Table--------------------------------------->
			
          <!--start breadcrumb-->
          <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Sub-Products</div>
            <div class="ps-3">
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0 align-items-center">
                  <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a></li>
                  <li class="breadcrumb-item active" aria-current="page">Insert & View</li>
                </ol>
              </nav>
            </div>
          </div>
          <!--end breadcrumb-->

        
          
          <!-- View Subproducts Section -->
           <h6 class="mb-0 text-uppercase">View Subproducts</h6>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example2" class="table table-striped table-bordered">
                
                    <thead class="table-light">
                      <tr>
					   <th>Sno</th>
                        <th>product_type</th>
                        <th>product_type</th>
                        <th>sub_product_type</th>
                        <th>subproduct_id</th>
                        <th>subproduct_name</th>
                        <th>subproduct_img</th>
                        <th>Status</th>
                        <th>date</th>
                        <th>KeyFeatures</th>
						<th>subproduct_disc</th>
				        <th>Address</th>
						<th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
					<?php     
           
		         $fetch_contact=('select * from inam_subproducts');
				 $fetch_con=mysqli_query($con,$fetch_contact);
				 $fetch=mysqli_fetch_assoc($fetch_con);
				 $i='1';
				 while($res=mysqli_fetch_assoc($fetch_con))
				 { ?>

                      <tr>
					   <td><?php echo $i;  ?></td>
                        <td><?php echo $res['product_type']; ?></td>
                        <td><?php echo $res['product_name'] ;?></td>
                        <td><?php echo $res['sub_product_type']; ?></td>
                        <td><?php echo $res['subproduct_id']; ?></td>
                        <td><?php echo $res['subproduct_name']; ?></td>
                        <td><?php echo $res['subproduct_img']; ?></td>
						<td>
                          <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault">
                            <label class="form-check-label" for="flexSwitchCheckDefault"></label>
                          </div>
                        </td>
						<td><?php echo $res['date']; ?></td>
						<td><?php echo $res['key_features']; ?></td>
						<td><?php echo $res['subproduct_disc']; ?></td>
						<td><?php echo $res['Address']; ?></td>
                        <td>
                         
         <a href='?edit_id=<?php echo $res['id'];?>' class='btn btn-info btn-sm'>Edit</a>
         <a href='?delete_id=<?php echo $res['id'];?>' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a>
                        </td>
                      </tr>
				 <?php   $i++; } ?>
                      <!-- Add more rows as needed -->
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>



          </div>
          <!-- end page content-->
         </div>
         


         <!--Start Back To Top Button-->
		     <a href="javaScript:;" class="back-to-top"><ion-icon name="arrow-up-outline"></ion-icon></a>
         <!--End Back To Top Button-->
  
         <!--start switcher-->
         <div class="switcher-body">
          <button class="btn btn-primary btn-switcher shadow-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasScrolling" aria-controls="offcanvasScrolling"><ion-icon name="color-palette-sharp" class="me-0"></ion-icon></button>
          <div class="offcanvas offcanvas-end shadow border-start-0 p-2" data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1" id="offcanvasScrolling">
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
              <hr/>
              <h6 class="mb-0">Header Colors</h6>
              <hr/>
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
    <link href="assets/plugins/datatable/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
	<script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
    <script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
    <script src="assets/js/table-datatable.js"></script>
		    <link href="assets/plugins/datetimepicker/css/classic.css" rel="stylesheet" />
	  <link href="assets/plugins/datetimepicker/css/classic.time.css" rel="stylesheet" />
	  <link href="assets/plugins/datetimepicker/css/classic.date.css" rel="stylesheet" />
	  <link rel="stylesheet" href="assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.min.css">
	  <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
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

    <!-- Main JS-->
    <script src="assets/js/main.js"></script>


  </body>
</html>