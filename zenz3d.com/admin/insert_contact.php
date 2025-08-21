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

if(isset($_POST['submit']))
{
  $address=$_POST['address'];
  $contact=$_POST['contact'];
	$email_id=$_POST['email'];

	 $cont="select * from contact_details where contact_mail='$email_id'";
	 $select_contact=mysqli_query($conn, $cont);
	 $result=mysqli_num_rows($select_contact);
			 if($result==1)
			 {
				 
				 $message="Data Already Avaliable in the Database";
				 echo "<script>alert('$message'); </script>";
				 header("location:insert_contactphp");
			 }
				 else
				 {
					 
				$insert_contact="insert into contact_details(contact_address,contact_phno,contact_mail)values('$address','$contact','$email_id')";
			//echo $insert_contact;
			//exit;	
				$contact_con=mysqli_query($conn,$insert_contact);
				
								 if ($contact_con) 
								 {   
										header("Location:insert_contact.php?ack=1"); 	
								 }
				 }
	 
}
//////////////////////////////////////edit query///////////////////////////

if(!empty($_REQUEST['edit_id'])){
	 $edit=$_REQUEST['edit_id'];
	$edit_con=mysqli_query($conn,"select * from contact_details where contact_id='$edit'");
	$edit_res=mysqli_fetch_assoc($edit_con);
	
}

//////////////////////////////updatr query/////////////////////////////

//inam_name	contact_mail	contact_details	inam_purpose	inam_discription	addedby	updatedby	last_added_by	last_updated_by	date-time	

