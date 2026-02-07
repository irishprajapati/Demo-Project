<?php
/**
 * db.php - Database Connection File
 * Connects to MySQL database using mysqli
 */

// Database configuration
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'student_db';

// Create mysqli connection
$conn = new mysqli($host, $user, $password, $database);

// Check if connection failed
if ($conn->connect_error) {
    // Stop execution and display error message
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set charset to UTF-8 for proper character handling
$conn->set_charset("utf8mb4");
?>
