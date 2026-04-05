<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is NOT logged in as an admin
if (!isset($_SESSION['admin_id'])) {
    // If not an admin, redirect to the login page
    header("Location: ../login.php");
    exit();
}
?>
