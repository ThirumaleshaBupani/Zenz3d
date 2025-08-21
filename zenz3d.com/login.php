<?php 
session_start();
include('dbconfig.php');
$currentPage = 'login'; 

 $sql = "SELECT title, description, keywords FROM seo_settings WHERE page_name = '$currentPage'";
 $result = $conn->query($sql);

 $seoSettings = [];
 if ($result->num_rows > 0) {
     $seoSettings = $result->fetch_assoc();  
 } else {
     echo "No SEO settings found for this page.";
 }


 $keywords = !empty($seoSettings['keywords']) ? explode(',', $seoSettings['keywords']) : [];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    
<!--meta keywords-->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (!empty($seoSettings['description'])): ?>
        <meta name="description" content="<?php echo htmlspecialchars($seoSettings['description']); ?>">
    <?php endif; ?>
    <?php if (!empty($keywords)): ?>
        <meta name="keywords" content="<?php echo htmlspecialchars(implode(', ', array_map('trim', $keywords))); ?>">
    <?php endif; ?>
    <title> ZENZ3D | Secure Login to Access Your 3D Files</title>
    <!-- Stylesheets -->
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/responsive.css" rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,600;1,700&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">
    <link rel="icon" href="assets/images/favicon.png" type="image/x-icon">

    <!-- Responsive -->

    <style>
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
            max-width: 400px;
            margin: 0 auto;
        }
    
        .login-form .form-group {
            position: relative;
            margin-bottom: 20px;
            width: 100%;
            
        }
    
        .login-form .form-group:last-child {
            margin-bottom: 50px;
        }
   
        .login-form .form-group input[type="password"],
        .login-form .form-group input[type="email"],
        .login-form .form-group select {
            position: relative;
            display: block;
            width: 100%;
            /* Ensure inputs span the full width */
            padding: 10px 20px;
            line-height: 28px;
            height: 60px;
            border-radius: 0px;
            font-weight: 400;
            font-size: 20px;
            color: var(--white-color);
            background: none;
            border: 1px solid rgba(var(--white-color-rgb), 0.10);
            transition: all 300ms ease;
        }
    
        .login-form .form-group button {
            width: 100%;
            /* Ensure the button spans the full width */
            padding: 17px 40px;
            font-size: 20px;
            color: var(--white-color);
            text-transform: uppercase;
            background: linear-gradient(50deg, #12DAF7, #0456A5, #293588);
            border-radius: 0px;
            transition: all 300ms ease;
            cursor: pointer;
            /* Add a pointer for button hover */
        }
    
        .login-form .form-group button:hover {
            background-color: var(--color-two);
            background: linear-gradient(50deg, #293588, #0456A5, #12DAF7);
        }
    
        .login-form input.error,
        .login-form select.error,
        .login-form textarea.error {
            border-color: #ff0000 !important;
        }
    
        .login-form label.error {
            display: block;
            line-height: 24px;
            padding: 5px 0px 0px;
            margin: 0px;
            text-transform: uppercase;
            font-size: 12px;
            color: #ff0000;
            font-weight: 500;
        }
    </style>

</head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-2BNVVJD6H2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-2BNVVJD6H2');
</script>

<body>

    <div class="page-wrapper image-layer">
        <!-- Main Header -->
        <?php include('header.php');  ?>
        <!-- End Main Header -->

        <!-- Page Title -->
        <section class="page-title">
            <div class="auto-container">
                <h1 class="page-title_heading">Login</h1>
            </div>
        </section>
        <!-- End Page Title -->

        <!--Register Form-->

        <div class="login-form">
            <form method="post" action="login_form.php" id="login-form">
                <div class="row clearfix">
                    <div class="col-md-6 col-sm-12 form-group">
                        <input type="email" name="email" title="email" placeholder="Email" required
                            pattern="{a-zA-Z@0-9.}[2-40] {@}[1]">
                    </div>

                    <div class="col-md-6 col-sm-12 form-group">
                        <input class="password" type="password" name="password" title="Password" placeholder="Password"
                            required>
                    </div>

                    <div class="col-md-12 col-sm-12 form-group">
                        <!-- Button Box -->
                        <button type="submit" class="theme-btn submit-btn">
                            Login
                        </button>
                    </div>
                    <div class="col-md-12 col-sm-12 form-group">
                         <!-- Button Box --> 
                        <a href="register.php"> 
                            <button type="button" class="theme-btn submit-btn">
                                 Register 
                            </button>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!--End of Register Form-->


    <!-- Main Footer -->
	<?php include('footer.php');  ?>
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
    <!-- <script> // jQuery AJAX form submission 
    $(document).ready(function() 
    { 
        $('#login-form').on('submit', function(event) 
        { 
            event.preventDefault(); // Prevent default form submission 
            $.ajax({
                    url: 'login_form.php',
                    type: 'POST',
                    data: $ (this).serialize(),
                    success: function(response)
                    {
                        if (response === 'login successful!') 
                        { 
                            $('#login-form').show();
                            }
                            else 
                            { 
                                alert('There was an error loging in.');
                            } 
                        } 
                }); 
            });
        });
    </script> -->
    <!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
    <!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->

</body>

</html>