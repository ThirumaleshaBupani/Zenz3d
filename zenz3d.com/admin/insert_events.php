<?php 
//	blog_title	blog_date	evemt_location	blog_desc	event_status	blog_img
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
	$blog_title=$_POST['eventName'];
	$blog_date=$_POST['eventDate'];
	$blog_desc=$_POST['editor'];
	$blod_vid=$_POST['eventvideo'];
	// $event_status=$_POST['eventStatus'];
	// $event_loction=$_POST['eventLocation'];
	
	
	  $blog_img=$_FILES['eventImage']['name'];
	
			if(!empty($blog_img))
			{
				$target='inc/blog_img/';
				$image1=$target .basename($blog_img);
				$type=strtolower(pathinfo($image1,PATHINFO_EXTENSION));
					if($type == "jpg" || $type == "jpeg" || $type == "png" || $type == "pneg")
					{
						 $size=$_FILES['eventImage']['size'];
					
							if($size <= 50000000)
							{
								$evn_img=$_FILES['eventImage']['tmp_name'];
								if(move_uploaded_file($evn_img,$image1))
								{
									echo "image uploaded succesfully";
									header("location:insert_events.php");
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
			
	$blog="select * from blog where blog_title='$blog_title'";
	$blog_cond=mysqli_query($conn,$blog);
	$inam_count=mysqli_num_rows($blog_cond);
	if($inam_count==1)
	{
		
		header("location:insert_events.php");
	}
	else{
 $insert_events="insert into blog(blog_title,blog_date,blog_desc,blog_img)values('" . $blog_title . "','" .$blog_date . "','" .$blog_desc ."','".$blog_img."')";
	$events_connect=mysqli_query($conn,$insert_events);
				if($events_connect)
				{
					
					header("location:insert_events.php?ack=1");
				}
									
	}
	
}
///////////////////////////////////////edit query////////////////

if(!empty($_REQUEST['edit_id']))
{   $event=$_REQUEST['edit_id'];
	$event_edit=mysqli_query($conn,"select * from blog where blog_id ='$event'");
	$event_fetch=mysqli_fetch_assoc($event_edit);
}


///////////////////Update qrery///////////////////
if(isset($_POST['update']))
{
	$blog_title=$_POST['eventName'];
	$blog_date=$_POST['eventDate'];
	$blog_desc=$_POST['editor'];
	// $event_loction=$_POST['eventLocation'];
	// $blog_desc=$_POST['editor'];
	// $event_status=$_POST['eventStatus'];
	
	
	  $blog_img=$_FILES['eventImage']['name'];
	
			if(!empty($blog_img))
			{
				$target='inc/blog_img/';
				$image1=$target .basename($blog_img);
				$type=strtolower(pathinfo($image1,PATHINFO_EXTENSION));
					if($type == "jpg" || $type == "jpeg" || $type == "png" || $type == "pneg")
					{
						 $size=$_FILES['eventImage']['size'];
					
							if($size <= 500000)
							{
								$evn_img=$_FILES['eventImage']['tmp_name'];
								if(move_uploaded_file($evn_img,$image1))
								{
									echo "image uploaded succesfully";
									header("location:insert_events.php");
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
			$events_update="update blog set blog_title='$blog_title',blog_date='ss$blog_date',blog_desc='$blog_desc',blog_img='$blog_img' where blog_id ='$event' ";
			$events_connect=mysqli_query($conn,$events_update);
			if($events_connect)
			{
				
				header("location:insert_events.php?ack=2");
			}
			
}

/////////////////////////////////delete query///////////////////////
if(!empty($_REQUEST['delete_id']))
{  
   $event_delete=$_REQUEST['delete_id'];
   $event_select=mysqli_query($conn,"delete from blog where blog_id =' $event_delete'");
   header("location:insert_events.php?ack=3");
   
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
              <div class="breadcrumb-title pe-3">Blog</div>
              <div class="ps-3">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb mb-0 p-0 align-items-center">
                    <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Add Blog</li>
                  </ol>
                </nav>
              </div>
              <!--<div class="ms-auto">-->
              <!--  <div class="btn-group">-->
              <!--    <button type="button" class="btn btn-outline-primary">Settings</button>-->
              <!--    <button type="button" class="btn btn-outline-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">-->
              <!--      <span class="visually-hidden">Toggle Dropdown</span>-->
              <!--    </button>-->
              <!--  </div>-->
              <!--</div>-->
            </div>
            <!--end breadcrumb-->

            <div class="row">
              <div class="col-lg-8 mx-auto">
                <div class="card shadow-lg border-light rounded-3">
                  <div class="card-header px-4 py-3 card-header bg-primary text-white text-center py-4">
                    <h5 class="mb-0">Add Event Information</h5>
                  </div>
                  <div class="card-body p-4">
                    <form id="eventForm" method="POST" action="" enctype="multipart/form-data">
    
									  <!-- Event Name -->
									  <div class="row mb-3">
											<label for="eventName" class="col-sm-3 col-form-label">Blog Name</label>
											<div class="col-sm-9">
											  <input type="text" class="form-control" id="eventName" value="<?php if(!empty($_REQUEST['edit_id'])) echo $event_fetch['blog_title']; ?>" name="eventName" placeholder="Enter Event Name" required>
											</div>
									  </div>
									  <!-- Event Date -->
									  <div class="row mb-3">
											<label for="eventDate" class="col-sm-3 col-form-label">Blog Date</label>
											<div class="col-sm-9">
											  <input class="form-control" type="date" id="eventDate" value="<?php if(!empty($_REQUEST['edit_id'])) echo $event_fetch['blog_date']; ?>" name="eventDate" required>
											</div>
									  </div>
									  <div class="row mb-3">
											<label for="eventName" class="col-sm-3 col-form-label">Blog Video</label>
											<div class="col-sm-9">
											  <input type="text" class="form-control" id="eventvideo" value="<?php if(!empty($_REQUEST['edit_id'])) echo $event_fetch['blog_vid']; ?>" name="eventName" placeholder="Enter Video Link" >
											</div>
									  </div>
					
									  <!-- Event Location -->
									  <!-- <div class="row mb-3">
											<label for="eventLocation" class="col-sm-3 col-form-label">Event Location</label>
											<div class="col-sm-9">
											  <input type="text" class="form-control" id="eventLocation" name="eventLocation" value="" placeholder="Enter Event Location" required>
											</div>
									  </div> -->
					
									  <!-- Event Description -->
									  <div class="row mb-3">
															<label for="input35" class="col-sm-3 col-form-label">Discription</label>
															<div class="col-sm-9">
															  <script src="https://cdn.ckeditor.com/ckeditor5/11.0.1/classic/ckeditor.js"></script>


										<textarea name="editor" id="editor" rows= "4" required>
<?php if(!empty($_REQUEST['edit_id'])) echo $event_fetch['blog_desc']; ?>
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
									  <!-- <div class="row mb-3">
												<label for="eventStatus" class="col-sm-3 col-form-label">Event Status</label>
												<div class="col-sm-9">
												  <select class="form-control" id="eventStatus" name="eventStatus" required>
													<option value="active" selected>Active</option>
													<option value="inactive">Inactive</option>
												  </select>
												</div>
									  </div> -->

									  <!-- Event Image -->
												  <div class="row mb-3">
				<label for="eventImage" class="col-sm-3 col-form-label">Blog Image</label>
				<div class="col-sm-9">
					<input type="file" class="form-control" id="eventImage" name="eventImage" accept="image/*">
					<?php if(!empty($_REQUEST['edit_id'])): ?>
						<img src="inc/blog_img/<?php echo $event_fetch['blog_img']; ?>" alt="Event Image" width="100">
					<?php endif; ?>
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
            <div class="breadcrumb-title pe-3">Blog</div>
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


        
				<h6 class="mb-0 text-uppercase">Blog List</h6>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example2" class="table table-striped table-bordered">
								<thead>
									<tr>
			  <th>Blog ID</th>
              <th>Blog Name</th>
              <th>Blog Date</th>
              <!-- <th>Event Location</th> -->
              <th>Blog Dicription</th>
			  
			  <th>Blog Images</th>
			  <th>Blog Video</th>
			  <th>Action</th>
									</tr>
								</thead>
								<tbody>
								<?php          
								
								$event_fetch='select * from blog';
								$event_connection=mysqli_query($conn,$event_fetch);
								while($fetch_event=mysqli_fetch_assoc($event_connection))
								{
								
//id	blog_title	blog_date	event_location	blog_desc	event_status	blog_img	addedby	updatedby	last_added_by	last_updated_by	date-time
								?>
									 <tr>
    <td><?php echo $fetch_event['blog_id']; ?></td>
    <td><?php echo $fetch_event['blog_title']; ?></td>
    <td><?php echo $fetch_event['blog_date']; ?></td>
    <td><?php echo $fetch_event['blog_desc']; ?></td>
    <td><img src="inc/blog_img/<?php echo $fetch_event['blog_img']; ?>" alt="Event Image" width="100"></td>
	<td><?php echo $fetch_event['blog_vid']; ?></td>
<td>   <a href='?edit_id=<?php echo $fetch_event['blog_id'];?>' class='btn btn-info btn-sm'>Edit</a>
         <a href='?delete_id=<?php echo $fetch_event['blog_id'];?>' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this?"\)'>Delete</a></td>
        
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
		setTimeout(function(){window.location='insert_events.php';},3000);
			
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
		setTimeout(function(){window.location='insert_events.php';},3000);
			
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
		setTimeout(function(){window.location='insert_events.php';},3000);
			
		});
		</script>
		
		<?php
		
	}
}

?>


  </body>
</html>
   
