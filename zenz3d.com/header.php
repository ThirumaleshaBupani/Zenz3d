<?php 
session_start();
include('dbconfig.php');
// echo $_SESSION['usr_id'];
// exit;
?>

<header class="main-header">
			
			<!-- Header Lower -->
			<div class="header-lower">
				<div class="auto-container">
					<div class="inner-container">
						<div class="d-flex justify-content-between align-items-center flex-wrap" style="justify-content:center;">
							
							<div class="logo-box">
								<div class="logo"><a href="https://zenz3d.com"><img src="assets/images/zenz_logo.png" alt="" title=""></a></div>
							</div>
							
							<div class="nav-outer d-flex flex-wrap">
								<!-- Main Menu -->
								<nav class="main-menu navbar-expand-md">
									<div class="navbar-header">
										<!-- Toggle Button -->    	
										<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
											<span class="icon-bar"></span>
											<span class="icon-bar"></span>
											<span class="icon-bar"></span>
										</button>
									</div>
									
									<div class="navbar-collapse collapse clearfix" id="navbarSupportedContent" style="margin-right:17px;">
										<ul class="navigation clearfix">
											<li><a href="https://zenz3d.com">Home</a></li>
											<li><a href="Aboutus.php">About US</a></li>
											<li><a href="Services.php">Services</a></li>
										    <li><a href="downloads/">Downloads</a></li>
											<li><a href="Gallery.php">Gallery</a></li>
											<!-- <li><a href="Faq.php">FAQ</a></li> -->
											<li><a href="Contactus.php">Contact US</a></li>
											
											<?php if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true): ?>
											<!-- Display this when logged in -->
                                        	<li>
												<a href="Print.php">Print</a>
												
											</li> 
											<li>
												<a href="downloads/account-dashboard.php">
												My Account
												</a>
											</li>
                                    		<?php else: ?>
                                        		<li><a href="Register.php">Sign UP</a></li> 
                                    		<?php endif; ?>
										</ul>
									</div>
								</nav>
							</div>
	
							<!-- Mobile Navigation Toggler -->
							<div class="mobile-nav-toggler">
								<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-menu-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 6l16 0" /><path d="M4 12l16 0" /><path d="M4 18l16 0" /></svg>
							</div>
							
						</div>
					</div>
				</div>
			</div>
			<!--End Header Lower-->
			
			<!-- Mobile Menu  -->
			<div class="mobile-menu">
				<div class="menu-backdrop"></div>
				<div class="close-btn"><span class="icon fa-solid fa-xmark fa-fw"></span></div>
				
				<nav class="menu-box">
					<div class="nav-logo"><a href="index.php"><img src="assets/images/zenz_logo.png" alt="" title=""></a></div>
					<div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
				</nav>
			</div>
			<!-- End Mobile Menu -->
		
		</header>
		<!-- <style>
			.bx {
    font-family: boxicons !important;
    font-weight: 400;
    font-style: normal;
    font-variant: normal;
    line-height: inherit;
    display: inline-block;
    text-transform: none;
    speak: none;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}
</style> -->