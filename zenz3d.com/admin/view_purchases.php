<?php
session_start();
include('inc/dbconnection.php');

// Check user login
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    echo '<h2>Access Is Denied</h2>';
    echo '<h3>Login to continue</h3>';
    exit;
}

$edit_mode = isset($_GET['edit_id']);
$purchase_data = null;

if ($edit_mode) {
    $purchase_id = $_GET['edit_id'];
    $purchase_query = "SELECT * FROM purchases WHERE purchase_id = $purchase_id";
    $purchase_result = mysqli_query($conn, $purchase_query);
    $purchase_data = mysqli_fetch_assoc($purchase_result);

    if (!$purchase_data) {
        header("Location: view_purchases.php");
        exit;
    }
}

// Handle form submission for adding or updating purchase
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $total_price = $_POST['total_price'];
    $payment_status = $_POST['payment_status'];
    $payment_method = $_POST['payment_method'];
    $transaction_id = $_POST['transaction_id'];

    if ($edit_mode) {
        $update_query = "UPDATE purchases SET 
                            user_id = '$user_id', 
                            total_price = '$total_price',
                            payment_status = '$payment_status', 
                            payment_method = '$payment_method', 
                            transaction_id = '$transaction_id' 
                         WHERE purchase_id = $purchase_id";
        mysqli_query($conn, $update_query);
        header("Location: view_purchases.php?ack=2");
    } else {
        $insert_query = "INSERT INTO purchases (user_id, total_price, payment_status, payment_method, transaction_id) 
                         VALUES ('$user_id', '$total_price', '$payment_status', '$payment_method', '$transaction_id')";
        mysqli_query($conn, $insert_query);
        $purchase_id = mysqli_insert_id($conn);
        
        // Handle insertion of purchase items
        if (isset($_POST['items'])) {
            $items = $_POST['items']; 
            foreach ($items as $model_id) {
                $item_insert_query = "INSERT INTO purchase_items (purchase_id, model_id, price) 
                      VALUES ('$purchase_id', '$model_id', 
                              (SELECT CASE 
                                      WHEN is_discounted = 1 THEN model_discount_price 
                                      ELSE model_price 
                                      END 
                               FROM 3d_models 
                               WHERE model_id = '$model_id'))";

                mysqli_query($conn, $item_insert_query);
            }
        }

        header("Location: view_purchases.php?ack=1");
    }
}
if (isset($_GET['delete_id'])) {
    $purchase_id = $_GET['delete_id'];

    
    $delete_items_query = "DELETE FROM purchase_items WHERE purchase_id = $purchase_id";
    $delete_items_result = mysqli_query($conn, $delete_items_query);
    
    if ($delete_items_result) {
        
        $delete_purchase_query = "DELETE FROM purchases WHERE purchase_id = $purchase_id";
        $delete_purchase_result = mysqli_query($conn, $delete_purchase_query);
        
        if ($delete_purchase_result) {
            header("Location: view_purchases.php?ack=3"); 
            exit;
        } else {
            echo "Error deleting purchase record.";
        }
    } else {
        echo "Error deleting purchase items.";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    
    <!-- loader-->
    <link href="assets/css/pace.min.css" rel="stylesheet" />
    <script src="assets/js/pace.min.js"></script>

    <!--plugins-->
    <!--plugins-->
    <link href="assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
    <link href="assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
    <link href="assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link href="assets/plugins/datatable/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
    
    <link href="assets/plugins/datetimepicker/css/classic.css" rel="stylesheet" />
    <link href="assets/plugins/datetimepicker/css/classic.time.css" rel="stylesheet" />
    <link href="assets/plugins/datetimepicker/css/classic.date.css" rel="stylesheet" />
    <link rel="stylesheet" href="assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

    <!-- CSS Files -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/bootstrap-extended.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">

    <!--Theme Styles-->
    <link href="assets/css/dark-theme.css" rel="stylesheet" />
    <link href="assets/css/semi-dark.css" rel="stylesheet" />
    <link href="assets/css/header-colors.css" rel="stylesheet" />

   <?php include('inc/title.php'); ?>
  </head>
<body>
<div class="wrapper">
    <?php include('inc/header.php'); ?>
    <?php include('inc/sidebar.php'); ?>

    <div class="page-content-wrapper">
        <div class="page-content">
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">3D Purchases</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0 align-items-center">
                            <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add/Edit 3D Purchases</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card shadow-lg border-light rounded-3">
                        <div class="card-header px-4 py-3 bg-primary text-white text-center py-4">
                            <h5 class="mb-0">Add/Edit Purchases</h5>
                        </div>
                        <div class="card-body p-4">
                            <form action="" method="POST" class="needs-validation" novalidate>
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0 text-uppercase"><?php echo $edit_mode ? 'Edit Purchase' : 'Add Purchase'; ?></h6>
                                    </div>
                                    <div class="card-body">
                                        <!-- User ID -->
                                        <div class="mb-3">
                                            <label for="user_id" class="form-label">User ID</label>
                                            <input type="number" name="user_id" id="user_id" class="form-control" value="<?php echo $edit_mode ? $purchase_data['user_id'] : ''; ?>" required>
                                        </div>

                                        <!-- Total Price -->
                                        <div class="mb-3">
                                            <label for="total_price" class="form-label">Total Price</label>
                                            <input type="number" step="1" name="total_price" id="total_price" class="form-control" value="<?php echo $edit_mode ? $purchase_data['total_price'] : ''; ?>" required>
                                        </div>

                                        <!-- Payment Status -->
                                        <div class="mb-3">
                                            <label for="payment_status" class="form-label">Payment Status</label>
                                            <select name="payment_status" id="payment_status" class="form-control" required>
                                                <option value="pending" <?php echo ($edit_mode && $purchase_data['payment_status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                                <option value="completed" <?php echo ($edit_mode && $purchase_data['payment_status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                                                <option value="failed" <?php echo ($edit_mode && $purchase_data['payment_status'] == 'failed') ? 'selected' : ''; ?>>Failed</option>
                                            </select>
                                        </div>

                                        <!-- Payment Method -->
                                        <div class="mb-3">
                                            <label for="payment_method" class="form-label">Payment Method</label>
                                            <input type="text" name="payment_method" id="payment_method" class="form-control" value="<?php echo $edit_mode ? $purchase_data['payment_method'] : ''; ?>" >
                                        </div>

                                        <!-- Transaction ID -->
                                        <div class="mb-3">
                                            <label for="transaction_id" class="form-label">Transaction ID</label>
                                            <input type="text" name="transaction_id" id="transaction_id" class="form-control" value="<?php echo $edit_mode ? $purchase_data['transaction_id'] : ''; ?>" >
                                        </div>

                                        <!-- Items -->
                                        <div class="mb-3">
                                            <label for="items" class="form-label">Items</label>
                                            <select name="items[]" id="items" class="form-control" multiple>
                                                <?php
                                                // Fetch all 3D models (items)
                                                $models_query = "SELECT model_id, model_name FROM 3d_models"; 
                                                $models_result = mysqli_query($conn, $models_query);
                                                while ($model = mysqli_fetch_assoc($models_result)) {
                                                    $selected = ($edit_mode && in_array($model['model_id'], explode(',', $purchase_data['model_ids']))) ? 'selected' : '';
                                                    echo "<option value='{$model['model_id']}' $selected>{$model['model_name']}</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-primary"><?php echo $edit_mode ? 'Update Purchase' : 'Add Purchase'; ?></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <h6 class="mb-0 text-uppercase">Purchases List</h6>
            <hr/>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example2" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Purchase ID</th>
                                    <th>User ID</th>
                                    <th>Total Price</th>
                                    <th>Payment Status</th>
                                    <th>Payment Method</th>
                                    <th>Transaction ID</th>
                                    <th>Items</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php          
                                // Fetch all purchases
                                $purchase_fetch_query = 'SELECT * FROM purchases';
                                $model_result = mysqli_query($conn, $purchase_fetch_query);
                                while ($row = mysqli_fetch_assoc($model_result)) {
                                    $purchase_id = $row['purchase_id'];

                                    // Fetch related items for each purchase
                                    $items_query = "SELECT model_name FROM purchase_items pi JOIN 3d_models m ON pi.model_id = m.model_id WHERE pi.purchase_id = $purchase_id";
                                    $items_result = mysqli_query($conn, $items_query);
                                    $items = [];
                                    while ($item = mysqli_fetch_assoc($items_result)) {
                                        $items[] = $item['model_name']; // Collect item names
                                    }
                                    $items_list = implode(', ', $items); // Show the item names
                                ?>
                                <tr>
                                    <td><?php echo $row['purchase_id']; ?></td>
                                    <td><?php echo $row['user_id']; ?></td>
                                    <td><?php echo $row['total_price']; ?></td>
                                    <td><?php echo $row['payment_status']; ?></td>
                                    <td><?php echo $row['payment_method']; ?></td>
                                    <td><?php echo $row['transaction_id']; ?></td>
                                    <td><?php echo $items_list; ?></td>
                                    <td>
                                        <a href='view_purchases.php?edit_id=<?php echo $row['purchase_id']; ?>' class='btn btn-info btn-sm'>Edit</a>
                                        <a href='view_purchases.php?delete_id=<?php echo $row['purchase_id']; ?>' class='btn btn-danger btn-sm' onclick='return confirm("Are you sure you want to delete this?")'>Delete</a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Start switcher -->
<div class="switcher-body">
    <button class="btn btn-primary btn-switcher shadow-sm" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasScrolling" aria-controls="offcanvasScrolling">
        <ion-icon name="color-palette-outline" class="me-0"></ion-icon>
    </button>
    <div class="offcanvas offcanvas-end shadow border-start-0 p-2" data-bs-scroll="true" data-bs-backdrop="false"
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



<!-- Main JS-->
<script src="assets/js/main.js"></script>


<script>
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
	
<?php 
if(!empty($_REQUEST['ack']))
{
	if($_REQUEST['ack']==1)
	{
		?>
		<script>
		$(document).ready(function(){
			swal.fire({
				
			title:'Success!',
			text:'Data Registered or Submitted',
			icon:'success',
			confirmButton:'Okey'
			});
			//redirect after 3 seconds
		setTimeout(function(){window.location='view_purchases.php';},3000);
			
		});
		</script>
		
		<?php
		
	}
}

?>

<?php 
if(!empty($_REQUEST['ack']))
{
	if($_REQUEST['ack']==2)
	{
		?>
		<script>
		$(document).ready(function(){
			swal.fire({
				
			title:'Success!',
			text:'Data Updated Succesfully',
			icon:'success',
			confirmButton:'Okey'
			});
			//redirect after 3 seconds
		setTimeout(function(){window.location='view_purchases.php';},3000);
			
		});
		</script>
		
		<?php
		
	}
}

?>

<?php 
if(!empty($_REQUEST['ack']))
{
	if($_REQUEST['ack']==3)
	{
		?>
		<script>
		$(document).ready(function(){
			swal.fire({
				
			title:'Success!',
			text:'Data Deleted Succesfully',
			icon:'success',
			confirmButton:'Okey'
			});
			//redirect after 3 seconds
		setTimeout(function(){window.location='view_purchases.php';},3000);
			
		});
		</script>
		
		<?php
		
	}
}

?>

</body>
</html>
