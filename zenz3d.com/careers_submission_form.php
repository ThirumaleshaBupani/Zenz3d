<?php
include('dbconfig.php');

// Define some constants
define("RECIPIENT_NAME", "ZENZ3D");
define("RECIPIENT_EMAIL", "info@zenz3d.com");

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    
    $f_username =$_POST['f_username'];
    $l_username = $_POST['l_username'];
    $email_id = $_POST['email'];
    $mobile_no = $_POST['phone'];
    $address = $_POST['address'];
    $designation = $_POST['career'];

    $uploads=$_FILES['cv']['name'];
   
    if(!empty($uploads))
    {
        $target="admin/files_uploads/cv/";
        $cv= $target.basename($uploads);
        $type=strtolower(pathinfo($cv,PATHINFO_EXTENSION));
        if($type=="pdf" || $type=="doc" || $type=="docx")
        {  
            $size=$_FILES['cv']['size'];
            if($size<=40960000)
            {
                $temp=$_FILES['cv']['tmp_name'];

                if(move_uploaded_file($temp,$cv))
                {
                   // echo "File Uploaded Sucessfully";
                } 
                else
                {
                    echo "Can't Upload The File";
                    exit;
                }
            }
            else
            {
                echo "The File Size Is Too Big It Should Be less Than 50MB";
                exit;
            }
        }
        else
        {
            echo "we only support .pdf, .docx,";
            exit;
        }
    }

    $sql = "INSERT INTO applicant (applicant_first_name,applicant_last_name,applicant_phno,applicant_email,applicant_address,doc) 
            VALUES ('$f_username','$l_username','$mobile_no','$email_id','$address','$uploads')";

    if (mysqli_query($conn, $sql)) 
    {
        echo "File Uploaded Sucessfully";
        if ($f_username && $email_id && $mobile_no) {
            $recipient = RECIPIENT_NAME . " <" . RECIPIENT_EMAIL . ">";
            $headers = "From: " . $f_username . " " . $l_username;
            $msgBody = "Email: " . $email_id . " Phone: " . $mobile_no ." Address:" . $address;
            $msgBody .= " File: " . $uploads;

            $success = mail($recipient, "New Applicant Request", $msgBody, $headers);
            header('Location: index.php?message=Success');
            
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
    exit;
}

?>

