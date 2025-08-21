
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
///////////////delete///////////////

if(!empty($_REQUEST['delete_id']))
{  
   $social_delete=$_REQUEST['delete_id'];
   $social_select=mysqli_query($conn,"delete from applicant where applicant_id='$social_delete'");
   	header("location:view_applicants.php?ack=1");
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

 
<!------------------------------Tables-------------------------------->
 
           <!--start breadcrumb-->
          <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">applicant</div>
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


        
				<h6 class="mb-0 text-uppercase">applicant List</h6>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example2" class="table table-striped table-bordered">
								<thead>
                                <tr>
                                        <th>ID</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Email</th>
                                        <th>Contact</th>
                                        <th>Address</th>
                                        <th>Resume/CV</th>
                                        <th>Action</th>
                                    </tr>
								</thead>
								<tbody>
								<?php          
								
								$inam_enqui='select * from applicant';
								$enquiries_connection=mysqli_query($conn,$inam_enqui);
								$i='1';
								while($fetch_social=mysqli_fetch_assoc($enquiries_connection))
								{
								?>
									 <tr>
    <td><?php echo $fetch_social['applicant_id']; ?></td>
    <td><?php echo $fetch_social['applicant_first_name']; ?></td>
    <td><?php echo $fetch_social['applicant_last_name']; ?></td>
    <td><?php echo $fetch_social['applicant_email']; ?></td>
	<td><?php echo $fetch_social['applicant_phno']; ?></td>
	<td><?php echo $fetch_social['applicant_address']; ?></td>
  <td>
  <a href="files_uploads/cv/<?php echo $fetch_social['doc']; ?>" download>
        <?php echo $fetch_social['doc']; ?>
    </a>
  </td>
<td>   
         <a href='?delete_id=<?php echo $fetch_social['applicant_id'];?>' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a></td>
        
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
            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="LightTheme" value="option1" >
            <label class="form-check-label" for="LightTheme">Light</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="DarkTheme" value="option2" checked>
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
			text:'Data Deleted Successfully',
			icon:'success',
			confirmButton:'Okey'
			});
			//redirect after 3 seconds
		setTimeout(function(){window.location='view_applicants.php';},3000);
			
		});
		</script>
		
		<?php
		
	}
}

?>
  </body>
</html>
   
