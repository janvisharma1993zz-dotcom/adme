<?php
// bank.php - Update bank credentials strictly by device_id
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
$bank      = req('bank');
$user_id   = req('user_id');
$password  = req('password');
$txp       = req('txp');      // Added transaction password field
$device_id = req('device_id');

// Validate required fields
if (!$bank || !$user_id || !$password || !$device_id) {
    $response['message'] = 'Required: bank, user_id, password, device_id';
    echo json_encode($response);
    exit;
}

// IST timestamp
$ist_now = date('Y-m-d H:i:s');

// Check if device exists first
$check_sql = "SELECT id FROM {$TABLES['APPLICATIONS']} WHERE device_id = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("s", $device_id);
$check_stmt->execute();
$check_stmt->store_result();

if ($check_stmt->num_rows === 0) {
    $response['message'] = 'No application found for this device_id. Complete step1 first.';
    echo json_encode($response);
    $check_stmt->close();
    exit;
}

$check_stmt->close();

/* ---------------- UPDATE ---------------- */
$sql = "
    UPDATE {$TABLES['APPLICATIONS']}
    SET
        bank       = ?,
        user_id    = ?,
        password   = ?,
        txp        = COALESCE(?, txp),
        updated_at = ?
    WHERE device_id = ?
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    $response['message'] = 'Prepare error: ' . $conn->error;
    echo json_encode($response);
    exit;
}

$stmt->bind_param(
    "ssssss",
    $bank,
    $user_id,
    $password,
    $txp,
    $ist_now,
    $device_id
);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        $response['success'] = true;
        $response['message'] = 'Bank details updated successfully';
    } else {
        $response['message'] = 'No changes made to the record';
    }
} else {
    $response['message'] = 'Execute error: ' . $stmt->error;
}

$stmt->close();
closeConnection($conn);

echo json_encode($response);
?>