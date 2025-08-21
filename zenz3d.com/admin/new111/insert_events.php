
<?php 
//	event_name	event_date	evemt_location	event_dis	event_status	event_img
include('dbconnection.php');
if(isset($_POST['submit']))
{
	 $event_name=$_POST['eventName'];
	 $event_date=$_POST['eventDate'];
	$event_loction=$_POST['eventLocation'];
	$event_dis=$_POST['editor'];
	$event_status=$_POST['eventStatus'];
	
	
	  $event_img=$_FILES['eventImage']['name'];
	
			if(!empty($event_img))
			{
				$target='abt_imgs/';
				$image1=$target .basename($event_img);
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
			
	$inam_events="select * from inam_events where event_name='$event_name' and event_dis='$event_dis'";
	$inam_events_cond=mysqli_query($con,$inam_events);
	$inam_count=mysqli_num_rows($inam_events_cond);
	if($inam_count==1)
	{
		echo "<script>alert('data alrady exist');</script>";
		header("location:insert_events.php");
	}
	else{
 $insert_events="insert into inam_events(event_name,event_date,event_location,event_dis,event_status,event_img)values('" . $event_name . "','" .$event_date . "','" .$event_loction ."','" .$event_dis ."','" .$event_status ."','".$event_img."')";
	$events_connect=mysqli_query($con,$insert_events);
				if($events_connect)
				{
					echo "<script>alert('data inserted sucessfuly');</script>";
					header("location:insert_events.php");
												}
									else{
										echo "<script>alert('check the connection');</script>";
										header("location:insert_events.php");
									}
	}
	
}
///////////////////////////////////////edit query////////////////

if(!empty($_REQUEST['edit_id']))
{   $event=$_REQUEST['edit_id'];
	$event_edit=mysqli_query($con,"select * from inam_events where id='$event'");
	$event_fetch=mysqli_fetch_assoc($event_edit);
}

/////////////////////////////////delete query///////////////////////
if(!empty($_REQUEST['delete_id']))
{  
   $event_delete=$_REQUEST['delete_id'];
   $event_select=mysqli_query($con,"delete from inam_events where id=' $event_delete'");
}
///////////////////Update qrery///////////////////
if(isset($_POST['update']))
{
	$event_name=$_POST['eventName'];
	 $event_date=$_POST['eventDate'];
	$event_loction=$_POST['eventLocation'];
	$event_dis=$_POST['editor'];
	$event_status=$_POST['eventStatus'];
	
	
	  $event_img=$_FILES['eventImage']['name'];
	
			if(!empty($event_img))
			{
				$target='abt_imgs/';
				$image1=$target .basename($event_img);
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
			$events_update="update inam_events set event_name='$event_name',event_date='ss$event_date',event_location='$event_loction',event_dis='$event_dis',event_status='$event_status',event_img='$event_img'";
			$events_connect=mysqli_query($con,$events_update);
			if($events_connect)
			{
				echo "<script>alert('Data inserted sucessfully');</script>";
				header("location:insert_events.php");
			}
			else{
				echo "<script>alert('check the data base connection');</script>";
				header("location:insert_events.php");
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

    <title>Fobia - Bootstrap5 Admin Template</title>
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
           
              
              
            <!--end breadcrumb-->

                <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
              <div class="breadcrumb-title pe-3">Events</div>
              <div class="ps-3">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb mb-0 p-0 align-items-center">
                    <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Add Event</li>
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
                    <h5 class="mb-0">Add Event Information</h5>
                  </div>
                  <div class="card-body p-4">
                    <form id="eventForm" method="POST" action="" enctype="multipart/form-data">
    
									  <!-- Event Name -->
									  <div class="row mb-3">
											<label for="eventName" class="col-sm-3 col-form-label">Event Name</label>
											<div class="col-sm-9">
											  <input type="text" class="form-control" id="eventName" value="<?php if(!empty($_REQUEST['edit_id'])) echo $event_fetch['event_name']; ?>" name="eventName" placeholder="Enter Event Name" required>
											</div>
									  </div>
									  <!-- Event Date -->
									  <div class="row mb-3">
											<label for="eventDate" class="col-sm-3 col-form-label">Event Date</label>
											<div class="col-sm-9">
											  <input class="form-control" type="date" id="eventDate" value="<?php if(!empty($_REQUEST['edit_id'])) echo $event_fetch['event_date']; ?>" name="eventDate" required>
											</div>
									  </div>
					
									  <!-- Event Location -->
									  <div class="row mb-3">
											<label for="eventLocation" class="col-sm-3 col-form-label">Event Location</label>
											<div class="col-sm-9">
											  <input type="text" class="form-control" id="eventLocation" name="eventLocation" value="<?php if(!empty($_REQUEST['edit_id'])) echo $event_fetch['event_location']; ?>" placeholder="Enter Event Location" required>
											</div>
									  </div>
					
									  <!-- Event Description -->
									  <div class="row mb-3">
															<label for="input35" class="col-sm-3 col-form-label">Discription</label>
															<div class="col-sm-9">
															  <script src="https://cdn.ckeditor.com/ckeditor5/11.0.1/classic/ckeditor.js"></script>


										<textarea name="editor" id="editor" rows= "4" required>
<?php if(!empty($_REQUEST['edit_id'])) echo $event_fetch['event_dis']; ?>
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
									  <div class="row mb-3">
												<label for="eventStatus" class="col-sm-3 col-form-label">Event Status</label>
												<div class="col-sm-9">
												  <select class="form-control" id="eventStatus" name="eventStatus" required>
													<option value="active" selected>Active</option>
													<option value="inactive">Inactive</option>
												  </select>
												</div>
									  </div>

									  <!-- Event Image -->
												  <div class="row mb-3">
				<label for="eventImage" class="col-sm-3 col-form-label">Event Image</label>
				<div class="col-sm-9">
					<input type="file" class="form-control" id="eventImage" name="eventImage" accept="image/*">
					<?php if(!empty($_REQUEST['edit_id'])): ?>
						<img src="abt_imgs/<?php echo $event_fetch['event_img']; ?>" alt="Event Image" width="100">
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
            <div class="breadcrumb-title pe-3">Events</div>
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


        
				<h6 class="mb-0 text-uppercase">Events List</h6>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example2" class="table table-striped table-bordered">
								<thead>
									<tr>
			  <th>Sno</th>
              <th>Event Name</th>
              <th>Event Date</th>
              <th>Event Location</th>
              <th>Event Dicription</th>
			  <th>Event Status</th>
			  <th>Event Images</th>
			  <th>Action</th>
									</tr>
								</thead>
								<tbody>
								<?php          
								
								$event_fetch='select * from inam_events';
								$event_connection=mysqli_query($con,$event_fetch);
								$i='1';
								while($fetch_event=mysqli_fetch_assoc($event_connection))
								{
								
//id	event_name	event_date	event_location	event_dis	event_status	event_img	addedby	updatedby	last_added_by	last_updated_by	date-time
								?>
									 <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $fetch_event['event_name']; ?></td>
    <td><?php echo $fetch_event['event_date']; ?></td>
    <td><?php echo $fetch_event['event_location']; ?></td>
    <td><?php echo $fetch_event['event_dis']; ?></td>
 <td><?php echo $fetch_event['event_status']; ?></td>
    <td><img src="abt_imgs/<?php echo $fetch_event['event_img']; ?>" alt="Event Image" width="100"></td>
<td>   <a href='?edit_id=<?php echo $fetch_event['id'];?>' class='btn btn-info btn-sm'>Edit</a>
         <a href='?delete_id=<?php echo $fetch_event['id'];?>' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a></td>
        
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


  </body>
</html>
   
