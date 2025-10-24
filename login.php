<?php
session_start();
include "database.php";

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Check if user exists
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // Verify password
        if(password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['username'];
            header("Location: ../dashboard.html");
            exit;
        } else {
            $_SESSION['error'] = "Incorrect password!";
            header("Location: ../login.html");
            exit;
        }
    } else {
        $_SESSION['error'] = "User not found!";
        header("Location: ../login.html");
        exit;
    }

} else {
    echo "Invalid request method.";
}
?>
