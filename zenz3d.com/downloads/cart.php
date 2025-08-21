<?php 
session_start(); 
include('../dbconfig.php'); 

// Ensure user is logged in before proceeding
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

// Handle adding to wishlist 
if (isset($_GET['wishlist_id'])) { 
    $model_id = $_GET['wishlist_id']; 
    $user_id = $_SESSION['user_id']; 

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO wishlist (user_id, model_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $model_id);
    
    if ($stmt->execute()) {
        // Successful insertion
    } else {
        // Handle error
        echo "Error adding to wishlist: " . $stmt->error;
    }
    
    $stmt->close();
    header('Location: index.php'); 
    exit(); 
} 

// Handle adding to cart 
if (isset($_GET['cart_id'])) { 
    $model_id = $_GET['cart_id']; 
    $user_id = $_SESSION['user_id']; 

    // Check if the item is already in the cart
    $check_query = "SELECT * FROM cart WHERE user_id = ? AND model_id = ?";
    $stmt_check = $conn->prepare($check_query);
    $stmt_check->bind_param("ii", $user_id, $model_id);
    $stmt_check->execute();
    $result = $stmt_check->get_result();
    
    if ($result->num_rows > 0) {
        // If item is already in the cart, no action needed
    } else {
        // If item is not in the cart, insert it
        $insert_query = "INSERT INTO cart (user_id, model_id) VALUES (?, ?)";
        $stmt_insert = $conn->prepare($insert_query);
        $stmt_insert->bind_param("ii", $user_id, $model_id);
        
        if ($stmt_insert->execute()) {
            // Successful insertion
        } else {
            // Handle error
            echo "Error adding to cart: " . $stmt_insert->error;
        }
        
        $stmt_insert->close();
    }

    $stmt_check->close();
    header('Location: index.php'); 
    exit(); 
}

// Remove item from cart
if (isset($_GET['remove_id'])) {
    $cart_id = $_GET['remove_id'];

    // Sanitize and validate the cart_id to prevent SQL injection
    $stmt = $conn->prepare("DELETE FROM cart WHERE cart_id = ?");
    $stmt->bind_param("i", $cart_id);
    
    if ($stmt->execute()) {
        // Successful deletion
    } else {
        // Handle error
        echo "Error removing item from cart: " . $stmt->error;
    }

    $stmt->close();
    header('Location: cart.php');
    exit();
}
?>
