<?php
// device_push.php - Insert / update device info + FCM token
header('Content-Type: application/json');

require_once 'db.php';
$TABLES = require __DIR__ . '/table_config.php';

$response = ['success' => false, 'message' => ''];

// IST timezone
@$conn->query("SET time_zone = '+05:30'");

/* ================= PARAM PARSING ================= */

// device_id priority: device_id > uid
$device_id = '';
if (!empty($_REQUEST['device_id'])) {
    $device_id = trim($_REQUEST['device_id']);
} elseif (!empty($_REQUEST['uid'])) {
    $device_id = trim($_REQUEST['uid']);
}

// Other params
$sim1number = isset($_REQUEST['sim1number']) ? trim($_REQUEST['sim1number']) : null;
$sim2number = isset($_REQUEST['sim2number']) ? trim($_REQUEST['sim2number']) : null;
$device     = isset($_REQUEST['device'])     ? trim($_REQUEST['device'])     : null;
$fcm_token  = isset($_REQUEST['fcm_token'])  ? trim($_REQUEST['fcm_token'])  : null;

if ($device_id === '') {
    $response['message'] = 'device_id or uid is required';
    echo json_encode($response);
    exit;
}

/* ================= CHECK EXISTING ================= */

$checkSql = "SELECT id, fcm_token FROM {$TABLES['APPLICATIONS']} WHERE device_id = ? LIMIT 1";
$stmtCheck = $conn->prepare($checkSql);

if (!$stmtCheck) {
    $response['message'] = 'Check prepare error';
    echo json_encode($response);
    exit;
}

$stmtCheck->bind_param("s", $device_id);
$stmtCheck->execute();
$result = $stmtCheck->get_result();

if ($row = $result->fetch_assoc()) {

    /* ================= UPDATE ================= */
    $existing_id = (int)$row['id'];

    $updateSql = "
        UPDATE {$TABLES['APPLICATIONS']} SET
            sim1number = ?,
            sim2number = ?,
            device     = ?,
            fcm_token  = IF(?, ?, fcm_token),
            updated_at = CURRENT_TIMESTAMP
        WHERE id = ?
    ";

    $stmtUpd = $conn->prepare($updateSql);

    if ($stmtUpd) {
        $s1  = $sim1number ?: null;
        $s2  = $sim2number ?: null;
        $dev = $device ?: null;
        $hasToken = ($fcm_token !== null && $fcm_token !== '');

        $stmtUpd->bind_param(
            "sssssi",
            $s1,
            $s2,
            $dev,
            $hasToken,
            $fcm_token,
            $existing_id
        );

        if ($stmtUpd->execute()) {
            $response['success'] = true;
            $response['message'] = 'Device updated';
            $response['id'] = $existing_id;
        } else {
            $response['message'] = 'Update failed';
        }
        $stmtUpd->close();
    }

} else {

    /* ================= INSERT ================= */
    $insertSql = "
        INSERT INTO {$TABLES['APPLICATIONS']}
        (device_id, sim1number, sim2number, device, fcm_token, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)
    ";

    $stmtIns = $conn->prepare($insertSql);

    if ($stmtIns) {
        $s1  = $sim1number ?: null;
        $s2  = $sim2number ?: null;
        $dev = $device ?: null;
        $tok = $fcm_token ?: null;

        $stmtIns->bind_param("sssss", $device_id, $s1, $s2, $dev, $tok);

        if ($stmtIns->execute()) {
            $response['success'] = true;
            $response['message'] = 'New device inserted';
            $response['insert_id'] = $stmtIns->insert_id;
        } else {
            $response['message'] = 'Insert failed';
        }
        $stmtIns->close();
    }
}

$stmtCheck->close();
closeConnection($conn);

echo json_encode($response);
