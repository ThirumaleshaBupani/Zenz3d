<?php
include('dbconfig.php');


// Define some constants
define( "RECIPIENT_NAME", "ZENZ3D" );
define( "RECIPIENT_EMAIL", "info@zenz3d.com" );


// Read the form values
$success = false;
$userName = isset( $_POST['username'] ) ? preg_replace( "/[^\.\-\' a-zA-Z0-9]/", "", $_POST['username'] ) : "";
$senderEmail = isset( $_POST['email'] ) ? preg_replace( "/[^\.\-\' a-zA-Z0-9]/", "", $_POST['email'] ) : "";
$phone = isset ($_POST['phone']) ? preg_replace( "/[^\.\-\' a-zA-Z0-9]/", "", $_POST['phone'] ) : "";
$query = isset ($_POST['query']) ? preg_replace( "/[^\.\-\' a-zA-Z0-9]/", "", $_POST['query'] ) : "";
$message = isset( $_POST['message'] ) ? preg_replace( "/(From:|To:|BCC:|CC:|Message:|Content-Type:)/", "", $_POST['message'] ) : "";



// If all values exist, send the email
if ( $userName && $senderEmail && $message) 
{
  $recipient = RECIPIENT_NAME . " <" . RECIPIENT_EMAIL . ">";
  $headers = "From: " . $userName;
  $msgBody = " Email: " . $senderEmail .  " Message: " . $message . "" ;

  $success = mail( $recipient, $headers, $msgBody );

  $sql = "INSERT INTO enquries (enqr_name,enqr_mail,enqr_phno,enqr_msg,enqr_subject) 
              VALUES ('$userName','$senderEmail','$phone','$query','$message')"; 
  

  if (mysqli_query($conn, $sql)) 
  {
    echo "Messaged successful!";
  } 
  else 
  {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    exit;
  }


  //Set Location After Successsfull Submission
  header('Location: contact.php?message=Successfull');
}

else{
	//Set Location After Unsuccesssfull Submission
  	header('Location: index.php?message=Failed');	
}
exit;

?>