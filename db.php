<?php
// ============================================================
// db.php - Database Connection File
// ============================================================
// This file establishes a connection to the MySQL database.
// It is included in other PHP files that need database access.
// Uses MySQLi with prepared statements for security.
// ============================================================

// Database configuration constants
define('DB_HOST', 'localhost');      // Database host (localhost for XAMPP/WAMP)
define('DB_USER', 'root');           // Default MySQL username in XAMPP/WAMP
define('DB_PASS', '');               // Default MySQL password (empty in XAMPP)
define('DB_NAME', 'blood_donor_system'); // Our database name

// Create a new MySQLi connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check if the connection was successful
if ($conn->connect_error) {
    // If connection fails, stop execution and show error
    die("Connection failed: " . $conn->connect_error);
}

// Set the character set to UTF-8 for proper encoding
$conn->set_charset("utf8mb4");
?>
