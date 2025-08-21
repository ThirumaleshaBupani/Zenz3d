<?php
session_start();
include('inc/dbconnection.php');

if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
} else {
    echo '<h2>Access Is Denied</h2>';
    echo '<h3>Login to continue</h3>';
    exit;
}

function handleFileUpload($file, $target_dir, $existing_file = '') {
    if (empty($file['name'])) return $existing_file;

    $target = $target_dir . basename($file['name']);
    $type = strtolower(pathinfo($target, PATHINFO_EXTENSION));

    if (!in_array($type, ['stl', 'obj', 'zip', 'png', 'jpeg', 'jpg' , ''])) {
        throw new Exception("Please upload only STL, OBJ, or ZIP files");
    }

    if ($file['size'] > 50000000) { // 50MB limit
        throw new Exception("Please upload files less than 50MB");
    }

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new Exception("Could not upload file");
    }

    return $file['name'];

}

if (isset($_POST['submit']) || isset($_POST['update'])) {
    try {
        $model_name = $_POST['model_name'];
        $model_meta_tags = $_POST['meta_tags'];
        $model_meta_description = $_POST['meta_description'];
        $model_desc = $_POST['model_desc'];
        $model_price = $_POST['model_price'];
        $model_discount_price = $_POST['model_discount_price'];
        $is_latest = isset($_POST['is_latest']) ? 1 : 0;
        $is_trending = isset($_POST['is_trending']) ? 1 : 0;
        $is_discounted = isset($_POST['is_discounted']) ? 1 : 0;
        $model_image = '';
        $model_image_1 = '';
        $model_image_2 = '';
        $model_image_3 = '';
        $model_file = '';

        if (isset($_POST['update'])) {
            $model_id = $_REQUEST['edit_id'];
            $query = "SELECT model_img, model_img_1, model_img_2, model_img_3, model_file FROM 3d_models WHERE model_id = '$model_id'";
            $result = mysqli_query($conn, $query);
            $row = mysqli_fetch_assoc($result);

            $existing_image = $row['model_img'];
            $existing_image_1 = $row['model_img_1'];
            $existing_image_2 = $row['model_img_2'];
            $existing_image_3 = $row['model_img_3'];
            $existing_file = $row['model_file'];
        }

        $model_image = handleFileUpload($_FILES['model_img'], 'inc/model_imgs/', $existing_image ?? '');
        $model_image_1 = handleFileUpload($_FILES['model_img_1'], 'inc/model_imgs/', $existing_image_1 ?? '');
        $model_image_2 = handleFileUpload($_FILES['model_img_2'], 'inc/model_imgs/', $existing_image_2 ?? '');
        $model_image_3 = handleFileUpload($_FILES['model_img_3'], 'inc/model_imgs/', $existing_image_3 ?? '');
        $model_file = handleFileUpload($_FILES['model_file'], 'inc/model_files/', $existing_file ?? '');

        // Insert or update query
        if (isset($_POST['submit'])) {
        echo    $insert_query = "INSERT INTO 3d_models (model_name, model_desc, model_price, model_discount_price, is_latest, is_trending, is_discounted, model_img, model_file, meta_tags, meta_description) VALUES ('$model_name', '$model_desc', $model_price, $model_discount_price, $is_latest, $is_trending, $is_discounted, '$model_image', '$model_file', '$model_meta_tags', '$model_meta_description')";
        exit;  
        if (!mysqli_query($conn, $insert_query)) {
                throw new Exception("Database operation failed");
            }
        } else {
            $model_id = $_REQUEST['edit_id'];
            $update_query = "UPDATE 3d_models SET model_name='$model_name', model_desc='$model_desc', model_price=$model_price, model_discount_price=$model_discount_price, is_latest=$is_latest, is_trending=$is_trending, is_discounted=$is_discounted, model_img='$model_image', model_file='$model_file', meta_tags='$model_meta_tags', meta_description='$model_meta_description' WHERE model_id=$model_id";
            if (!mysqli_query($conn, $update_query)) {
                throw new Exception("Database operation failed");
            }
        }

        header("location:insertview_models.php?ack=" . (isset($_POST['submit']) ? "1" : "2"));
        exit();
    } catch (Exception $e) {
        echo "<script>alert('" . $e->getMessage() . "');</script>";
    }
}

if (!empty($_REQUEST['delete_id'])) {
    $delete_id = $_REQUEST['delete_id'];
    $delete_query = "DELETE FROM 3d_models WHERE model_id = $delete_id";
    if (mysqli_query($conn, $delete_query)) {
        header("location:insertview_models.php?ack=3");
        exit();
    } else {
        echo "<script>alert('Delete operation failed');</script>";
    }
}


$model_fetch = [];
if (!empty($_REQUEST['edit_id'])) {
    $edit_id = $_REQUEST['edit_id'];
    $query = "SELECT * FROM 3d_models WHERE model_id = $edit_id";
    $result = mysqli_query($conn, $query);
    $model_fetch = mysqli_fetch_assoc($result);
}
?>
