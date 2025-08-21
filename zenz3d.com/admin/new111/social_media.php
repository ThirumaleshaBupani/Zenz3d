
<?php 
//social_media_title	social_media_link	social_media_icon	social_media_dis	socialtitle,sociallink,editor,socialicon
include('dbconnection.php');
if(isset($_POST['submit']))
{
	 $social_title=$_POST['socialtitle'];
	 $social_link=$_POST['sociallink'];
	$social_dis=$_POST['editor'];

	  $social_icon=$_FILES['socialicon']['name'];
	
			if(!empty($social_icon))
			{
				$target='abt_imgs/';
				$image1=$target .basename($social_icon);
				$type=strtolower(pathinfo($image1,PATHINFO_EXTENSION));
					if($type == "jpg" || $type == "jpeg" || $type == "png" || $type == "pneg")
					{
						 $size=$_FILES['socialicon']['size'];
					
							if($size <= 500000)
							{
								$evn_img=$_FILES['socialicon']['tmp_name'];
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
			
	$inam_social="select * from inam_socialmedia where social_media_title='$social_title' and social_media_dis='$social_dis'";
	$inam_social_cond=mysqli_query($con,$inam_social);
	$inam_count=mysqli_num_rows($inam_social_cond);
	if($inam_count==1)
	{
		echo "<script>alert('data alrady exist');</script>";
		header("location:social_media.php");
	}
	else{
 $insert_events="insert into inam_socialmedia(social_media_title,social_media_link,social_media_dis,social_media_icon)values('" .  $social_title . "','" . $social_link. "','" .$social_dis ."','" . $social_icon ."')";
	$social_connect=mysqli_query($con,$insert_events);
				if($social_connect)
				{
					echo "<script>alert('data inserted sucessfuly');</script>";
					header("location:social_media.php");
												}
									else{
										echo "<script>alert('check the connection');</script>";
										header("location:social_media.php");
									}
	}
	
}
///////////////////////////////////////edit query////////////////

if(!empty($_REQUEST['edit_id']))
{   $social=$_REQUEST['edit_id'];
	$social_edit=mysqli_query($con,"select * from inam_socialmedia where id='$social'");
	$social_fetch=mysqli_fetch_assoc($social_edit);
}

/////////////////////////////////delete query///////////////////////
if(!empty($_REQUEST['delete_id']))
{  
   $social_delete=$_REQUEST['delete_id'];
   $social_select=mysqli_query($con,"delete from inam_socialmedia where id=' $social_delete'");
}
///////////////////Update qrery///////////////////
if(isset($_POST['update']))
{
	 $social_title=$_POST['socialtitle'];
	 $social_link=$_POST['sociallink'];
	$social_dis=$_POST['editor'];

	  $social_icon=$_FILES['socialicon']['name'];
	
			if(!empty($social_icon))
			{
				$target='abt_imgs/';
				$image1=$target .basename($social_icon);
				$type=strtolower(pathinfo($image1,PATHINFO_EXTENSION));
					if($type == "jpg" || $type == "jpeg" || $type == "png" || $type == "pneg")
					{
						 $size=$_FILES['socialicon']['size'];
					
							if($size <= 500000)
							{
								$evn_img=$_FILES['socialicon']['tmp_name'];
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
							 $insert_social_events="update  inam_socialmedia set social_media_title='$social_title',social_media_link='$social_link',social_media_dis='$social_dis',social_media_icon='$social_icon'";
								$social_connect=mysqli_query($con, $insert_social_events);
											if($social_connect)
											{
												echo "<script>alert('data inserted sucessfuly');</script>";
												header("location:social_media.php");
												}
									else{
										echo "<script>alert('check the connection');</script>";
										header("location:social_media.php");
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
              <div class="breadcrumb-title pe-3">Social-Media</div>
              <div class="ps-3">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb mb-0 p-0 align-items-center">
                    <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Add Socail Media</li>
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
                    <h5 class="mb-0">Add SocialMedia </h5>
                  </div>
                  <div class="card-body p-4">
                    <form id="eventForm" method="POST" action="" enctype="multipart/form-data">
    
									  <!-- Event Name -->
									  <div class="row mb-3">
											<label for="socialtitle" class="col-sm-3 col-form-label">Title</label>
											<div class="col-sm-9">
											  <input type="text" class="form-control" id="socialtitle" value="<?php if(!empty($_REQUEST['edit_id'])) echo $social_fetch['social_media_title']; ?>" name="socialtitle" placeholder="Enter Event Name" required>
											</div>
									  </div>
					
									  <!-- Event Location -->
									  <div class="row mb-3">
											<label for="sociallink" class="col-sm-3 col-form-label">Image Link</label>
											<div class="col-sm-9">
											  <input type="text" class="form-control" id="sociallink" name="sociallink" value="<?php if(!empty($_REQUEST['edit_id'])) echo $social_fetch['social_media_link']; ?>" placeholder="Enter Event Location" required>
											</div>
									  </div>
					
									  <!-- Event Description -->
									  <div class="row mb-3">
															<label for="input35" class="col-sm-3 col-form-label">Discription</label>
															<div class="col-sm-9">
															  <script src="https://cdn.ckeditor.com/ckeditor5/11.0.1/classic/ckeditor.js"></script>


										<textarea name="editor" id="editor" rows= "4" required>
<?php if(!empty($_REQUEST['edit_id'])) echo $social_fetch['social_media_dis']; ?>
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
									  

									  <!-- Event Image -->
												  <div class="row mb-3">
				<label for="socialicon" class="col-sm-3 col-form-label">SocialIcons</label>
				<div class="col-sm-9">
					<input type="file" class="form-control" id="socialicon" name="socialicon" accept="image/*">
					<?php if(!empty($_REQUEST['edit_id'])): ?>
						<img src="abt_imgs/<?php echo $social_fetch['social_media_icon']; ?>" alt="Event Image" width="100">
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
            <div class="breadcrumb-title pe-3">Social Media</div>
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


        
				<h6 class="mb-0 text-uppercase">SocailMedia List</h6>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example2" class="table table-striped table-bordered">
								<thead>
									<tr> social	
			  <th>Sno</th>
              <th>Title</th>
              <th>Social_Media_link</th>
              <th>Social_Media_icon</th>
              <th>Social_Media_dis</th>
			  <th>Action</th>
									</tr>
								</thead>
								<tbody>
								<?php          
								
								$socialmedia_fetch='select * from inam_socialmedia';
								$socialmedia_connection=mysqli_query($con,$socialmedia_fetch);
								$i='1';
								while($fetch_social=mysqli_fetch_assoc($socialmedia_connection))
								{
								?>
									 <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $fetch_social['social_media_title']; ?></td>
    <td><?php echo $fetch_social['social_media_link']; ?></td>
    <td><img src="abt_imgs/<?php echo $fetch_social['social_media_icon']; ?>" alt="Event Image" width="100"></td>
	 <td><?php echo $fetch_social['social_media_dis']; ?></td>
<td>   <a href='?edit_id=<?php echo $fetch_social['id'];?>' class='btn btn-info btn-sm'>Edit</a>
         <a href='?delete_id=<?php echo $fetch_social['id'];?>' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a></td>
        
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
   
