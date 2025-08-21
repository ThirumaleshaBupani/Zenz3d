<?php
include('dbconfig.php');
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ZENZ3D | Careers Form</title>
<!-- Stylesheets -->
<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">
<link rel="icon" href="assets/images/favicon.png" type="image/x-icon">

<!-- Responsive -->


<!-- jQuery and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<style>
	.drag-and-drop {
    border: 2px dashed #007bff; /* Dashed border for drag and drop area */
    border-radius: 5px;
    padding: 20px;
    text-align: center;
    cursor: pointer;
    background-color: #ffffff; /* White background */
    margin-bottom: 20px;
    color: #555;
}

.drag-and-drop:hover {
    background-color: #f9f9f9; /* Slightly darker background on hover */
}

.drag-and-drop.drag-over {
    background-color: #d0e7ff; /* Highlighted background when dragging over */
    border-color: #0056b3;
    color: #0056b3;
}

#dragCVText {
    font-size: 16px;
    margin: 0;
}

</style>



<script>
	document.addEventListener("DOMContentLoaded", function () {
    const dragAndDropCVArea = document.getElementById("dragAndDropCVArea");
    const fileInputCV = document.getElementById("cv");
    const dragCVText = document.getElementById("dragCVText");

    // Click to trigger file input
    dragAndDropCVArea.addEventListener("click", () => {
        fileInputCV.click();
    });

    // Drag and drop events
    dragAndDropCVArea.addEventListener("dragover", (event) => {
        event.preventDefault();
        dragAndDropCVArea.classList.add("drag-over");
        dragCVText.textContent = "Drop your CV/Resume here";
    });

    dragAndDropCVArea.addEventListener("dragleave", () => {
        dragAndDropCVArea.classList.remove("drag-over");
        dragCVText.textContent = "Upload your CV/Resume";
    });

    dragAndDropCVArea.addEventListener("drop", (event) => {
        event.preventDefault();
        dragAndDropCVArea.classList.remove("drag-over");

        if (event.dataTransfer.files.length) {
            fileInputCV.files = event.dataTransfer.files; // Set files to the input
            dragCVText.textContent = event.dataTransfer.files[0].name; // Display file name
        }
    });

    // Update text when file is selected manually
    fileInputCV.addEventListener("change", () => {
        if (fileInputCV.files.length) {
            dragCVText.textContent = fileInputCV.files[0].name;
        }
    });
});

</script>


</head>

<body>

<div class="page-wrapper image-layer">    

	<!-- Main Header -->
	<?php include('header.php');?>
	<!-- End Main Header -->

	<!-- Page Title -->
	<section class="page-title">
		<div class="auto-container">
			<h1 class="page-title_heading">Join us</h1>
			<div class="page-title_text">Become A Part Of Our Journey</div>
		</div>
	</section>
	<!-- End Page Title -->

	<!--Register Form-->
	<div class="contact-form">
		<form method="POST" action="careers_submission_form.php" id="careers_form" name="careers_form" enctype="multipart/form-data">
			<div class="row clearfix">
				<div class="col-lg-6 col-md-6 col-sm-12 form-group">
					<input type="text" name="f_username" title="First Name" placeholder="First Name*" required>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-12 form-group">
					<input type="text" name="l_username" title="Last Name" placeholder="Last Name*" required>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-12 form-group">
					<input type="email" name="email" title="Email" placeholder="Email*" required pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$">
				</div>

				<div class="col-lg-6 col-md-6 col-sm-12 form-group">
					<input type="tel" name="phone" title="Mobile No" placeholder="Mobile No*" required>
				</div>

				<div class="col-lg-12 col-md-12 col-sm-12 form-group">
					<textarea name="address" title="Address" placeholder="Address*"></textarea>
				</div>
                <!-- Drag and Drop File Upload Section -->
                <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                    <div class="drag-and-drop" id="dragAndDropCVArea">
                        <p id="dragCVText">Upload your CV/Resume</p>
                        <input type="file" name="cv" id="cv" hidden>
                    </div>
                </div>

				<div class="col-lg-6 col-md-6 col-sm-12 form-group">
                    <select name="career" title="career" required>
                        <option value="" disabled selected>Select your career</option>
                        <option value="engineering" style="color:black;">3D Designer</option>
                        <option value="medical" style="color:black;">Printing Operator</option>
                        <option value="education" style="color:black;">Digital Marketing</option>
                        <option value="arts" style="color:black;">Support Engineer</option>
                    </select>
                </div>

				<div class="col-lg-12 col-md-12 col-sm-12 form-group">
					<button type="submit" name="submit" class="theme-btn submit-btn">Submit</button>
				</div>

			</div>
		</form>
	</div>
	<!--modal-->

    <div class="modal fade" id="carrersmodal" tabindex="-1" role="dialog" aria-labelledby="carrersmodalLabel" aria-hidden="true"> 
			<div class="modal-dialog" role="document">
				<div class="modal-content"> 
					<div class="modal-header"> 
						<h5 class="modal-title" id="carrersmodalLabel">Estimation Request Submitted</h5> 
						<button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="window.location.href='index.php'"> 
							<span aria-hidden="true">&times;</span> 
						</button> 
					</div> 
					<div class="modal-body"> 
						<div class="text-center">
							<img src="assets/images/zenz_logo.png" alt="Company Logo" class="img-fluid mb-3" style="max-width: 150px;">
						</div>
						<p>Thank you for your submission! </p>
						<p>Our team will get back to you shortly.</p>
						<p>We appreciate your patience.</p>
						<p>If you have any immediate questions, don't hesitate to <a href="contact.php">contact us</a>.</p>
						<p>We look forward to working with you!</p>
					</div> 
					<div class="modal-footer"> 
						<button type="submit" class="btn btn-secondary" data-dismiss="modal" onclick="window.location.href='index.php'">Close</button> 
					</div> 
				</div>
			</div>
		</div>
        <!--End of Modal-->
	

	<!-- Main Footer -->
	<?php include('footer.php');?>
	<!-- End Main Footer -->
	
</div>
<!-- End PageWrapper -->
<script src="assets/js/jquery.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/appear.js"></script>
<script src="assets/js/wow.js"></script>
<script src="assets/js/swiper.min.js"></script>
<script src="assets/js/odometer.js"></script>
<script src="assets/js/gsap.min.js"></script>
<script src="assets/js/SplitText.min.js"></script>
<script src="assets/js/ScrollTrigger.min.js"></script>
<script src="assets/js/ScrollToPlugin.min.js"></script>
<script src="assets/js/ScrollSmoother.min.js"></script>
<script src="assets/js/script.js"></script>
<script> // jQuery AJAX form submission 
$(document).ready(function() 
{ 
	$('#contact-form').on('submit', function(event) 
	{ 
		event.preventDefault(); // Prevent default form submission 
		$.ajax({
				url: 'careers_submission_form.php',
				type: 'POST',
		     	data: $ (this).serialize(),
			    success: function(response)
				{
					 if (response === 'File Uploaded Sucessfully') 
					 { 
						$('#estimationModal').show();
						}
						else 
						{ 
							alert('There was an error adding the file to the database.');
						} 
					} 
			}); 
		});
	});
</script>
<!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
<!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->

</body>
</html>