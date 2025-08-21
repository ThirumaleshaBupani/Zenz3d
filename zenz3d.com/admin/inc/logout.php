<?php 
session_start();  // Start the session

// Expire session cookie (optional but recommended for complete logout)
setcookie(session_name(), '', time() - 3600, '/');  

include('dbconnection.php');  // Database connection (optional)

session_unset();  // Unset all session variables
session_destroy();  // Destroy the session

header("location:../index.php");  // Redirect to admin login page
exit();  // Ensure no further code is executed
?>
