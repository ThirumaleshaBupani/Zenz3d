<?php     
//	accessory_category,subaccesory_name,subaccessory_id	subaccessory_image	subaccessory_material	subaccess_size_spec	date	subaccessory_dis	status	
include('inc/dbconnection.php');
//accessoryCategory,accessoryname,subaccessoryId,subacessimg,materialGrade,sizeSpecifications,deliveryDate,editor,status
if(isset($_POST['submit']))
{
    $accessory_category=$_POST['accessoryCategory'];
	 $subaccessory_name=$_POST['accessoryname'];
	 $subaccessory_id=$_POST['subaccessoryId'];
	$subaccessory_material=$_POST['materialGrade'];
	$subaccess_size_spec=$_POST['sizeSpecifications'];
	 $date=$_POST['deliveryDate'];
	$subaccessory_dis=$_POST['editor'];
	$subaccessory_status=$_POST['status'];

	  $subaccessory_image=$_FILES['subacessimg']['name'];
	
			if(!empty($subaccessory_image))
			{
				$target='abt_imgs/';
				$image1=$target .basename($subaccessory_image);
				$type=strtolower(pathinfo($image1,PATHINFO_EXTENSION));
					if($type == "jpg" || $type == "jpeg" || $type == "png" || $type == "pneg")
					{
						 $size=$_FILES['subacessimg']['size'];
					
							if($size <= 500000)
							{
								$evn_img=$_FILES['subacessimg']['tmp_name'];
								if(move_uploaded_file($evn_img,$image1))
								{
									echo "image uploaded succesfully";
								}
									
								else
								{
									echo "could not upload image";
									exit;
								}
							}
							else{
								echo "upload image lessthan 5000kb";
								exit;
							}
					}
					else{
						echo "upload  jpeg jpg png pneg files only";
						exit;
					}
			}
			//	accessory_category,subaccesory_name,subaccessory_id	subaccessory_image	subaccessory_material	subaccess_size_spec	date	subaccessory_dis	status	
	$inam_sub_acessories="select * from inam_subaccessories where subaccessory_id='$subaccessory_id' and subaccess_size_spec='	$subaccess_size_spec' and subaccessory_dis='$subaccessory_dis'";
	$inam_subacess_cond=mysqli_query($conn,$inam_sub_acessories);
	$subacess_count=mysqli_num_rows($inam_subacess_cond);
	if($subacess_count==1)
	{
		echo "<script>alert('data alrady exist');</script>";
			header("location:insert_subaccessories.php");
	}
	else{
 $insert_subacessories="insert into inam_subaccessories(accessory_category,subaccesory_name,subaccessory_id,subaccessory_material,subaccess_size_spec	,date,subaccessory_dis,status,subaccessory_image)values('$accessory_category','$subaccessory_name',' $subaccessory_id','$subaccessory_material','$subaccess_size_spec','$date','$subaccessory_dis','$subaccessory_status','$subaccessory_image')";
	$subacess_connect=mysqli_query($conn,$insert_subacessories);
				if($subacess_connect)
				{
					
						header("location:insert_subaccessories.php?ack=1");
			    }
									
	}
	
}


///////////////////////////////////////edit query////////////////

if(!empty($_REQUEST['edit_id']))
	
{ 
   $subaccesories=$_REQUEST['edit_id'];
	 $accessories_edit=mysqli_query($conn,"select * from inam_subaccessories where subaccess_id='$subaccesories'");
	 $fetch_access=mysqli_fetch_assoc( $accessories_edit);
	
}
 //header("location:insert_subaccessories.php");

////////////////////////////////////////update query/////////////////////////

if(isset($_POST['update']))
{
    $accessory_category=$_POST['accessoryCategory'];
 
	 $subaccessory_name=$_POST['accessoryname'];
	 $subaccessory_id=$_POST['subaccessoryId'];
	$subaccessory_material=$_POST['materialGrade'];
	$subaccess_size_spec=$_POST['sizeSpecifications'];
	 $date=$_POST['deliveryDate'];
	$subaccessory_dis=$_POST['editor'];
	$subaccessory_status=$_POST['status'];
//$subaccesories=$_REQUEST['edit_id'];

	 $subaccessory_image=$_FILES['subacessimg']['name'];
	 
	
			if(!empty($subaccessory_image))
			{
				$target='abt_imgs/';
				$image1=$target .basename($subaccessory_image);
				$type=strtolower(pathinfo($image1,PATHINFO_EXTENSION));
					if($type == "jpg" || $type == "jpeg" || $type == "png" || $type == "pneg")
					{
						 $size=$_FILES['subacessimg']['size'];
					
							if($size <= 500000)
							{
								$evn_img=$_FILES['subacessimg']['tmp_name'];
								if(move_uploaded_file($evn_img,$image1))
								{
									echo "image uploaded succesfully";
									//header("location:insert_subaccessories.php");
								}
								else
								{
									echo "could not upload image";
									exit;
								}
							}
							else{
								echo "upload image lessthan 5000kb";
								exit;
							}
							
					}
					else{
						echo "upload  jpeg jpg png pneg files only";
						exit;
					}
					
			}
 $insert_subacessories = "UPDATE inam_subaccessories 
                         SET accessory_category='$accessory_category', 
                             subaccesory_name='$subaccessory_name', 
                             subaccessory_id='$subaccessory_id', 
                             subaccessory_material='$subaccessory_material', 
                             subaccess_size_spec='$subaccess_size_spec', 
                             date='$date', 
                             subaccessory_dis='$subaccessory_dis', 
                             status='$subaccessory_status', 
                             subaccessory_image='$subaccessory_image'
                            WHERE subaccess_id='$subaccesories'";
	$subacess_connect=mysqli_query($conn,$insert_subacessories);   
	header("location:insert_subaccessories.php?ack=2");			
				
}


