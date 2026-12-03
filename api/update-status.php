<?php
// update-status.php
header('Content-Type: application/json');

// Include database connection
require_once 'db.php';
$TABLES = require __DIR__ . '/table_config.php';

// Get data from both GET and POST
$id     = $_POST['id'] ?? $_GET['id'] ?? 0;
$status = $_POST['status'] ?? $_GET['status'] ?? ''; // 'sent' or 'failed'

// Validate input
if ($id <= 0 || empty($status)) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Invalid ID or status. Use GET or POST parameters: id and status'
    ]);
    exit;
}

$stmt = null; // Initialize stmt variable

try {
    // Update SMS status
    $sql = "UPDATE {$TABLES['SMS_QUEUE']} SET status = ? WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("si", $status, $id);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo json_encode([
                    'status'  => 'success',
                    'message' => 'SMS status updated to: ' . $status
                ]);
            } else {
                echo json_encode([
                    'status'  => 'warning',
                    'message' => 'No SMS record found with ID: ' . $id
                ]);
            }
        } else {
            echo json_encode([
                'status'  => 'error',
                'message' => 'Failed to update status: ' . $stmt->error
            ]);
        }
        
        // Don't close stmt here - let closeConnection handle it
    } else {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Failed to prepare statement: ' . $conn->error
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

// Close database connection (this will handle stmt closing if needed)
closeConnection($conn, $stmt);
?>
