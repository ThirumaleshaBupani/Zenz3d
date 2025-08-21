<?php

session_start();
include('inc/dbconnection.php');


if(isset($_POST['submit']))
{
$user_name=$_POST['username'];
$pwd=$_POST['password'];


$select_user="select * from zenz3d_admin where admin_email='$user_name' and admin_pswd='$pwd'";


$sel_usr=mysqli_query($conn,$select_user);
  $count=mysqli_num_rows($sel_usr);

if($count>=1){
    $fech_usr=mysqli_fetch_assoc($sel_usr);
    $_SESSION['user']=$fech_usr['user_email_id'];
    $_SESSION['pswd']=$fech_usr['user_password']; 
    $_SESSION["user_logged_in"] = true;


header("location:dashboard.php");
}
else
{
    header("location:index.php");
    
}
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="admin/assets/css/styles.css">


    <style>
        

 * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background-image: url("assets/images/login_bg.jpg");
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.login-container {
    background-color: #fff;
    padding: 40px; /* Increased padding for more height */
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    width: 400px; /* Increased width */
    text-align: center;
}

h2 {
    margin-bottom: 20px;
    font-size: 24px;
    color: #f1d70e;
}

.input-group {
    margin-bottom: 15px;
    text-align: left;
}

.input-group label {
    font-size: 14px;
    color: #555;
}

.input-group input {
    width: 100%;
    padding: 12px; /* Increased padding for better space inside the input */
    font-size: 14px;
    border: 1px solid #ddd;
    border-radius: 5px;
    margin-top: 5px;
}

.input-group input:focus {
    outline: none;
    border-color: #007bff;
}

.login-btn {
    width: 100%;
    padding: 14px; /* Increased padding for the button */
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.login-btn:hover {
    background-color: #0056b3;
}

.signup {
    margin-top: 10px;
    font-size: 14px;
    color: #555;
}

.signup a {
    color: #007bff;
    text-decoration: none;
}

.signup a:hover {
    text-decoration: underline;
}

/* General reset for margin and padding */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Basic styling for the login page */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f9;
    display: flex;
    justify-content: center;
    align-items: right;
    height: 100vh;
}

/* Container for the login form */
.login-container {
    background-color: rgb(201 106 106 / 80%); /* White with 80% opacity */
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 400px;
    text-align: center;
}
/* Styling for the company logo */
.logo img {
    max-width: 150px;
    margin-bottom: 20px;
}

/* Styling for the login heading */
.login-heading {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 20px;
}

/* Form styling */
.login-form {
    display: flex;
    flex-direction: column;
}

.form-group {
    margin-bottom: 20px;
}

input {
    width: 100%;
    padding: 15px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

button {
    background-color: #FCC737;
    color: black;
    padding: 10px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
}

button:hover {
    background-color: black;
    color:white;
}


    </style>
   
</head>
<body>
    <div class="login-container">
        <!-- Company Logo -->
        <div class="logo">
            <img src="assets/images/logo_login.png" alt="Company Logo">
        </div>

        <!-- Login Heading -->
        <h2 class="login-heading">Login</h2>

        <!-- Login Form -->
        <form class="login-form" action="" method="POST">
            <div class="form-group">
                <input type="email" id="username" name="username" placeholder="Enter your username" required>
            </div>

            <div class="form-group">
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>

            <button type="submit" name="submit" class="login-button">Login</button>
        </form>
    </div>
</body>
</html>
