<?php
session_start();
include('dbconfig.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_id = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT user_id, user_first_name, user_email, user_phno, user_address FROM users WHERE user_email = ? AND user_pswd = ?";
    
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "ss", $email_id, $password);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            mysqli_stmt_bind_result($stmt, $user_id, $user_first_name, $user_email, $user_phno, $user_address);

            if (mysqli_stmt_fetch($stmt)) {
                $_SESSION['usr_id'] = $user_id;
                $_SESSION['usr_name'] = $user_first_name;
                $_SESSION['usr_email'] = $user_email;
                $_SESSION['usr_phno'] = $user_phno;
                $_SESSION['usr_addr'] = $user_address;
                $_SESSION["user_logged_in"] = true;

                
                header("location:index.php");
                exit;
            }
        } else {
            echo "Invalid email or password.";
            header("location:login.php");
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparing the query: " . mysqli_error($conn);
    }
    mysqli_close($conn);
} else {
    echo "Invalid request method.";
}

exit;
?>
