<?php
session_start();
include('../dbconfig.php');

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['usr_id'])) {
    die('User is not logged in.');
}

$ud_id = $_SESSION['usr_id'];
$ud_name = $_SESSION['usr_name'];
$ud_phno = $_SESSION['usr_phno'];
$ud_adrs = $_SESSION['usr_addr'];

$subtotal = 0;
$tax_rate = 0.18; 
$discount = 0; 
$model_ids = []; 

$sql_cart_models = "SELECT * FROM cart WHERE user_id = ? ORDER BY added_date DESC";
$stmt = mysqli_prepare($conn, $sql_cart_models);
if (!$stmt) {
    die('mysqli_prepare failed: ' . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, "i", $ud_id); 
mysqli_stmt_execute($stmt);
$cart_models = mysqli_stmt_get_result($stmt);

if (!$cart_models) {
    die('Error executing query: ' . mysqli_error($conn));
}

// Loop through cart items
while ($model = mysqli_fetch_assoc($cart_models)) {
    $model_ids[] = $model['model_id']; 
    $model_query = "SELECT model_price, model_discount_price, is_discounted FROM 3d_models WHERE model_id = ?";
    $model_stmt = mysqli_prepare($conn, $model_query);
    if (!$model_stmt) {
        die('mysqli_prepare failed: ' . mysqli_error($conn));
    }
    mysqli_stmt_bind_param($model_stmt, "i", $model['model_id']);
    mysqli_stmt_execute($model_stmt);
    $model_result = mysqli_stmt_get_result($model_stmt);
    
    if ($model_result && mysqli_num_rows($model_result) > 0) {
        $model_data = mysqli_fetch_assoc($model_result);
        
        // Check if the model is discounted or not
        if ($model_data['is_discounted'] == 1) {
            $subtotal += $model_data['model_discount_price'];
        } else {
            $subtotal += $model_data['model_price'];
        }
    }
}

// Calculate taxes and total
$taxes = $subtotal * $tax_rate;
$total = $subtotal + $taxes - $discount;

// Insert into purchases table
$sql = "INSERT INTO purchases (user_id, total_price) VALUES (?, ?)";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die('mysqli_prepare failed: ' . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, "id", $ud_id, $total); 
if (mysqli_stmt_execute($stmt)) {
    $purchase_id = mysqli_insert_id($conn); 

    // Loop through the model_ids to insert into purchase_items table
    foreach ($model_ids as $model_id) {
        $model_query = "SELECT model_price, model_discount_price, is_discounted FROM 3d_models WHERE model_id = ?";
        $model_stmt = mysqli_prepare($conn, $model_query);
        if (!$model_stmt) {
            die('mysqli_prepare failed: ' . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($model_stmt, "i", $model_id);
        mysqli_stmt_execute($model_stmt);
        $model_result = mysqli_stmt_get_result($model_stmt);
        
        if ($model_result && mysqli_num_rows($model_result) > 0) {
            $model_data = mysqli_fetch_assoc($model_result);
            
            // Calculate model price based on discount status
            $model_price = ($model_data['is_discounted'] == 1) ? $model_data['model_discount_price'] : $model_data['model_price'];
            
            // Insert item into purchase_items table with the correct price
            $item_sql = "INSERT INTO purchase_items (purchase_id, model_id, price) VALUES (?, ?, ?)";
            $item_stmt = mysqli_prepare($conn, $item_sql);
            if (!$item_stmt) {
                die('mysqli_prepare failed: ' . mysqli_error($conn));
            }
            mysqli_stmt_bind_param($item_stmt, "iid", $purchase_id, $model_id, $model_price);
            mysqli_stmt_execute($item_stmt);
        }
    }

    // Remove items from cart after purchase
    foreach ($model_ids as $model_id) {
        $delete_from_cart_sql = "DELETE FROM cart WHERE user_id = ? AND model_id = ?";
        $delete_stmt = mysqli_prepare($conn, $delete_from_cart_sql);
        if (!$delete_stmt) {
            die('mysqli_prepare failed: ' . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($delete_stmt, "ii", $ud_id, $model_id);
        mysqli_stmt_execute($delete_stmt);
    }

    // Redirect to checkout complete page
    header("Location: checkout-complete.php");
    exit(); 
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
