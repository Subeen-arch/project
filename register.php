<?php
session_start();
include "database.php";

// Only run if form is submitted via POST
if($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize input
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Check if username or email exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' OR email='$email'");
    if(mysqli_num_rows($check) > 0) {
        $_SESSION['error'] = "Username or email already exists!";
        header("Location: ../register.html");
        exit;
    }

    // Insert new user
    $query = "INSERT INTO users (username,email,password) VALUES ('$username','$email','$password')";
    if(mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Registration successful! Please login.";
        header("Location: ../login.html");
        exit;
    } else {
        $_SESSION['error'] = "Database error: " . mysqli_error($conn);
        header("Location: ../register.html");
        exit;
    }
} else {
    // If page accessed directly
    echo "Invalid request method.";
}
?>
