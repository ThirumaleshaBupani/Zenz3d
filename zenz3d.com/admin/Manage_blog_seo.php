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
    $blog_id = $_POST['blog_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $keywords = $_POST['keywords'];

    // Insert or update blog_seo
    $query = "INSERT INTO blog_seo (blog_id, title, description, keywords) 
              VALUES ('$blog_id', '$title', '$description', '$keywords') 
              ON DUPLICATE KEY UPDATE title='$title', description='$description', keywords='$keywords'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Blog SEO settings updated successfully');</script>";
    } else {
        echo "<script>alert('Failed to update Blog SEO settings');</script>";
    }
}

// Fetch existing blog SEO settings
$query = "SELECT bs.*, b.blog_title FROM blog_seo bs 
          JOIN blog b ON bs.blog_id = b.blog_id";
$result = mysqli_query($conn, $query);
$blog_seo = [];
while ($row = mysqli_fetch_assoc($result)) {
    $blog_seo[] = $row;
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

    <?php include('inc/title.php'); ?>
</head>
<body>

<!-- start wrapper -->
<div class="wrapper">
    <?php 
    include('inc/header.php'); 
    include('inc/sidebar.php');
    ?>
    <!-- start page content wrapper -->
    <div class="page-content-wrapper">
        <!-- start page content -->
        <div class="page-content">

            <!-- start breadcrumb -->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Manage Blog SEO</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0 align-items-center">
                            <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Blog SEO Settings</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!-- end breadcrumb -->

            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card shadow-lg border-light rounded-3">
                        <div class="card-header px-4 py-3 bg-primary text-white text-center py-4">
                            <h5 class="mb-0">Manage Blog SEO Settings</h5>
                        </div>
                        <div class="card-body p-4">
                            <form id="seoForm" method="POST" action="">

                                <div class="row mb-3">
                                    <label for="blog_id" class="col-sm-3 col-form-label">Blog ID</label>
                                    <div class="col-sm-9">
                                        <input type="number" class="form-control" id="blog_id" name="blog_id" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="title" class="col-sm-3 col-form-label">Title</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="title" name="title" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="description" class="col-sm-3 col-form-label">Description</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="keywords" class="col-sm-3 col-form-label">Keywords</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control" id="keywords" name="keywords" rows="2" required></textarea>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">Save Blog SEO Settings</button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <h6 class="mb-0 text-uppercase">Existing Blog SEO Settings</h6>
            <hr/>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example2" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Blog Title</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Keywords</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($blog_seo as $setting): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($setting['blog_title']); ?></td>
                                        <td><?php echo htmlspecialchars($setting['title']); ?></td>
                                        <td><?php echo htmlspecialchars($setting['description']); ?></td>
                                        <td><?php echo htmlspecialchars($setting['keywords']); ?></td>
                                        <td><a href='?edit_id=<?php echo $fetch_type['gal_id'];?>' class='btn btn-info btn-sm'>Edit</a>
                                            <a href='?delete_id=<?php echo $fetch_type['gal_id'];?>' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Back To Top Button -->
            <a href="javaScript:;" class="back-to-top"><ion-icon name="arrow-up-outline"></ion-icon></a>
            <!-- End Back To Top Button -->

            <!-- Start footer -->
            <?php include("inc/footer.php"); ?>
            <!-- End footer -->

            <!-- Start switcher -->
            <div class="switcher-body">
                <button class="btn btn-primary btn-switcher shadow-sm" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvasScrolling" aria-controls="offcanvasScrolling">
                    <ion-icon name="color-palette-outline" class="me-0"></ion-icon>
                </button>
                <div class="offcanvas offcanvas-end shadow border-start-0 p-2" data-bs-scroll="true" data-bs-backdrop="false"
                    tabindex="-1" id="offcanvasScrolling">
                    <div class="offcanvas-header border-bottom">
                        <h5         " class="offcanvas-end shadow border-start-0 p-2" data-bs-scroll="true" data-bs-backdrop="false"
                    tabindex="-1" id="offcanvasScrolling">
                    <div class="offcanvas-header border-bottom">
                        <h5 class="offcanvas-title" id="offcanvasScrollingLabel">Theme Customizer</h5>
                        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
                    </div>
                    <div class="offcanvas-body">
                        <h6 class="mb-0">Theme Variation</h6>
                        <hr>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="LightTheme" value="option1" checked>
                            <label class="form-check-label" for="LightTheme">Light</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="DarkTheme" value="option2">
                            <label class="form-check-label" for="DarkTheme">Dark</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="SemiDark" value="option3">
                            <label class="form-check-label" for="SemiDark">Semi Dark</label>
                        </div>
                        <hr />
                        <h6 class="mb-0">Header Colors</h6>
                        <hr />
                        <div class="header-colors-indicators">
                            <div class="row row-cols-auto g-3">
                                <div class="col">
                                    <div class="indicator headercolor1" id="headercolor1"></div>
                                </div>
                                <div class="col">
                                    <div class="indicator headercolor2" id="headercolor2"></div>
                                </div>
                                <div class="col">
                                    <div class="indicator headercolor3" id="headercolor3"></div>
                                </div>
                                <div class="col">
                                    <div class="indicator headercolor4" id="headercolor4"></div>
                                </div>
                                <div class="col">
                                    <div class="indicator headercolor5" id="headercolor5"></div>
                                </div>
                                <div class="col">
                                    <div class="indicator headercolor6" id="headercolor6"></div>
                                </div>
                                <div class="col">
                                    <div class="indicator headercolor7" id="headercolor7"></div>
                                </div>
                                <div class="col">
                                    <div class="indicator headercolor8" id="headercolor8"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End switcher -->
        </div>
    </div>
</div>
<!-- End wrapper -->

<!-- JS Files-->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

<!-- Plugins -->
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<script src="assets/plugins/validation/jquery.validate.min.js"></script>
<script src="assets/plugins/validation/validation-script.js"></script>
<script src="assets/plugins/datetimepicker/js/picker.js"></script>
<script src="assets/plugins/datetimepicker/js/picker.time.js"></script>
<script src="assets/plugins/datetimepicker/js/picker.date.js"></script>
<script src="assets/plugins/bootstrap-material-datetimepicker/js/moment.min.js"></script>
<script src="assets/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.min.js"></script>

<script>
    $(document).ready(function () {
        $('#example2').DataTable();
    });

    // Example starter JavaScript for disabling form submissions if there are invalid fields
    (function () {
        'use strict'
        // Fetch all the forms we want to apply custom Bootstrap validation styles to
        var forms = document.querySelectorAll('.needs-validation')
        // Loop over them and prevent submission
        Array.prototype.slice.call(forms)
        .forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()
</script>

<!-- Main JS-->
<script src="assets/js/main.js"></script>

</body>
</html>
