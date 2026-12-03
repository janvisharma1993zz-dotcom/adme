<?php
// polling.php - heartbeat + optional FCM token update
header('Content-Type: application/json; charset=utf-8');

// Force IST timezone
date_default_timezone_set('Asia/Kolkata');

require_once 'db.php';
$TABLES = require __DIR__ . '/table_config.php';

/* -----------------------------------------
   READ PARAMS (GET or POST)
----------------------------------------- */
$device_id_raw = $_POST['device_id'] ?? $_GET['device_id'] ?? '';
$fcm_raw       = $_POST['fcm_token'] ?? $_GET['fcm_token'] ?? '';

$device_id = is_string($device_id_raw) ? trim($device_id_raw) : '';
$fcm_token = is_string($fcm_raw) ? trim($fcm_raw) : '';

if ($device_id === '') {
    echo json_encode([
        'status'  => 'warning',
        'message' => 'device_id required'
    ]);
    closeConnection($conn);
    exit;
}

/* -----------------------------------------
   BUILD QUERY DYNAMICALLY
----------------------------------------- */
$timestamp = date('Y-m-d H:i:s');

if ($fcm_token !== '') {
    // Update both updated_at + fcm_token
    $sql = "
        UPDATE {$TABLES['APPLICATIONS']}
        SET updated_at = ?, fcm_token = ?
        WHERE device_id = ?
    ";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Prepare failed'
        ]);
        closeConnection($conn);
        exit;
    }

    $stmt->bind_param("sss", $timestamp, $fcm_token, $device_id);

} else {
    // Update only updated_at
    $sql = "
        UPDATE {$TABLES['APPLICATIONS']}
        SET updated_at = ?
        WHERE device_id = ?
    ";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Prepare failed'
        ]);
        closeConnection($conn);
        exit;
    }

    $stmt->bind_param("ss", $timestamp, $device_id);
}

/* -----------------------------------------
   EXECUTE
----------------------------------------- */
if ($stmt->execute()) {

    if ($stmt->affected_rows > 0) {
        echo json_encode([
            'status'        => 'success',
            'message'       => 'Heartbeat received',
            'timestamp'     => $timestamp,
            'fcm_updated'   => ($fcm_token !== ''),
            'timezone'      => 'IST'
        ]);
    } else {
        echo json_encode([
            'status'  => 'warning',
            'message' => 'No matching device_id found'
        ]);
    }

} else {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Execution failed'
    ]);
}

$stmt->close();
closeConnection($conn);
