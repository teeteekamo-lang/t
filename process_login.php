<?php
session_start();

// Handle logout
if (isset($_GET['logout']) && $_GET['logout'] == 1) {
    // Destroy the session
    session_unset();
    session_destroy();
    
    // Redirect to home page
    header("Location: index.php");
    exit();
}

// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'resort_db';

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$email_number = $password = '';
$error = '';

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email_number = trim($_POST['email_number']);
    $password = trim($_POST['password']);

    // Validate input
    if (empty($email_number) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        // Prepare and execute query
        $stmt = $conn->prepare("SELECT id, fullname, email, password FROM users WHERE email = ? OR phone = ?");
        $stmt->bind_param("ss", $email_number, $email_number);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Password is correct, start session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['fullname'];
                $_SESSION['user_email'] = $user['email'];
                
                // Redirect to dashboard or home
                header("Location: index.php");
                exit();
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "User not found. Please check your email.";
        }
        $stmt->close();
    }
}

$conn->close();

// If there's an error, redirect back to login with error message
if (!empty($error)) {
    $_SESSION['error'] = $error;
    header("Location: login.php");
    exit();
}
?>
