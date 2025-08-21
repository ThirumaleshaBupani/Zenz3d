<?php 

include('dbconfig.php');
$currentPage = 'register'; 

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

<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (!empty($seoSettings['description'])): ?>
        <meta name="description" content="<?php echo htmlspecialchars($seoSettings['description']); ?>">
    <?php endif; ?>
    <?php if (!empty($keywords)): ?>
        <meta name="keywords" content="<?php echo htmlspecialchars(implode(', ', array_map('trim', $keywords))); ?>">
    <?php endif; ?>
<title>ZENZ3D | Create Your Account to Get Started</title>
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
	.contact-form
{
	padding: 20px 103px !important;
}
@media only screen and (min-width: 1500px)
{
	.contact-form
	{
        padding: 20px 150px !important; 
    }
}
@media only screen and (min-width: 1400px)
{
	.contact-form
	{
        padding: 20px 103px !important;
    }
}
@media only screen and (min-width: 1300px)
{
	.contact-form
	{
        padding: 20px 95px !important;
    }
}
@media only screen and (min-width: 1200px)
{
	.contact-form
	{
        padding: 20px 77px !important;
    }
}
@media only screen and (min-width: 1100px)
{
	.contact-form
	{
        padding: 20px 50px !important;
    }
}
@media only screen and (min-width: 1000px)
{
	.contact-form
	{
        padding: 20px 35px !important;
    }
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
	<?php include('header.php');?>
	<!-- End Main Header -->

	<!-- Page Title -->
	<section class="page-title">
		<div class="auto-container">
			<h1 class="page-title_heading" style="padding-top: 43px;">Register</h1>
			<div class="page-title_text">Already Have An Account <a href="login.php">click here</a></div>
		</div>
	</section>
	<!-- End Page Title -->

	<!--Register Form-->
	<div class="contact-form">
		<form method="POST" action="register_form.php" id="register_form" name="register_form">
			<div class="row clearfix">
				<div class="col-lg-6 col-md-6 col-sm-12 form-group">
					<input type="text" name="f_username" title="First Name*" placeholder="First Name*" required>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-12 form-group">
					<input type="text" name="l_username" title="Last Name*" placeholder="Last Name*" required>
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
				<div class="col-lg-6 col-md-6 col-sm-12 form-group">
					<input type="password" name="password" title="Password" placeholder="Password*" required>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-12 form-group">
					<input type="password" name="c_password" title="Confirm Password" placeholder="Confirm Password*" required>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-12 form-group">
					<div class="page-title_text">By registering you agree to our
					<a href="#" data-toggle="modal" data-target="#termsModal" >Terms & Conditions</a> ,
					<a href="#" data-toggle="modal" data-target="#privacyModal" >Privacy Policy</a>
					</div>
				</div>

				<div class="col-lg-12 col-md-12 col-sm-12 form-group">
					<button type="submit" name="submit" class="theme-btn submit-btn">Submit</button>
				</div>

			</div>
		</form>
	</div>
	
	<!-- Modal for Terms and Conditions -->
	<div class="modal fade" id="termsModal" tabindex="-1" role="dialog" aria-labelledby="termsModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="termsModalLabel">Terms & Conditions</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background-color: #F28B0C;">
						<span aria-hidden="true" >&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<p class="t_c" style="margin-bottom: 0px;"><b>Force Majeure</b></p>
					<p class="t_c" style="margin-bottom: 0px;">We are not liable for any delays or failures in performance caused by circumstances beyond our reasonable control, including but not limited to natural disasters, war, or technical failures.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Model Leaks</b></p>
					<p class="t_c" style="margin-bottom: 0px;">We are not responsible for any loss or damage resulting from the leakage or unauthorized access to your models or designs uploaded to our platform.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Data Retention</b></p>
					<p class="t_c" style="margin-bottom: 0px;">We retain your personal data for as long as necessary to provide our services and as required by applicable laws.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Third-Party Content</b></p>
					<p class="t_c" style="margin-bottom: 0px;">We are not responsible for any third-party content posted on our website. Such content is the responsibility of the third-party provider.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Service Availability</b></p>
					<p class="t_c" style="margin-bottom: 0px;">We do not guarantee that our services will always be available or uninterrupted. We may experience hardware, software, or other problems or need to perform maintenance related to the website, resulting in interruptions, delays, or errors.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Indemnification</b></p>
					<p class="t_c" style="margin-bottom: 0px;">You agree to indemnify and hold harmless ZENZ3D, its affiliates, and their respective officers, directors, employees, and agents from any claims, damages, or expenses arising from your use of our services.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Notices</b></p>
					<p class="t_c" style="margin-bottom: 0px;">Any notices or communications required under these terms will be provided electronically and deemed received when sent.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Third-Party Services</b></p>
					<p class="t_c" style="margin-bottom: 0px;">Our website may include links to third-party websites, services, or resources. These third parties are not under our control, and we are not responsible for their content or services.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Cookies</b></p>
					<p class="t_c" style="margin-bottom: 0px;">We use cookies to enhance your experience on our website. By using our site, you consent to our use of cookies. For more information, please refer to our Cookie Policy.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>User-Generated Content</b></p>
					<p class="t_c" style="margin-bottom: 0px;">Any content that you submit to our website, including comments, feedback, and reviews, becomes our property. We may use this content for marketing and other purposes.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Data Privacy</b></p>
					<p class="t_c" style="margin-bottom: 0px;">We respect your privacy and are committed to protecting your personal data. For details on how we collect and use your data, please refer to our Privacy Policy.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Refund Policy</b></p>
					<p class="t_c" style="margin-bottom: 0px;">Please refer to our Refund Policy for details on returns and refunds. We reserve the right to refuse refunds in certain circumstances.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Entire Agreement</b></p>
					<p class="t_c" style="margin-bottom: 0px;">These terms constitute the entire agreement between you and ZENZ3D regarding your use of our services and supersede all prior agreements and understandings.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Legal Compliance</b></p>
					<p class="t_c" style="margin-bottom: 0px;">You agree to comply with all applicable laws, statutes, and regulations regarding your use of our services. You are solely responsible for ensuring that your use of our services is lawful.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Account Suspension</b></p>
					<p class="t_c" style="margin-bottom: 0px;">We reserve the right to suspend or terminate your account if we suspect any fraudulent or malicious activities.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>User Data</b></p>
					<p class="t_c" style="margin-bottom: 0px;">We may collect and use user data for analysis, research, and marketing purposes. You consent to our collection and use of your data as described in our Privacy Policy.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Social Media Integration</b></p>
					<p class="t_c" style="margin-bottom: 0px;">Our website may include social media features, which may collect your IP address and track your interactions. Your use of these features is governed by the privacy policies of the respective social media platforms.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Changes to Services</b></p>
					<p class="t_c" style="margin-bottom: 0px;">We may update our services and features from time to time, and we reserve the right to change or discontinue any aspect of our services at any time.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Promotional Offers</b></p>
					<p class="t_c" style="margin-bottom: 0px;">We may offer promotional deals that are subject to specific terms and conditions. Promotional offers are available for a limited time and may not be combined with other offers.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Introduction</b></p>
					<p class="t_c" style="margin-bottom: 0px;">Welcome to ZENZ3D. By accessing or using our website, you agree to comply with and be bound by these Terms and Conditions. If you do not agree with any part of these terms, you must not use our website.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Eligibility</b></p>
					<p class="t_c" style="margin-bottom: 0px;">By using our website, you affirm that you are at least 18 years of age, or if you are under 18, you have obtained parental or guardian consent to use our website.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Intellectual Property</b></p>
					<p class="t_c" style="margin-bottom: 0px;">All content on this website, including text, graphics, logos, and images, is the property of ZENZ3D or its licensors. Unauthorized use of any content is prohibited.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>User Account</b></p>
					<p class="t_c" style="margin-bottom: 0px;">You are responsible for maintaining the confidentiality of your account and password. You agree to accept responsibility for all activities that occur under your account.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Prohibited Activities</b></p>
					<p class="t_c" style="margin-bottom: 0px;">You may not use our website for any illegal or unauthorized purpose. You agree to comply with all applicable laws regarding your use of our services.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Waiver</b></p>
					<p class="t_c" style="margin-bottom: 0px;">Our failure to enforce any right or provision of these terms will not be considered a waiver of those rights.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Electronic Communications</b></p>
					<p class="t_c" style="margin-bottom: 0px;">By using our services, you consent to receiving electronic communications from us. These communications may include notices about your account, promotional offers, and other information.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Termination</b></p>
					<p class="t_c" style="margin-bottom: 0px;">We reserve the right to terminate your access to our website and services if you violate any of these terms. Upon termination, you must cease all use of our website and destroy any content obtained from it.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Data Security</b></p>
					<p class="t_c" style="margin-bottom: 0px;">We implement appropriate security measures to protect your personal information from unauthorized access, disclosure, or destruction. However, no data transmission over the internet or electronic storage can be guaranteed to be 100% secure.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>User Liability</b></p>
					<p class="t_c" style="margin-bottom: 0px;">You are responsible for any damages or losses caused by your use of our services in violation of these terms.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Subscription</b></p>
					<p class="t_c" style="margin-bottom: 0px;">If you subscribe to any of our services, you agree to pay all fees associated with your subscription. We reserve the right to change subscription fees at any time.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Advertising</b></p>
					<p class="t_c" style="margin-bottom: 0px;">We may include advertising on our website, which helps us keep our services free for users. Advertisers are responsible for ensuring that their ads comply with all applicable laws and regulations.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Severability</b></p>
					<p class="t_c" style="margin-bottom: 0px;">If any provision of these terms is found to be unenforceable, the remaining provisions will remain in full force and effect.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Miscellaneous</b></p>
					<p class="t_c" style="margin-bottom: 0px;">These terms and conditions, along with our Privacy Policy and any other legal notices published on our website, constitute the entire agreement between you and ZENZ3D regarding your use of our services.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Accessibility</b></p>
					<p class="t_c" style="margin-bottom: 0px;">We strive to ensure that our website is accessible to users with disabilities. If you encounter any accessibility issues, please contact us.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Dispute Resolution</b></p>
					<p class="t_c" style="margin-bottom: 0px;">Any disputes arising out of or relating to these terms shall be resolved through arbitration in Balapur, Telangana. The arbitration shall be conducted in English.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Partnerships</b></p>
					<p class="t_c" style="margin-bottom: 0px;">We may collaborate with partners to provide additional services. Your interactions with these partners are subject to their terms and conditions.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Legal Compliance</b></p>
					<p class="t_c" style="margin-bottom: 0px;">You agree to comply with all applicable laws, statutes, and regulations regarding your use of our services. You are solely responsible for ensuring that your use of our services is lawful.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Refund Policy</b></p>
					<p class="t_c" style="margin-bottom: 0px;">Please refer to our Refund Policy for details on returns and refunds. We reserve the right to refuse refunds in certain circumstances.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>User Feedback</b></p>
					<p class="t_c" style="margin-bottom: 0px;">We welcome your feedback and may use it to improve our services without any obligation to compensate you. By providing feedback, you grant us a perpetual, royalty-free license to use it.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Social Media Integration</b></p>
					<p class="t_c" style="margin-bottom: 0px;">Our website may include social media features, which may collect your IP address and track your interactions. Your use of these features is governed by the privacy policies of the respective social media platforms.</p>

					<p class="t_c" style="margin-bottom: 0px;"><b>Third-Party Services</b></p>
					<p class="t_c" style="margin-bottom: 0px;">Our website may include links to third-party websites, services, or resources. These third parties are not under our control, and we are not responsible for their content or services.</p>
					</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>

	<!-- Modal for Terms and Conditions -->
	<div class="modal fade" id="privacyModal" tabindex="-1" role="dialog" aria-labelledby="privacyModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="privacyModalLabel">Privacy Policy</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background-color: #F28B0C;">
						<span aria-hidden="true" >&times;</span>
					</button>
				</div>
				<div class="modal-body">
    <p class="t_c" style="margin-bottom: 0px;"><b>Privacy Policy</b></p>
    <p class="t_c" style="margin-bottom: 0px;">Effective Date: 18-01-2025</p>
    <p class="t_c" style="margin-bottom: 0px;">Welcome to ZENZ3D! Your privacy is important to us. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our website and services. By accessing or using our website, you agree to this Privacy Policy.</p>
    
    <p class="t_c" style="margin-bottom: 0px;"><b>1. Information We Collect</b></p>
    <p class="t_c" style="margin-bottom: 0px;"><b>1.1 Personal Information</b></p>
    <ul>
        <li>Name</li>
        <li>Email address</li>
        <li>Phone number</li>
        <li>Billing and shipping addresses</li>
        <li>Payment details (processed securely through third-party payment gateways)</li>
    </ul>
    <p class="t_c" style="margin-bottom: 0px;"><b>1.2 Non-Personal Information</b></p>
    <ul>
        <li>IP address</li>
        <li>Browser type and version</li>
        <li>Operating system</li>
        <li>Referring website</li>
        <li>Activity logs on our platform</li>
    </ul>
    <p class="t_c" style="margin-bottom: 0px;"><b>1.3 Uploaded Content</b></p>
    <ul>
        <li>Models, designs, and other files you upload to our platform.</li>
    </ul>
    
    <p class="t_c" style="margin-bottom: 0px;"><b>2. How We Use Your Information</b></p>
    <p class="t_c" style="margin-bottom: 0px;">We use the information we collect for the following purposes:</p>
    <ul>
        <li>To provide and improve our services</li>
        <li>To process transactions and fulfill your orders</li>
        <li>To send you administrative communications, such as order confirmations</li>
        <li>To personalize your experience on our platform</li>
        <li>To analyze usage patterns and improve website performance</li>
        <li>For marketing purposes, with your consent</li>
        <li>To comply with legal and regulatory requirements</li>
        <li>To develop insights and business intelligence that allow us to enhance our products and services, or create new offerings</li>
        <li>To partner with third-party advertisers who may contact you regarding their services, which could include offers tailored to your preferences based on your interactions with our platform</li>
    </ul>

    <p class="t_c" style="margin-bottom: 0px;"><b>3. Data Retention</b></p>
    <p class="t_c" style="margin-bottom: 0px;">We retain your personal data for as long as necessary to:</p>
    <ul>
        <li>Provide our services</li>
        <li>Comply with legal obligations</li>
        <li>Resolve disputes</li>
        <li>Enforce our agreements</li>
    </ul>

    <p class="t_c" style="margin-bottom: 0px;"><b>4. Sharing Your Information</b></p>
    <p class="t_c" style="margin-bottom: 0px;">We may sell, share, or rent your personal information to third parties, including but not limited to advertisers, data aggregators, and business partners. This sharing allows us to:</p>
    <ul>
        <li>Provide targeted advertisements and promotions</li>
        <li>Enhance our business relationships</li>
        <li>Develop joint marketing efforts with trusted partners</li>
    </ul>
    <p class="t_c" style="margin-bottom: 0px;"><b>4.1 With Service Providers</b></p>
    <ul>
        <li>We may share your data with trusted third-party service providers to:</li>
        <li>Process payments</li>
        <li>Host and maintain our website</li>
        <li>Provide customer support</li>
    </ul>
    <p class="t_c" style="margin-bottom: 0px;"><b>4.2 With Third-Party Partners</b></p>
    <ul>
        <li>We may share your personal and non-personal information with third-party advertisers, data aggregators, or analytics providers. This sharing helps us provide targeted offers, advertisements, and other content that aligns with your preferences.</li>
    </ul>
    <p class="t_c" style="margin-bottom: 0px;"><b>4.3 Legal Obligations</b></p>
    <ul>
        <li>We may disclose your information to comply with applicable laws, regulations, or legal processes.</li>
    </ul>
    <p class="t_c" style="margin-bottom: 0px;"><b>4.4 Business Transfers</b></p>
    <ul>
        <li>In the event of a merger, acquisition, or sale of assets, your information may be transferred as part of that transaction.</li>
    </ul>

    <p class="t_c" style="margin-bottom: 0px;"><b>5. Data Security</b></p>
    <p class="t_c" style="margin-bottom: 0px;">We implement appropriate technical and organizational measures to protect your data from unauthorized access, loss, or destruction. However, no data transmission over the internet or electronic storage can be guaranteed to be 100% secure.</p>

    <p class="t_c" style="margin-bottom: 0px;"><b>6. Cookies</b></p>
    <p class="t_c" style="margin-bottom: 0px;">We use cookies to enhance your browsing experience. Cookies allow us to:</p>
    <ul>
        <li>Remember your preferences</li>
        <li>Analyze website traffic</li>
        <li>Deliver targeted advertisements</li>
    </ul>
    <p class="t_c" style="margin-bottom: 0px;">By using our site, you consent to our use of cookies. For more information, refer to our Cookie Policy.</p>

    <p class="t_c" style="margin-bottom: 0px;"><b>7. User Rights</b></p>
    <p class="t_c" style="margin-bottom: 0px;">You have the following rights regarding your personal data:</p>
    <ul>
        <li>Access: Request access to your data</li>
        <li>Correction: Request corrections to your data</li>
        <li>Deletion: Request the deletion of your data</li>
        <li>Withdrawal of Consent: Withdraw consent for specific data processing activities</li>
    </ul>
    <p class="t_c" style="margin-bottom: 0px;">To exercise your rights, please contact us at [Insert Contact Email].</p>

    <p class="t_c" style="margin-bottom: 0px;"><b>8. Third-Party Services and Content</b></p>
    <p class="t_c" style="margin-bottom: 0px;">Our website may include links to third-party websites or services. We are not responsible for the privacy practices of these third parties. Please review their privacy policies before interacting with them.</p>

    <p class="t_c" style="margin-bottom: 0px;"><b>9. Social Media Features</b></p>
    <p class="t_c" style="margin-bottom: 0px;">Our website may include social media features that collect your IP address and track your interactions. Your use of these features is governed by the privacy policies of the respective social media platforms.</p>

    <p class="t_c" style="margin-bottom: 0px;"><b>10. International Data Transfers</b></p>
    <p class="t_c" style="margin-bottom: 0px;">If you are accessing our website from outside [Insert Hosting Country], your data may be transferred to, stored, and processed in [Insert Hosting Country]. By using our services, you consent to this transfer.</p>

    <p class="t_c" style="margin-bottom: 0px;"><b>11. Changes to This Privacy Policy</b></p>
    <p class="t_c" style="margin-bottom: 0px;">We may update this Privacy Policy from time to time. Any changes will be posted on this page, and the "Effective Date" will be updated. Your continued use of our website after any changes signifies your acceptance of the updated policy.</p>

    <p class="t_c" style="margin-bottom: 0px;"><b>12. Contact Us</b></p>
    <p class="t_c" style="margin-bottom: 0px;">If you have any questions about this Privacy Policy or our data practices, please contact us:</p>
    <ul>
        <li>Email: info@zenz3d.com</li>
        <li>Phone: +91 9390288323</li>
        <li>Address: Somajiguda</li>
    </ul>
    <p class="t_c" style="margin-bottom: 0px;">Thank you for trusting ZENZ3D with your personal data.</p>
</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>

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
<!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
<!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->

</body>
</html>