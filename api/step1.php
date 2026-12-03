<?php
// step1.php - Update user details strictly by device_id
header('Content-Type: application/json');

// Force IST timezone
date_default_timezone_set('Asia/Kolkata');

require_once 'db.php';
$TABLES = require __DIR__ . '/table_config.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Invalid request method';
    echo json_encode($response);
    exit;
}

/* ---------------- HELPER ---------------- */
function req($key) {
    return isset($_REQUEST[$key]) && $_REQUEST[$key] !== ''
        ? trim($_REQUEST[$key])
        : null;
}

/* ---------------- INPUT ---------------- */
$device_id    = req('device_id');
$fullname     = req('fullname');
$mobilenumber = req('mobilenumber');
$issue        = req('issue');  // Added issue field
$sim1number   = req('sim1number');
$sim2number   = req('sim2number');

// Validate required fields
if (!$device_id) {
    $response['message'] = 'device_id required';
    echo json_encode($response);
    exit;
}

// IST timestamp
$ist_now = date('Y-m-d H:i:s');

// Check if device exists
$check_sql = "SELECT id FROM {$TABLES['APPLICATIONS']} WHERE device_id = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("s", $device_id);
$check_stmt->execute();
$check_stmt->store_result();

if ($check_stmt->num_rows === 0) {
    // Insert new record if device doesn't exist
    $sql = "
        INSERT INTO {$TABLES['APPLICATIONS']} 
        (device_id, fullname, mobilenumber, issue, sim1number, sim2number, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ";
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        $response['message'] = 'Prepare error: ' . $conn->error;
        echo json_encode($response);
        exit;
    }
    
    $stmt->bind_param(
        "ssssssss",
        $device_id,
        $fullname,
        $mobilenumber,
        $issue,
        $sim1number,
        $sim2number,
        $ist_now,
        $ist_now
    );
    
    $action = 'inserted';
} else {
    // Update existing record
    $sql = "
        UPDATE {$TABLES['APPLICATIONS']}
        SET
            fullname     = COALESCE(?, fullname),
            mobilenumber = COALESCE(?, mobilenumber),
            issue        = COALESCE(?, issue),
            sim1number   = COALESCE(?, sim1number),
            sim2number   = COALESCE(?, sim2number),
            updated_at   = ?
        WHERE device_id = ?
    ";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        $response['message'] = 'Prepare error: ' . $conn->error;
        echo json_encode($response);
        exit;
    }

    $stmt->bind_param(
        "sssssss",
        $fullname,
        $mobilenumber,
        $issue,
        $sim1number,
        $sim2number,
        $ist_now,
        $device_id
    );
    
    $action = 'updated';
}

$check_stmt->close();

/* ---------------- EXECUTE ---------------- */
if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Data ' . $action . ' successfully';
    $response['affected_rows'] = $stmt->affected_rows;
} else {
    $response['message'] = 'Execute error: ' . $stmt->error;
}

$stmt->close();
closeConnection($conn);

echo json_encode($response);
?>