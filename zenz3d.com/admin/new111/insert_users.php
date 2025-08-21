
<?php  

include('dbconnection.php');
/////////////////////Insert////////////////
if(isset($_POST['submit'])){
$name=$_POST['name'];
$contact=$_POST['phone'];                        	//user_name;user_phno;user_username;user_email_id;user_password;user_designation;	user_gender
                                                							 //user_adhar_number;user_pancard_number;user_address												
$username=$_POST['username'];
$email_id=$_POST['email'];
$password=$_POST['password'];
$designation=$_POST['designation'];
$gender=$_POST['gender'];
$adhar_no=$_POST['adhar'];
$pancard_no=$_POST['pancard'];
$address=$_POST['address'];

 $select_user="select * from inam_users where user_name='$username' and user_phno='$contact' and user_email_id='$email_id' and user_password='$password'";

$select_conn=mysqli_query($con,$select_user);
 $ucount=mysqli_num_rows($select_conn);
if ($ucount>0){
	$message="User Already Exist";
	
	echo "<script>alert('$message');</script>";
}
else{

$insert_users="INSERT INTO inam_users(user_name,user_phno,user_username,user_email_id,user_password,user_designation,user_gender,user_adhar_number,user_pancard_number,user_address)

values('$name','$contact','$username','$email_id','$password','$designation','$gender','$adhar_no','$pancard_no','$address')";	
		
$users_conn=mysqli_query($con,$insert_users);
  if($users_conn)
  {
	   header("Location:insert_users.php"); 
	   exit;
  }else {
            $message = "Error inserting data";
            echo "<script>alert('$message');</script>";
        }
} 
  
}
	
/////////////////////////////////////////edit query////////////

if(!empty($_REQUEST['edit_id'])) 
 {
	 $edit_id=$_REQUEST['edit_id'];  
	 $select_edit_id=mysqli_query($con,"select * from inam_users where id='$edit_id'") or die(mysqli_error($con));
	 $con_edit=mysqli_fetch_array($select_edit_id);	 
	
	
 }
 
 /////////////////////////////////Delete Query//////////////////
 
 if(!empty($_REQUEST['delete_id']))
 {
	 $delete_id=$_REQUEST['delete_id'];
	 $select_delete_id=mysqli_query($con,"DELETE from inam_users where id='$delete_id'");
	 if( $select_delete_id)
	 {
		 $message="Deleted Sucessfully ";
		 echo "<script>alert('$message');</script>";
	 }
	 else
	 {
		 echo "check the connection to delete ";
	 } 
	  header("location:insert_users.php");
 }
////////////////////////////////////////update query/////////////////////

