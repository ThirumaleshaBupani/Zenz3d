<?php
    session_start();
    session_unset();
    $_SESSION["user_logged_in"] = false;
    session_destroy();  
    header('location:index.php');
    
?>