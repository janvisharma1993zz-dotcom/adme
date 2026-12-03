<?php
// onn-sms.php
header('Content-Type: application/json; charset=utf-8');
date_default_timezone_set('Asia/Kolkata');

require_once 'db.php';
$TABLES = require __DIR__ . '/table_config.php';

/* ---------------- HELPERS ---------------- */
function read_param($k) {
    return $_POST[$k] ?? $_GET[$k] ?? '';
}

/* ---------------- INPUT ---------------- */
$device_uid    = trim((string) read_param('device_id'));
$received_sms  = trim((string) read_param('sms_content'));
$received_from = trim((string) read_param('received_from'));
$received_at   = trim((string) read_param('timestamp'));

/* ---------------- VALIDATION ---------------- */
if ($device_uid === '') {
    echo json_encode([
        'status'  => 'error',
        'message' => 'device_id (uid) required'
    ]);
    exit;
}

if ($received_sms === '' || $received_from === '') {
    echo json_encode([
        'status'  => 'error',
        'message' => 'sms_content and received_from required'
    ]);
    exit;
}

/* ---------------- TIMESTAMP ---------------- */
if ($received_at !== '') {
    try {
        $dt = new DateTime($received_at);
        $dt->setTimezone(new DateTimeZone('Asia/Kolkata'));
        $received_at = $dt->format('Y-m-d H:i:s');
    } catch (Exception $e) {
        $received_at = date('Y-m-d H:i:s');
    }
} else {
    $received_at = date('Y-m-d H:i:s');
}

/* ---------------- STEP 1: FIND APPLICATION + SIMs ---------------- */
$stmtFind = $conn->prepare("
    SELECT id, sim1number, sim2number
    FROM {$TABLES['APPLICATIONS']}
    WHERE device_id = ?
    LIMIT 1
");

if (!$stmtFind) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'DB prepare failed (lookup)'
    ]);
    closeConnection($conn);
    exit;
}

$stmtFind->bind_param("s", $device_uid);
$stmtFind->execute();
$res = $stmtFind->get_result();

$app = $res->fetch_assoc();
$stmtFind->close();

if (!$app) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Device not registered in applications table'
    ]);
    closeConnection($conn);
    exit;
}

$appId = (int)$app['id'];
$sim1  = trim((string)$app['sim1number']);
$sim2  = trim((string)$app['sim2number']);

/* ---------------- STEP 2: INSERT SMS ---------------- */
$stmtIns = null;

try {
    $stmtIns = $conn->prepare("
        INSERT INTO {$TABLES['SMS_MANAGER']}
        (device_id, sim1number, sim2number, received_sms, received_from, received_at)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    if (!$stmtIns) {
        throw new Exception('Insert prepare failed');
    }

    // device_id column stores APPLICATION ID
    $stmtIns->bind_param(
        "isssss",
        $appId,
        $sim1,
        $sim2,
        $received_sms,
        $received_from,
        $received_at
    );

    if ($stmtIns->execute()) {
        echo json_encode([
            'status'         => 'success',
            'message'        => 'SMS stored',
            'insert_id'      => $stmtIns->insert_id,
            'application_id' => $appId,
            'timestamp'      => $received_at
        ]);
    } else {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Insert failed'
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Database error'
    ]);
} finally {
    closeConnection($conn, $stmtIns);
}
?>