if(isset($_POST['update']))
{					
  $address=$_POST['address'];
  $contact=$_POST['contact'];
	$email_id=$_POST['email'];

	 $cont_update="UPDATE  contact_details set contact_address='$address',contact_phno='$contact',contact_mail='$email_id'  where contact_id='$edit'";
	$contact_con=mysqli_query($conn,$cont_update);
				
								 if ($contact_con) 
								 {   
										header("Location:insert_contact.php?ack=2"); 
										
									}
}
////////////////////delete query//////////////////
if(!empty($_REQUEST['delete_id']))
{
	$delete=$_REQUEST['delete_id'];
	$delete_con=mysqli_query($conn,"delete from contact_details where contact_id='$delete'");
	
	header("location:insert_contact.php?ack=3");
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
    <?php 
	include('inc/header.php');
	include('inc/sidebar.php');
	?>

 <!--start wrapper-->
    <div class="wrapper">
      


        <!-- start page content wrapper-->
        <div class="page-content-wrapper">
          <!-- start page content-->
         <div class="page-content">
          

          <!--start breadcrumb-->
          <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Contacts</div>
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
              <!--<div class="btn-group">-->
              <!--  <button type="button" class="btn btn-outline-primary">Settings</button>-->
              <!--  <button type="button" class="btn btn-outline-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">	<span class="visually-hidden">Toggle Dropdown</span>-->
              <!--  </button>-->
              <!--  <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end">	<a class="dropdown-item" href="javascript:;">Action</a>-->
              <!--    <a class="dropdown-item" href="javascript:;">Another action</a>-->
              <!--    <a class="dropdown-item" href="javascript:;">Something else here</a>-->
              <!--    <div class="dropdown-divider"></div>	<a class="dropdown-item" href="javascript:;">Separated link</a>-->
              <!--  </div>-->
              <!--</div>-->
            </div>
          </div>
          <!--end breadcrumb-->


          <div class="row">
            <div class="col-xl-8 mx-auto">
              <div class="card">
                <div class="card-body">
                  <div class="border p-3 rounded">
                  <div class="card-header px-4 py-3 card-header bg-primary text-white text-center py-4">
                    <h5 class="mb-0">Add Contact Information</h5>
                  </div>
                  <hr>
                  <form class="row g-3" action = " " method = "POST">
                    
                    <div class="col-12">
                          <label class="form-label">Address</label>
                          <textarea name="address" id="address"  class="form-control" Required >
                          <?php if(!empty($_REQUEST['edit_id'])) echo $edit_res['contact_address']; ?>
                        </textarea>
                    </div>
					         <div class="col-12">
                        <label class="form-label">Phone No</label>
                        <input type="number" name="contact" id="contact" value="<?php if(!empty($_REQUEST['edit_id'])) echo $edit_res['contact_phno']; ?>" class="form-control" Required >
                    </div>

                    <div class="col-12">
                        <label class="form-label">Email ID</label>
                        <input type="email" name="email" id="email" value="<?php if(!empty($_REQUEST['edit_id'])) echo $edit_res['contact_mail']; ?>" class="form-control" Required >
                    </div>
                    
                    <div class="col-12">
                      <div class="d-grid">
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
                    </div>
                  </form>
                </div>
                </div>
              </div>
            </div>
          </div>
         <!---------------------------------------Tables--------------------------------------->
		 
          <!--start breadcrumb-->
          <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Contacts</div>
            <div class="ps-3">
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0 align-items-center">
                  <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page">view</li>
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
	  
		 <div class="container-fluid">
  <h6 class="mb-0 text-uppercase"></h6>
  <hr/>
  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table id="example2" class="table table-striped table-bordered">
          <thead>
            <tr>
			        <th>Sno</th>
              <th>Address</th>
              <th>Contact </th>
              <th>Email Id</th>
              <th>Action</th> 
            </tr>
          </thead>
          <tbody>
		<!-------------------Fetch query--------------------->
		  <?php     
           
		    $fetch_contact='select * from contact_details';
				 $fetch_con=mysqli_query($conn,$fetch_contact);
	
				 $i='1';
				 while($res=mysqli_fetch_assoc($fetch_con))
				 {

			 ?>
	  <tr>
		<td> <?php    echo $i;    ?></td>	
      <td><?php echo $res['contact_address'];?></td>
      <td><?php echo $res['contact_phno'];?></td>
      <td><?php echo $res['contact_mail'];?></td>
      <td>
	  
         <a href='?edit_id=<?php echo $res['contact_id'];?>' class='btn btn-info btn-sm'>Edit</a>
         <a href='?delete_id=<?php echo $res['contact_id'];?>' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a>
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
          <!-- end page content-->
         </div>
         


         <!--Start Back To Top Button-->
		     <a href="javaScript:;" class="back-to-top"><ion-icon name="arrow-up-outline"></ion-icon></a>
         <!--End Back To Top Button-->
         <!--start footer-->
		  <?php
    include("inc/footer.php");
    ?>
    <!--end footer-->
  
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
	 
	 
	 
	 
	 
<!-- Back to Top Button JavaScript -->
<script>
  // Show or hide the "back to top" button based on scroll position
  const backToTopButton = document.querySelector('.back-to-top');

  window.addEventListener('scroll', function () {
    if (window.scrollY > 300) {
      backToTopButton.style.display = 'block';
    } else {
      backToTopButton.style.display = 'none';
    }
  });

  // Scroll to top when the button is clicked
  backToTopButton.addEventListener('click', function () {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  // Action Buttons: View and Edit
  function viewDetails(id) {
    alert('View details for ID: ' + id);
  }

  function editDetails(id) {
    alert('Edit details for ID: ' + id);
  }
</script>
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
		setTimeout(function(){window.location='insert_contact.php';},3000);
			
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
	{?>
  <script>
  $(document).ready(function(){
	 swal.fire({
		 title:'Success!',
			text:'Data updated successfully',
			icon:'success',
			confirmButton:'Okey'
		 
	 }) ;
	 SetTimeout(function(){window.location='insert_contact.php';},3000)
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
	{?>
  <script>
  $(document).ready(function(){
	 swal.fire({
		 title:'Success!',
			text:'Data Deleted successfully',
			icon:'success',
			confirmButton:'Okey'
		 
	 }) ;
	 SetTimeout(function(){window.location='insert_contact.php';},3000);
  });
  
  </script>


<?php
		
	}
}
 ?>
 
  </body>
</html>