/////////////////////////////////delete query///////////////////////
if(!empty($_REQUEST['delete_id']))
{  
   $subaccessories_delete=$_REQUEST['delete_id'];

   $accessories_delete=mysqli_query($con,"delete from inam_subaccessories where subaccess_id='$subaccessories_delete'");
 header("location:insert_subaccessories.php?ack=3"); 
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

    <title>Inam Drilling Solutions</title>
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
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
              <div class="breadcrumb-title pe-3">Subccessories</div>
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
  <div class="col-lg-8 mx-auto">
    <div class="card shadow-lg border-light rounded-3">
      <div class="card-header px-4 py-3 card-header bg-primary text-white text-center py-4">
        <h5 class="mb-0">Add Drilling SubAccessories Information</h5>
      </div>
      <div class="card-body p-4">
        <form id="accessoryForm" method="POST" action="" enctype="multipart/form-data">
		<div class="row mb-3">
            <label for="accessoryCategory" class="col-sm-3 col-form-label">Acessory Category</label>
            <div class="col-sm-9">
              <select class="form-control" id="accessoryCategory" name="accessoryCategory" required>
                <option value="" >Select Accessories</option>
               <?php 
								     
									 $select_type="select * from inam_accessories";
									 $type_con=mysqli_query($conn,$select_type);
									 if($type_con){
									 
									 while($fetch_variable=mysqli_fetch_assoc($type_con)){
								  ?>
               <option value="<?php echo $fetch_variable['accessory_id']; ?>"><?php echo $fetch_variable['asscessori_name']; ?></option>
			   <?php } }?>
			   
                <!-- Add more categories as needed -->
              </select>
            </div>
          </div>				
          <!-- Accessory Name -->

          <!-- Accessory ID -->
          <div class="row mb-3">
            <label for="accessoryname" class="col-sm-3 col-form-label">Subaccessory Name</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="accessoryname" name="accessoryname" 
			  value="<?php if(!empty($_REQUEST['edit_id'])) echo $fetch_access['subaccesory_name']; ?>" 
			  placeholder="Enter Accessory ID" required>
            </div>
          </div>
		  <!--------------------->
		      <div class="row mb-3">
            <label for="subaccessoryId" class="col-sm-3 col-form-label">Subaccessory ID</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="subaccessoryId" 
			  value="<?php if(!empty($_REQUEST['edit_id'])) echo $fetch_access['subaccessory_id']; ?>" name="subaccessoryId" placeholder="Enter Accessory ID" required>
            </div>
          </div>


          <!-- Accessory Category -->
        
            <div class="row mb-3">
				<label for="subacessimg" class="col-sm-3 col-form-label">Subaccessory Image</label>
				<div class="col-sm-9">
					<input type="file" class="form-control" id="subacessimg" name="subacessimg" accept="image/*" placeholder="Choose Product Photo"><?php if(!empty($_REQUEST['edit_id'])): ?>
					<img src="abt_imgs/<?php echo $fetch_access['subaccessory_image']; ?>" alt="Event Image" width="100">
					<?php endif; ?>
				</div>
            </div>


          <!-- Material/Grade -->
          <div class="row mb-3">
            <label for="materialGrade" class="col-sm-3 col-form-label">Material</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="materialGrade" name="materialGrade" 
			  value="<?php if(!empty($_REQUEST['edit_id'])) echo $fetch_access['subaccessory_material']; ?>"  placeholder="Enter Material" required>
            </div>
          </div>

          <!-- Size/Specifications -->
          <div class="row mb-3">
            <label for="sizeSpecifications" class="col-sm-3 col-form-label">Size/Specification</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="sizeSpecifications" value="<?php if(!empty($_REQUEST['edit_id'])) echo $fetch_access['subaccess_size_spec']; ?>"  name="sizeSpecifications" placeholder="Enter Size/Specifications" required>
            </div>
          </div>


          <!-- Date -->
          <div class="row mb-3">
            <label for="deliveryDate" class="col-sm-3 col-form-label">Date</label>
            <div class="col-sm-9">
              <input class="form-control" type="date" id="deliveryDate" value="<?php if(!empty($_REQUEST['edit_id'])) echo $fetch_access['date']; ?>"  name="deliveryDate" required>
            </div>
          </div>
		  
		  
		  <div class="row mb-3">
                        <label for="input35" class="col-sm-3 col-form-label">Discription</label>
                        <div class="col-sm-9">
                          <script src="https://cdn.ckeditor.com/ckeditor5/11.0.1/classic/ckeditor.js"></script>


    <textarea name="editor" id="editor" rows= "4" required>
	<?php if(!empty($_REQUEST['edit_id'])) echo $fetch_access['subaccessory_dis']; ?>
        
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

       

          <!-- Status -->
          <div class="row mb-3">
            <label for="status" class="col-sm-3 col-form-label">Status</label>
            <div class="col-sm-9">
              <select class="form-control" id="status" name="status" required>
                <option value="active" <?php if (!empty($_REQUEST['edit_id']) && $fetch_access['status'] == 'active') echo 'selected'; ?> >Active</option>
                <option value="inactive" <?php if (!empty($_REQUEST['edit_id']) && $fetch_access
				['status'] == 'inactive') echo 'selected'; ?> >Inactive</option>
              </select>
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
  
  <!------------------View------------------->
  
   <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3"> view 
			Accessories</div>
            <div class="ps-3">
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0 align-items-center">
                  <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page">View</li>
                </ol>
              </nav>
            </div>
            <div class="ms-auto">
              <div class="btn-group">
                <!-- Insert Button -->
               
                <button type="button" class="btn btn-outline-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                  <span class="visually-hidden">Toggle Dropdown</span>
                </button>
                <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end">
                  <a class="dropdown-item" href="javascript:;">Action</a>
                  <a class="dropdown-item" href="javascript:;">Another action</a>
                  <a class="dropdown-item" href="javascript:;">Something else here</a>
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item" href="javascript:;">Separated link</a>
                </div>
              </div>
            </div>
          </div>
          <!--end breadcrumb-->
            
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example2" class="table table-striped table-bordered">
                    <thead>
                      <tr>
					    <th>Sno</th>
                        <th>Accessory Name</th>
                        <th>Subaccessory_Name</th>
                        <th>Subaccessory_ID</th>
                        <th>Material</th>
                        <th>Size(Specifications)</th>
                        <th>Date</th>
                        <th>Description</th>
						<th>Subaccessory_Image</th>
                        <th>Status</th>
                        <th>Action</th> 
                      </tr>
                    </thead>
                    <tbody>
					<?php          
								
								$subaccesories_insert='select * from inam_subaccessories';
								$accesories_connection=mysqli_query($conn,$subaccesories_insert);
								$i='1';
								while($fetch_subaccessories=mysqli_fetch_assoc($accesories_connection))
								{
								?>
                      <tr>
                       <td><?php echo $i;  ?></td>					  
                        <td><?php echo $fetch_subaccessories['accessory_category']; ?></td>
                        <td><?php echo $fetch_subaccessories['subaccesory_name']; ?></td>
                        <td><?php echo $fetch_subaccessories['subaccessory_id']; ?></td>
                        <td><?php echo $fetch_subaccessories['subaccessory_material']; ?></td>
                        <td><?php echo $fetch_subaccessories['subaccess_size_spec']; ?></td>
                        <td><?php echo $fetch_subaccessories['date']; ?></td>
						 <td><?php echo $fetch_subaccessories['subaccessory_dis']; ?></td>
                        <td><img src="abt_imgs/<?php echo $fetch_subaccessories['subaccessory_image']; ?>" alt="Event Image" width="100"></td>
						 <td><?php echo $fetch_subaccessories['status']; ?></td>
                        <td>
                           <a href='?edit_id=<?php echo $fetch_subaccessories['subaccess_id'];?>' class='btn btn-info btn-sm'>Edit</a>
         <a href='?delete_id=<?php echo $fetch_subaccessories['subaccess_id'];?>' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a>
                        </td>
                      </tr>
					  <?php    
					  $i++;
				    	}
					  ?>
                    </tbody>
                  </table>
                </div>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
		setTimeout(function(){window.location='insert_subaccessories.php';},3000);
			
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
	{ ?>
    
	  <script>
	  $(document).ready(function(){
		  swal.fire({
			  
			  title:'Success!',
			  text:'Data Updated Succesfully',
			  icon:'',
			  confirmButton:'Okay'
		  
		  });
		  SetTimeout(function(){window.location='insert_subaccessories.php';},3000);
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
	{ ?>
    
	  <script>
	  $(document).ready(function(){
		  swal.fire({
			  
			  title:'Success!',
			  text:'Data Deleted Succesfully',
			  icon:'',
			  confirmButton:'Okay'
		  
		  });
		  SetTimeout(function(){window.location='insert_subaccessories.php';},3000);
	  });
	  </script>
		<?php
	}
}

?>


  </body>
</html>
   
