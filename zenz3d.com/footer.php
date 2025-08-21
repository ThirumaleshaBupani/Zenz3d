<?php 
include('dbconfig.php');
?>
<footer class="main-footer">
		<div class="auto-container">
			<!-- Widgets Section -->
			<div class="widgets-section">
				<div class="row clearfix">
					
					<!-- Footer Column -->
					<div class="footer-column col-lg-8 col-md-12 col-sm-12">
						<h2>Interested in working with us? <a href="mailto:info@zenz3d.com">info@zenz3d.com</a></h2>
						<ul class="footer_socials" style="padding-left:0px;">
    						<li style="max-width: 14px;">
        						<a href="https://www.facebook.com">
           						<i class="fa-brands fa-facebook-f" style="transform: none !important; margin-right:10px;"></i> 
        						</a>
    						</li>
    						<li style="max-width: 37px;">
        						<a href="https://www.instagram.com/zenz3d/">
        					    <i class="fa-brands fa-instagram" style="transform: none !important; margin-right:10px;"></i> 
        						</a>
    						</li>
							<li>
        						<a href="https://wa.me/message/G7QSCKEUUYMAF1">
            					<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="20" height="20" viewBox="0 0 50 50"style="filter: invert(1)">
									<path d="M25,2C12.318,2,2,12.318,2,25c0,3.96,1.023,7.854,2.963,11.29L2.037,46.73c-0.096,0.343-0.003,0.711,0.245,0.966 C2.473,47.893,2.733,48,3,48c0.08,0,0.161-0.01,0.24-0.029l10.896-2.699C17.463,47.058,21.21,48,25,48c12.682,0,23-10.318,23-23 S37.682,2,25,2z M36.57,33.116c-0.492,1.362-2.852,2.605-3.986,2.772c-1.018,0.149-2.306,0.213-3.72-0.231 c-0.857-0.27-1.957-0.628-3.366-1.229c-5.923-2.526-9.791-8.415-10.087-8.804C15.116,25.235,13,22.463,13,19.594 s1.525-4.28,2.067-4.864c0.542-0.584,1.181-0.73,1.575-0.73s0.787,0.005,1.132,0.021c0.363,0.018,0.85-0.137,1.329,1.001 c0.492,1.168,1.673,4.037,1.819,4.33c0.148,0.292,0.246,0.633,0.05,1.022c-0.196,0.389-0.294,0.632-0.59,0.973 s-0.62,0.76-0.886,1.022c-0.296,0.291-0.603,0.606-0.259,1.19c0.344,0.584,1.529,2.493,3.285,4.039 c2.255,1.986,4.158,2.602,4.748,2.894c0.59,0.292,0.935,0.243,1.279-0.146c0.344-0.39,1.476-1.703,1.869-2.286 s0.787-0.487,1.329-0.292c0.542,0.194,3.445,1.604,4.035,1.896c0.59,0.292,0.984,0.438,1.132,0.681 C37.062,30.587,37.062,31.755,36.57,33.116z"></path>
								</svg> 
        						</a>
    						</li>
							<li>
        						<a href="https://makerworld.com/en/@ZENZ_CREATIONS">
            					<img src="assets/images/icons/makerslab_logo.ico" style="filter: invert(1);max-height:30px;max-width:30px;" alt="Makerworld Logo"> 
        						</a>
    						</li>
							<li>
        						<a href="https://g.co/kgs/qf81EAP">
           						<i class="fa-brands fa-google" style="transform: none !important; margin-right:10px;"></i> 
        						</a>
    						</li>
						</ul>
						<h4 style="color: white;padding-left:none ! important;">Somajiguda, Hyderabad</h4>
					</div>
					<!-- Footer Column -->
					<div class="footer-column col-lg-4 col-md-12 col-sm-12">
						<ul class="footer_navs">
							<!-- <li><a href="Aboutus.php">About <i class="fa-solid fa-arrow-right fa-fw"></i></a></li>
							<li><a href="Services.php">Services <i class="fa-solid fa-arrow-right fa-fw"></i></a></li>
							<li><a href="Contactus.php">Contact <i class="fa-solid fa-arrow-right fa-fw"></i></a></li> -->
							<li><a href="Faq.php">FAQ <i class="fa-solid fa-arrow-right fa-fw"></i></a></li>
							<li><a href="Careers.php">Careers <i class="fa-solid fa-arrow-right fa-fw"></i></a></li>
							<li><a href="Blog.php">Blog <i class="fa-solid fa-arrow-right fa-fw"></i></a></li>
							<?php if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true): ?>
                                <li>
									<a href="Print.php">Print Your Design <i class="fa-solid fa-arrow-right fa-fw"></i></a>						
								</li> 
								<!-- Display this when logged in -->
                            <?php else: ?>
                                <li><a href="Register.php">Register/Login <i class="fa-solid fa-arrow-right fa-fw"></i></a></li> <!-- Display this when not logged in -->
                            <?php endif; ?>
						</ul>
					</div>
				</div>
			</div>
		</div>
		<div class="footer-bottom">
			<div class="auto-container">
				<div class="d-flex justify-content-between align-items-center flex-wrap">
					<div class="footer_copyright">&copy; <a href="https://www.inamsolutions.com/">Inam Solution pvt ltd</a></div>
			</a>
				</div>
			</div>
		</div>
			</div>
		</div>
	</footer>
	<!-- Back to Top Button -->
<a href="#" id="back-to-top" title="Back to top"><i class="fa fa-arrow-up"></i></a>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Custom Script for Back to Top Button -->
<script>
    $(document).ready(function(){
        // Check to see if the window is top if not then display button
        $(window).scroll(function(){
            if ($(this).scrollTop() > 100) {
                $('#back-to-top').fadeIn();
            } else {
                $('#back-to-top').fadeOut();
            }
        });

        // Click event to scroll to top
        $('#back-to-top').click(function(){
            $('html, body').animate({scrollTop : 0},800);
            return false;
        });
    });
</script>

<!-- Styles for Back to Top Button -->
<style>
#back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    background-color:rgba(26, 115, 232, 0);
    color: white;
    text-align: center;
    line-height: 50px;
    border-radius: 50%;
    display: none;
    z-index: 1000;
    transition: all 0.3s ease;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0);
}

#back-to-top:hover {
    background-color: #0c47b5;
    opacity: 0.8;
    transform: scale(1.1);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0);
}

#back-to-top i {
    font-size: 24px;
    transition: transform 0.3s ease;
}

#back-to-top:hover i {
    transform: rotate(360deg);
}
</style>
