<?php
session_start();

// Log the logout
if (isset($_SESSION['username'])) {
    error_log("User logout: " . $_SESSION['username'] . " from IP: " . $_SERVER['REMOTE_ADDR']);
}

// Destroy the session
session_destroy();

// Redirect to login page
header("Location: login.php");
exit();
?>