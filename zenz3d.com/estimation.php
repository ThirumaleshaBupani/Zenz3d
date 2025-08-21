<?php
session_start();
include('dbconfig.php');
$us_id = $_SESSION['usr_id'];
$usr_email = $_SESSION['usr_email'];
$usr_phno = $_SESSION['usr_phno'];
$usr_name = $_SESSION['usr_name']; 

// Define some constants
define("RECIPIENT_NAME", "ZENZ3D");
define("RECIPIENT_EMAIL", "print@zenz3d.com");

// Read the form values
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uploads = $_FILES['objfile']['name'];

    if (!empty($uploads)) {
        $target = "admin/files_uploads/print/";
        $obj = $target . basename($uploads);
        $type = strtolower(pathinfo($obj, PATHINFO_EXTENSION));
        if ($type == "obj" || $type == "stl" || $type == "fbx" || $type == "3mf" || $type == "ply" || $type == "x3g") {
            $size = $_FILES['objfile']['size'];
            if ($size <= 40960000) {
                $temp = $_FILES['objfile']['tmp_name'];

                if (move_uploaded_file($temp, $obj)) 
                {
                    // File uploaded successfully
                } 
                else 
                {
                    echo "Can't Upload The File";
                    exit;
                }
            } 
            else 
            {
                echo "The File Size Is Too Big It Should Be Less Than 50MB";
                exit;
            }
        } 
        else 
        {
            echo "We only support .obj, .stl, .fbx, .3mf, .ply, .x3g";
            exit;
        }
    }

    $sql = "INSERT INTO print_requests (print_img, user_id,user_name,user_email) VALUES ('$uploads', '$us_id','$usr_name','$usr_email')";

    if (mysqli_query($conn, $sql)) {
        // echo "File Uploaded Successfully";

        if ($usr_name && $usr_email && $usr_phno) {
            $recipient = RECIPIENT_NAME . " <" . RECIPIENT_EMAIL . ">";
            $headers = "From: " . $usr_name;
            $msgBody = "Email: " . $usr_email . " Phone: " . $usr_phno;
            $msgBody .= " File: " . $uploads;
            $success = mail($recipient, "New Print Request", $msgBody, $headers);
            
        } 
        else 
        {
            // Set Location After Unsuccessful Submission
            header('Location: index.php?message=Failed');
        }
    } 
    else 
    {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
    //  header("location:index.php");
    exit;
}
?>
