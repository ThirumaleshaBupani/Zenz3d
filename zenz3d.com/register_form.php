<?php
session_start();
include('dbconfig.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize and validate input
    $f_username = trim(htmlspecialchars($_POST['f_username']));
    $l_username = trim(htmlspecialchars($_POST['l_username']));
    $email_id   = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $mobile_no  = preg_replace('/[^0-9]/', '', $_POST['phone']);
    $address    = trim(htmlspecialchars($_POST['address']));
    $password   = $_POST['password'];

    // Optional: Validate email format
    if (!filter_var($email_id, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    // Optional: Validate phone length
    if (strlen($mobile_no) < 10 || strlen($mobile_no) > 15) {
        die("Invalid phone number.");
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Use prepared statement
    $stmt = $conn->prepare("INSERT INTO users (user_first_name, user_last_name, user_phno, user_email, user_pswd, user_address) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $f_username, $l_username, $mobile_no, $email_id, $hashed_password, $address);

    if ($stmt->execute()) {
        $inserted_id = $stmt->insert_id;

        // Fetch newly inserted user data
        $fetch_stmt = $conn->prepare("SELECT user_id, user_first_name, user_email, user_phno FROM users WHERE user_id = ?");
        $fetch_stmt->bind_param("i", $inserted_id);
        $fetch_stmt->execute();
        $result = $fetch_stmt->get_result();
        $user = $result->fetch_assoc();

        // Set session variables
        $_SESSION['usr_id']    = $user['user_id'];
        $_SESSION['usr_name']  = $user['user_first_name'];
        $_SESSION['usr_email'] = $user['user_email'];
        $_SESSION['usr_phno']  = $user['user_phno'];
        $_SESSION["user_logged_in"] = true;

        header("Location: index.php");
        exit;
    } else {
        echo "Registration failed: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
