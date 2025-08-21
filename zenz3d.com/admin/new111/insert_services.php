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


    <style>
      /* Style for the alert box in the header */
      #alertBox {
        position: fixed;
        top: 10px; /* Set it near the top of the page */
        left: 50%;
        transform: translateX(-50%); /* Center it horizontally */
        background-color: #28a745; /* Green background */
        color: white;
        padding: 20px;
        border-radius: 10px;
        font-weight: bold;
        z-index: 9999; /* Ensure it's on top of other elements */
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        display: none; /* Initially hidden */
        width: auto;
        max-width: 90%;
        min-width: 300px; /* Minimum width for better responsiveness */
        text-align: center;
      }
    </style>
  </head>

  <body>
  
    <!-- start wrapper-->
    <div class="wrapper">
	<?php
  include('sidebar.php');
  include('header.php');
  ?>
      <!-- Alert Message Box (Initially hidden) -->
      <div id="alertBox" class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> Your service request has been submitted successfully.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>

      <!-- Page Content -->
      <div class="page-content-wrapper">
        <div class="page-content">

          <!-- Form -->
          <div class="container mt-5">
            <div class="row">
              <div class="col-lg-8 mx-auto">
                <div class="card shadow-lg border-light rounded-3">
                  <div class="card-header bg-primary text-white text-center py-3">
                    <h5 class="mb-0">Drilling Solutions Service Request</h5>
                  </div>
                  <div class="card-body p-4">
                    <form id="drillingSolutionsForm" method="post" action="">

                      <!-- Subservice Name -->
                      <div class="row mb-3">
                        <label for="subserviceName" class="col-sm-3 col-form-label">Subservice Name</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" id="subserviceName" name="subservice_name" placeholder="Enter Your Service Name" required>
                        </div>
                      </div>

                      <!-- Service Type -->
                      <div class="row mb-3">
                        <label for="serviceType" class="col-sm-3 col-form-label">Subservice Type</label>
                        <div class="col-sm-9">
                          <select class="form-control" id="serviceType" name="service_type" required>
                            <option value="offshore_drilling">Offshore Drilling</option>
                            <option value="advanced_drilling">Advanced Drilling Technology</option>
                            <option value="wellbore_completion">Wellbore Completion</option>
                            <option value="consulting">Consulting Services</option>
                          </select>
                        </div>
                      </div>

                      <!-- Your Name -->
                      <div class="row mb-3">
                        <label for="yourName" class="col-sm-3 col-form-label">Your Name</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" id="yourName" name="your_name" placeholder="Enter Your Name" required>
                        </div>
                      </div>

                      <!-- Phone Number -->
                      <div class="row mb-3">
                        <label for="phoneNumber" class="col-sm-3 col-form-label">Phone Number</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" id="phoneNumber" name="phone_number" placeholder="Phone Number" required pattern="^[0-9]{10}$">
                        </div>
                      </div>

                      <!-- Email Address -->
                      <div class="row mb-3">
                        <label for="emailAddress" class="col-sm-3 col-form-label">Email Address</label>
                        <div class="col-sm-9">
                          <input type="email" class="form-control" id="emailAddress" name="email_address" placeholder="Email Address" required>
                        </div>
                      </div>

                      <!-- Service Description -->
                      <div class="row mb-3">
                        <label for="serviceDescription" class="col-sm-3 col-form-label">Description</label>
                        <div class="col-sm-9">
                          <textarea class="form-control" id="serviceDescription" name="service_description" rows="3" placeholder="Describe your requirements or ask questions" required></textarea>
                        </div>
                      </div>

                      <!-- Preferred Contact Method -->
                      <div class="row mb-3">
                        <label for="contactMethod" class="col-sm-3 col-form-label">Preferred Contact</label>
                        <div class="col-sm-9">
                          <select class="form-control" id="contactMethod" name="preferred_contact" required>
                            <option value="email">Email</option>
                            <option value="phone">Phone</option>
                          </select>
                        </div>
                      </div>

                      <!-- Submit Button -->
                      <div class="row">
                        <label class="col-sm-3 col-form-label"></label>
                        <div class="col-sm-9">
                          <div class="d-md-flex d-grid align-items-center gap-3">
                            <button type="submit" class="btn btn-primary px-4">Submit</button>
                          </div>
                        </div>
                      </div>

                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- JS Files -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
	
	
	<script src="assets/js/jquery.min.js"></script>
    <script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
    <script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <!--plugins-->
    <script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
    <script src="assets/plugins/validation/jquery.validate.min.js"></script>
    <script src="assets/plugins/validation/validation-script.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
      $(document).ready(function() {
        // Handle form submission
        $("#drillingSolutionsForm").submit(function(e) {
          e.preventDefault(); // Prevent the default form submission

          // Show the success alert
          $("#alertBox").fadeIn();

          // Optionally, hide the alert after 5 seconds
          setTimeout(function() {
            $("#alertBox").fadeOut(); // Hide alert box with fade effect
          }, 5000);
        });
      });
    </script>
	
	    <!-- Main JS-->
    <script src="assets/js/main.js"></script>

  </body>
</html>







	