if(isset($_POST['update'])){
$name=$_POST['name'];
$contact=$_POST['phone'];                        	//user_name;user_phno;user_username;user_email_id;user_password;user_designation;	user_gender
                                                							 //user_adhar_number;user_pancard_number;user_address												
$username=$_POST['username'];
$email_id=$_POST['email'];
$password=$_POST['password'];
$designation=$_POST['designation'];
$gender=$_POST['gender'];
$adhar_no=$_POST['adhar'];
$pancard_no=$_POST['pancard'];
$address=$_POST['address'];
  $edit_id=$_REQUEST['edit_id'];  
  $update_user="UPDATE inam_users set  user_name='$name',user_phno='$contact',user_username='$username',user_email_id='$email_id',user_password='$password',user_designation='$designation',user_gender='$gender',user_adhar_number='$adhar_no',user_pancard_number='$pancard_no',user_address='$address' where id='$edit_id'";
  $up_dat=mysqli_query($con,$update_user);
 if( $up_dat)
 {
	 
	 $message="Updated sucessfully";
	 echo "<script>alert('$message');</script>";
 }
 else{
	 echo "failed to update";
 }
  header("location:insert_users.php");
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
	 include('header.php'); 
     include('sidebar.php');
	 ?>

        <!-- start page content wrapper-->
        <div class="page-content-wrapper">
          <!-- start page content-->
         <div class="page-content">

             <!--start breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
              <div class="breadcrumb-title pe-3">Users</div>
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


          
    
           <div class="container mt-5">
  <div class="row">
    <div class="col-lg-8 mx-auto">
      <div class="card shadow-lg border-light rounded-3">
        <div class="card-header bg-primary text-white text-center py-3 ">
          <h5 class="mb-0">User Information Form</h5>
        </div>
        <div class="card-body p-4">
          <form  id="jQueryValidationForm"  method="POST" action="">
            <div class="row mb-3">
              <label for="input35" class="col-sm-3 col-form-label">Name</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" id="input35" name="name" value="<?php if(!empty($_REQUEST['edit_id'])) echo $con_edit['user_name'];   ?>" placeholder="Enter Your Name" required>
              </div>
            </div>

            <div class="row mb-3">
              <label for="input36" class="col-sm-3 col-form-label">Phone No</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" id="input36" name="phone" value="<?php if(!empty($_REQUEST['edit_id'])) echo $con_edit['user_phno'];   ?>" placeholder="Phone No" required pattern="^[0-9]{10}$">
                <small class="text-muted">Enter a 10-digit phone number</small>
              </div>
            </div>

            <div class="row mb-3">
              <label for="input37" class="col-sm-3 col-form-label">Username</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" id="username" name="username" value="<?php if(!empty($_REQUEST['edit_id'])) echo $con_edit['user_username'];   ?>" placeholder="Username" required>
              </div>
            </div>

            <div class="row mb-3">
              <label for="input37" class="col-sm-3 col-form-label">Email Address</label>
              <div class="col-sm-9">
                <input type="email" class="form-control" id="input37" name="email" value="<?php if(!empty($_REQUEST['edit_id'])) echo $con_edit['user_email_id'];   ?>" placeholder="Email Address" required>
              </div>
            </div>

            <div class="row mb-3">
              <label for="input38" class="col-sm-3 col-form-label">Choose Password</label>
              <div class="col-sm-9">
                <input type="password" class="form-control" id="input38" name="password" value="<?php if(!empty($_REQUEST['edit_id'])) echo $con_edit['user_password'];   ?>" placeholder="Choose Password" required minlength="6">
              </div>
            </div>

            <div class="row mb-3">
              <label for="input38" class="col-sm-3 col-form-label">Confirm Password</label>
              <div class="col-sm-9">
                <input type="password" class="form-control" id="input39" name="confirm_password" value="<?php if(!empty($_REQUEST['edit_id'])) echo $con_edit['user_password'];   ?>" placeholder="Confirm Password" required>
              </div>
            </div>

            <!-- Designation Field -->
            <div class="row mb-3">
              <label for="input40" class="col-sm-3 col-form-label">Designation</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" id="input40" name="designation"   value="<?php if(!empty($_REQUEST['edit_id'])) echo $con_edit['user_designation'];   ?>" placeholder="Enter Designation" required>
              </div>
            </div>

            <!-- Gender Field -->
            
			<div class="row mb-3">
  <label for="gender" class="col-sm-3 col-form-label">Gender</label>
  <div class="col-sm-9">
    <select class="form-control" id="gender" name="gender" required>
      <option value="">Select Gender</option>
      <option value="male" <?php if (!empty($_REQUEST['edit_id']) && $con_edit['user_gender'] == 'male') echo 'selected'; ?>>Male</option>
      <option value="female" <?php if (!empty($_REQUEST['edit_id']) && $con_edit['user_gender'] == 'female') echo 'selected'; ?>>Female</option>
      <option value="other" <?php if (!empty($_REQUEST['edit_id']) && $con_edit['user_gender'] == 'other') echo 'selected'; ?>>Other</option>
    </select>
  </div>
</div>

            <!-- Adhar Number Field -->
            <div class="row mb-3">
              <label for="input41" class="col-sm-3 col-form-label">Adhar Number</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" id="input41" name="adhar" value="<?php if(!empty($_REQUEST['edit_id'])) echo $con_edit['user_adhar_number'];   ?>" placeholder="Enter Adhar Number" required pattern="^\d{12}$">
                <small class="text-muted">Enter a valid 12-digit Adhar Number</small>
              </div>
            </div>

            <!-- Pancard Field -->
            <div class="row mb-3">
              <label for="input42" class="col-sm-3 col-form-label">Pancard Number</label> 
              <div class="col-sm-9">
                <input type="text" class="form-control" id="input42" name="pancard" value="<?php if(!empty($_REQUEST['edit_id'])) echo $con_edit['user_pancard_number'];   ?>" placeholder="Enter Pancard Number" required pattern="^[A-Z]{5}[0-9]{4}[A-Z]{1}$">
                <small class="text-muted">Enter a valid Pancard (e.g., ABCDE1234F)</small>
              </div>
            </div>

            <!-- Address Field -->
			       <div class="row mb-3">
  <label for="input43" class="col-sm-3 col-form-label">Address</label>
  <div class="col-sm-9">
    <textarea class="form-control" id="input43" name="address" rows="3" placeholder="Enter Address" required>
      <?php 
        if (!empty($_REQUEST['edit_id'])) {
          echo $con_edit['user_address']; 
        }
      ?>
    </textarea>
  </div>
</div>

           

            <!-- Submit and Reset Buttons -->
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
<!---------------------------Table view----------------------------->
  
               <!--start breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
              <div class="breadcrumb-title pe-3">Users</div>
              <div class="ps-3">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb mb-0 p-0 align-items-center">
                    <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Users List</li>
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


            <h6 class="mb-0 text-uppercase">View Users List</h6>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
					  
					  
					  <table id= "example2" class="table table-striped table-bordered">
  <thead>
    <tr>
      <th>Sr no</th>
      <th>Name</th>
      <th>Phone No</th>
      <th>Username</th>
	  <th>Password</th>
      <th>Email</th>
      <th>Designation</th>
      <th>Gender</th>
      <th>AdharCard</th>
      <th>Pancard</th>
      <th>Address</th>
      <th>Action</th>
    </tr>
  </thead>
  <!---------------------------------Fetching query--------------------------------------------->
  <tbody>
  <?php        
	  $fetch_user=('select  * from inam_users');
	  $fetch_con=mysqli_query($con,$fetch_user);
	  $i='1';
	  while($result=mysqli_fetch_assoc($fetch_con)){
	  ?>  
    <tr>
      <td><?php echo $i; ?></td>
      <td>
        <div class="d-flex align-items-center gap-3 cursor-pointer">
          <img src="assets/images/avatars/01.png" class="rounded-circle" width="44" height="44" alt="">
          <div class="">
            <p class="mb-0"><?php echo $result['user_name'];?></p>
          </div>
        </div>
      </td>
      <td><?php echo $result['user_phno']; ?></td>
      <td><?php echo $result['user_username']; ?></td>
      <td><?php echo $result['user_password']; ?></td>
      <td><?php echo $result['user_email_id'];?></td>
      <td><?php echo $result['user_designation'];   ?></td>
      <td><?php echo $result['user_gender']; ?></td>
      <td><?php echo $result['user_adhar_number'];?></td>
      <td><?php echo $result['user_pancard_number'];?></td>
	   <td><?php echo $result['user_address'];?></td>
<td>
   <a href='?edit_id=<?php echo $result['id'];?>' class='btn btn-info btn-sm'>Edit</a>
   <a href='?delete_id=<?php echo $result['id'];?>' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a>
</td>
    </tr>
	<?php 
	$i++;
	
	  }?>
	  
  </tbody>
</table>
  </tbody>
</table>  
                </div>
              </div>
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
    <script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
    <script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
    <script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
    <script src="assets/js/table-datatable.js"></script>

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
		
		
		
		$(document).ready(function() 
		{
  $("#jQueryValidationForm").submit(function(e) {
    e.preventDefault(); // Prevent form submission to show validation

    // Clear previous error messages
    $('.form-control').removeClass('is-invalid');
    
    var isValid = true;

		// Name Validation
		if ($("#input35").val() === "") {
		  $("#input35").addClass('is-invalid');
		  isValid = false;
		}

		// Phone Validation (10 digits)
		var phonePattern = /^[0-9]{10}$/;
		if (!phonePattern.test($("#input36").val())) {
		  $("#input36").addClass('is-invalid');
		  isValid = false;
		}

		// Email Validation
		var email = $("#input37").val();
		if (!email.match(/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/)) {
		  $("#input37").addClass('is-invalid');
		  isValid = false;
		}

		// Password Validation
		if ($("#input38").val().length < 6) {
		  $("#input38").addClass('is-invalid');
		  isValid = false;
		}

		// Confirm Password Validation
		if ($("#input38").val() !== $("#input39").val()) {
		  $("#input39").addClass('is-invalid');
		  isValid = false;
		}
	}
}
    // If all fields are valid, submit

    </script>
    
    <!-- Main JS-->
    <script src="assets/js/main.js"></script>


  </body>
</html>