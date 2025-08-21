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

$upload_success= false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uploads = $_FILES['objfile']['name'];

    if (!empty($uploads)) {
        $target = "admin/files_uploads/print/";
        $obj = $target . basename($uploads);
        $type = strtolower(pathinfo($obj, PATHINFO_EXTENSION));
        if (in_array($type, ["obj", "stl", "fbx", "3mf", "ply", "x3g"])) {
            $size = $_FILES['objfile']['size'];
            if ($size <= 40960000) {
                $temp = $_FILES['objfile']['tmp_name'];

                if (move_uploaded_file($temp, $obj)) {
                    $sql = "INSERT INTO print_requests (print_img, user_id, user_name, user_email) VALUES ('$uploads', '$us_id', '$usr_name', '$usr_email')";
					$upload_success= true;
                    if (mysqli_query($conn, $sql)) {
                        $recipient = RECIPIENT_NAME . " <" . RECIPIENT_EMAIL . ">";
                        $headers = "From: " . $usr_name . " <" . $usr_email . ">";
                        $msgBody = "Email: " . $usr_email . "\nPhone: " . $usr_phno . "\nFile: " . $uploads;
                        $success = mail($recipient, "New Print Request", $msgBody, $headers);
                    } else {
                        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
                    }
                } else {
                    echo "Can't Upload The File";
                }
            } else {
                echo "The File Size Is Too Big. It Should Be Less Than 40MB";
            }
        } else {
            echo "We only support .obj, .stl, .fbx, .3mf, .ply, .x3g";
        }
    }
}
$currentPage = 'print'; 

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
<title>ZENZ3D | Print</title>
<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">
<style>
    .single-work .column.col-lg-6:nth-child(3) {
        margin-left: 60px;
    }

    .print-form {
    display: flex;
    justify-content: center;
    align-items: center;
    /* min-height: 60vh; */
    background-color: #252525;
    padding-bottom:20px;
}

.card-container {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
    width: 300px;
}

.drag-and-drop {
    border: 2px dashed #007bff;
    border-radius: 5px;
    padding: 20px;
    text-align: center;
    cursor: pointer;
    margin-bottom: 20px;
}

.drag-and-drop:hover {
    background-color: #e9e9e9;
}

.drag-and-drop.drag-over {
    background-color: #d0e7ff;
    border-color: #0056b3;
}

#dragText {
    font-size: 14px;
    color: #555;
    margin: 0;
}

.theme-btn.submit-btn {
    width: 100%;
    padding: 10px;
    background: #007bff;
    color: #fff;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
}

.theme-btn.submit-btn:hover {
    background: #0056b3;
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

<div class="page-wrapper">  
    <?php include('header.php'); ?>
    <section class="page-title">
        <div class="auto-container">
            <h1 class="page-title_heading">Print Your Design</h1>
        </div>
    </section>

    <div class="print-form"> 
        <form method="POST" action="" id="print_form" name="print_form" enctype="multipart/form-data"> 
            <div class="card-container">
                <div class="drag-and-drop" id="dragAndDropArea">
                    <p id="dragText">Drag & Drop a file here or click to select</p>
                    <input type="file" name="objfile" id="objfile" class="custom-file-input" hidden>
                </div>
                <div class="form-group"> 
                    <button type="submit" class="theme-btn submit-btn">Get Estimation</button> 
                </div> 
            </div>
        </form> 
    </div>

    <div class="modal fade" id="estimationModal" tabindex="-1" role="dialog" aria-labelledby="estimationModalLabel" aria-hidden="true"> 
        <div class="modal-dialog" role="document">
            <div class="modal-content"> 
                <div class="modal-header"> 
                    <h5 class="modal-title" id="estimationModalLabel">Estimation Request Submitted</h5> 
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="window.location.href='index.php'"> 
                        <span aria-hidden="true">&times;</span> 
                    </button> 
                </div> 
                <div class="modal-body"> 
                    <div class="text-center">
                        <img src="assets/images/zenz_logo.png" alt="Company Logo" class="img-fluid mb-3" style="max-width: 150px;">
                    </div>
                    <p>Thank you for your submission!</p>
                    <p>Your request for an estimation has been successfully received. Our team of experts will review your specifications and get back to you with a detailed quote shortly.</p>
                    <p>We appreciate your patience. In the meantime, feel free to explore our <a href="services.php">services</a> or check out our <a href="faq.php">FAQ</a> section for more information.</p>
                    <p>If you have any immediate questions, don't hesitate to <a href="contact.php">contact us</a>.</p>
                    <p>We look forward to working with you!</p>
                </div> 
                <div class="modal-footer"> 
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="window.location.href='index.php'">Close</button> 
                </div> 
            </div>
        </div>
    </div>

    <!-- Main Footer -->
    <?php include('footer.php'); ?>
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
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script> 
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<?php if ($upload_success): ?>
<script>
$(document).ready(function() {
    $('#estimationModal').modal('show');
});
</script>
<?php endif; ?>

<script>
    document.addEventListener("DOMContentLoaded", function () {
    const dragAndDropArea = document.getElementById("dragAndDropArea");
    const fileInput = document.getElementById("objfile");
    const dragText = document.getElementById("dragText");

    // Click to trigger file input
    dragAndDropArea.addEventListener("click", () => {
        fileInput.click();
    });

    // Drag and drop events
    dragAndDropArea.addEventListener("dragover", (event) => {
        event.preventDefault();
        dragAndDropArea.classList.add("drag-over");
        dragText.textContent = "Drop file here";
    });

    dragAndDropArea.addEventListener("dragleave", () => {
        dragAndDropArea.classList.remove("drag-over");
        dragText.textContent = "Drag & Drop a file here or click to select";
    });

    dragAndDropArea.addEventListener("drop", (event) => {
        event.preventDefault();
        dragAndDropArea.classList.remove("drag-over");

        if (event.dataTransfer.files.length) {
            fileInput.files = event.dataTransfer.files; // Set files to the input
            dragText.textContent = event.dataTransfer.files[0].name; // Display file name
        }
    });

    // Update text when file is selected manually
    fileInput.addEventListener("change", () => {
        if (fileInput.files.length) {
            dragText.textContent = fileInput.files[0].name;
        }
    });
});
</script>

</body>
</html>
