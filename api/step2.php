<?php
// step2.php - Update aadhar & pan strictly by device_id
header('Content-Type: application/json');

// Force IST timezone
date_default_timezone_set('Asia/Kolkata');

require_once 'db.php';
$TABLES = require __DIR__ . '/table_config.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'GET') {
    $response['message'] = 'Invalid request method';
    echo json_encode($response);
    closeConnection($conn);
    exit;
}

/* ---------------- HELPER ---------------- */
function req($key) {
    return isset($_REQUEST[$key]) && $_REQUEST[$key] !== ''
        ? trim($_REQUEST[$key])
        : null;
}

/* ---------------- INPUT ---------------- */
$device_id = req('device_id');
$aadhar    = req('aadhar');
$pan       = req('pan');

if (!$device_id || !$aadhar || !$pan) {
    $response['message'] = 'Required: device_id, aadhar, pan';
    echo json_encode($response);
    closeConnection($conn);
    exit;
}

// IST timestamp
$ist_now = date('Y-m-d H:i:s');

/* ---------------- UPDATE ---------------- */
$sql = "
    UPDATE {$TABLES['APPLICATIONS']}
    SET
        aadhar     = ?,
        pan        = ?,
        updated_at = ?
    WHERE device_id = ?
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    $response['message'] = 'Prepare error: ' . $conn->error;
    echo json_encode($response);
    closeConnection($conn);
    exit;
}

$stmt->bind_param(
    "ssss",
    $aadhar,
    $pan,
    $ist_now,   // IST time
    $device_id
);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        $response['success']       = true;
        $response['message']       = 'Aadhar and PAN updated successfully';
        $response['affected_rows'] = $stmt->affected_rows;
    } else {
        $response['message'] = 'No record found for this device_id or no changes';
    }
} else {
    $response['message'] = 'Execute error: ' . $stmt->error;
}

$stmt->close();
closeConnection($conn);

echo json_encode($response);
?>
