<?php       

include('dbconnection.php');
//inam_name	inam_email_id	inam_contact	inam_purpose	inam_discription	addedby	updatedby	last_added_by	last_updated_by	date-time	

if(isset($_POST['submit']))
{
	$name=$_POST['name'];
	$email_id=$_POST['email'];
	$contact=$_POST['contact'];
	$purpose=$_POST['purpose'];
	$discription=$_POST['editor'];
	 
	 $cont="select * from inam_contact where inam_name='$name' and inam_email_id='$email_id'";
	 $select_contact=mysqli_query($con, $cont);
	 $result=mysqli_num_rows($select_contact);
	 if($result==1)
	 {
		 
		 $message="Data Already Avaliable in the Database";
		 echo "<script>alert('$message'); </script>";
	 }
	 else{
		 
	$insert_contact="insert into inam_contact(inam_name,inam_email_id,inam_contact,inam_purpose,inam_discription)values('$name','$email_id','$contact','$purpose','$discription')";
//echo $insert_contact;
//exit;	
	$contact_con=mysqli_query($con,$insert_contact);
	 if ($contact_con) {   
            header("Location:insert_contact.php"); 
            exit; 
        } else {
            $message = "Error inserting data";
            echo "<script>alert('$message');</script>";				
        }
	 }
	 
}
//////////////////////////////////////edit query///////////////////////////

if(!empty($_REQUEST['edit_id'])){
	
	 $edit=$_REQUEST['edit_id'];
	
	$edit_con=mysqli_query($con,"select * from inam_contact where id='$edit'");
	
	$edit_res=mysqli_fetch_assoc($edit_con);
}
////////////////////////////////////////////////////Update query/////////////////////////
if(!empty($_REQUEST['delete_id']))
{
	$delete=$_REQUEST['delete_id'];
	$delete_con=mysqli_query($con,"delete from inam_contact where id='$delete'");
	$delete_res=mysqli_fetch_assoc($delete_con);	
}

//////////////////////////////updatr query/////////////////////////////

//inam_name	inam_email_id	inam_contact	inam_purpose	inam_discription	addedby	updatedby	last_added_by	last_updated_by	date-time	

if(isset($_POST['update']))
{					
	$name=$_POST['name'];
	$email_id=$_POST['email'];
	$contact=$_POST['contact'];
	$purpose=$_POST['purpose'];
	$discription=$_POST['editor'];
	 
	 $cont_update="UPDATE  inam_contact set inam_name='$name', inam_email_id='$email_id',inam_contact='$contact',inam_purpose='$purpose',inam_discription='$discription'";
	 $select_update=mysqli_query($con, $cont_update);
	 header("location:insert_contact.php");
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

    <title>Fobia - Bootstrap5 Admin Template</title>
  </head>
  <body>
    <?php 
	include('header.php');
	include('sidebar.php');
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
            <div class="col-xl-8 mx-auto">
              <div class="card">
                <div class="card-body">
                  <div class="border p-3 rounded">
                  <h6 class="mb-0 text-uppercase">Contact Form</h6>
                  <hr>
                  <form class="row g-3" action = " " method = "POST">
                    <div class="col-12">
                      <label class="form-label">Name</label>
                      <input type="text" name="name" id="name" value="<?php if(!empty($_REQUEST['edit_id'])) echo $edit_res['inam_name']; ?>" class="form-control" Required >
                    </div>
                    <div class="col-12">
                      <label class="form-label">Email ID</label>
                      <input type="text" name="email" id="email" value="<?php if(!empty($_REQUEST['edit_id'])) echo $edit_res['inam_email_id']; ?>" class="form-control" Required >
                    </div>
					 <div class="col-12">
                      <label class="form-label">Phone No</label>
                      <input type="text" name="contact" id="contact" value="<?php if(!empty($_REQUEST['edit_id'])) echo $edit_res['inam_contact']; ?>" class="form-control" Required >
                    </div>
                    <div class="col-12">
                      <label class="form-label">Purpose</label>
                      <textarea class="form-control" name="purpose" id="purpose"  rows="4" cols="4">
					  
					  <?php if(!empty($_REQUEST['edit_id'])) echo $edit_res['inam_purpose']; ?>
					  </textarea>
                    </div>
					
					<div class="row mb-3">
                        <label for="input35" class="col-form-label">Discription</label>
                        <div class="col-12">
                          <script src="https://cdn.ckeditor.com/ckeditor5/11.0.1/classic/ckeditor.js"></script>


    <textarea name="editor" id="editor" rows= "4" required>
      <?php if(!empty($_REQUEST['edit_id'])) echo $edit_res['inam_discription']; ?>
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

                    <div class="col-12">
                      <div class="form-check d-flex justify-content-center gap-2">
                        <input class="form-check-input" type="checkbox" id="gridCheck3-b" checked="">
                      </div>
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
              <th>Name</th>
              <th>Email </th>
              <th>Phone No</th>
              <th>Purpose</th>
             
			  <th>Description</th>
			
              <th>Action</th> 
            </tr>
          </thead>
          <tbody>
		<!-------------------Fetch query--------------------->
		  <?php     
           
		         $fetch_contact=('select * from inam_contact');
				 $fetch_con=mysqli_query($con,$fetch_contact);
				 $fetch=mysqli_fetch_assoc($fetch_con);
				 $i='1';
				 while($res=mysqli_fetch_assoc($fetch_con))
				 {
				
//inam_name	inam_email_id	inam_contact	inam_purpose	inam_discription	addedby	updatedby	last_added_by	last_updated_by	date-time	
			
			 ?>
	  <tr>
		<td> <?php    echo $i;    ?></td>	
      <td><?php  echo $res['inam_name'];?></td>
      <td><?php echo $res['inam_email_id'];?></td>
      <td><?php echo $res['inam_contact'];?></td>
      <td><?php echo $res['inam_purpose'];?></td>
      <td><?php echo $res['inam_discription'];?></td>
      <td>
	  
         <a href='?edit_id=<?php echo $res['id'];?>' class='btn btn-info btn-sm'>Edit</a>
         <a href='?delete_id=<?php echo $res['id'];?>' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a>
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


  </body>
</html>