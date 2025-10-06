<?php
// Database connection configuration
$db_host = getenv('DB_HOST') ?: 'localhost';
$db_user = getenv('DB_USER') ?: 'labuser';
$db_password = getenv('DB_PASSWORD') ?: 'labpassword123';
$db_name = getenv('DB_NAME') ?: 'customdb';

// Create connection
$conn = new mysqli($db_host, $db_user, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to prevent some injection techniques
$conn->set_charset("utf8");
?>