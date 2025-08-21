<?php
session_start();
include('inc/dbconnection.php');

// Check if the user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    echo '<h2>Access Is Denied</h2>';
    echo '<h3>Login to continue</h3>';
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $page_name = $_POST['page_name'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $keywords = $_POST['keywords'];

    $query = "INSERT INTO seo_settings (page_name, title, description, keywords) 
              VALUES ('$page_name', '$title', '$description', '$keywords') 
              ON DUPLICATE KEY UPDATE title='$title', description='$description', keywords='$keywords'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('SEO settings updated successfully');</script>";
    } else {
        echo "<script>alert('Failed to update SEO settings');</script>";
    }
}

// Fetch existing SEO settings
$query = "SELECT * FROM seo_settings";
$result = mysqli_query($conn, $query);
$seo_settings = [];
while ($row = mysqli_fetch_assoc($result)) {
    $seo_settings[] = $row;
}
?>

<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->

    <!-- Loader -->
    <link href="assets/css/pace.min.css" rel="stylesheet" />
    <script src="assets/js/pace.min.js"></script>

    <!-- Plugins -->
    <link href="assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
    <link href="assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
    <link href="assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="assets/plugins/datatable/css/dataTables.bootstrap5.min.css" rel="stylesheet" />

    <!-- CSS Files -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/bootstrap-extended.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">

    <!-- Theme Styles -->
    <link href="assets/css/dark-theme.css" rel="stylesheet" />
    <link href="assets/css/semi-dark.css" rel="stylesheet" />
    <link href="assets/css/header-colors.css" rel="stylesheet" />


</head>
<body>
<div class="container mt-5">
    <h1>Manage SEO Settings</h1>
    <form method="POST" action="">
        <div class="mb-3">
            <label for="page_name" class="form-label">Page Name</label>
            <input type="text" class="form-control" id="page_name" name="page_name" required>
        </div>
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label for="keywords" class="form-label">Keywords</label>
            <textarea class="form-control" id="keywords" name="keywords" rows="2" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Save SEO Settings</button>
    </form>

    <h2 class="mt-5">Existing SEO Settings</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Page Name</th>
                <th>Title</th>
                <th>Description</th>
                <th>Keywords</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($seo_settings as $setting): ?>
                <tr>
                    <td><?php echo htmlspecialchars($setting['page_name']); ?></td>
                    <td><?php echo htmlspecialchars($setting['title']); ?></td>
                    <td><?php echo htmlspecialchars($setting['description']); ?></td>
                    <td><?php echo htmlspecialchars($setting['keywords']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<!-- JS Files-->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<!-- Plugins -->
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<script src="assets/plugins/validation/jquery.validate.min.js"></script>
<script src="assets/plugins/validation/validation-script.js"></script>
<script src="assets/plugins/datetimepicker/js/picker.date.js"></script>
<script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
<script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
<script src="assets/js/table-datatable.js"></script>
<script src="assets/plugins/datetimepicker/js/legacy.js"></script>
<script src="assets/plugins/datetimepicker/js/picker.js"></script>
<script src="assets/plugins/datetimepicker/js/picker.time.js"></script>
<script src="assets/plugins/datetimepicker/js/picker.date.js"></script>
<script src="assets/plugins/bootstrap-material-datetimepicker/js/moment.min.js"></script>
<script src="assets/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.min.js"></script>
<script src="assets/js/form-date-time-pickers.js"></script>
</body>
</html>
