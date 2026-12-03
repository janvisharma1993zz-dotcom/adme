<?php
// db.php - Database configuration file

require_once __DIR__ . '/../db_config.php';

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name, $db_port);

// Check connection
if ($conn->connect_error) {
    error_log('MySQLi connection failed: ' . $conn->connect_error);
    http_response_code(500);
    die('Database connection error.');
}

// Set charset to utf8mb4
$conn->set_charset('utf8mb4');

// Function to close database connection
function closeConnection($conn, $stmt = null) {
    if ($stmt) {
        $stmt->close();
    }
    if ($conn) {
        $conn->close();
    }
}
?>