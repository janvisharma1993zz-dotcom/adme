<?php
// check-sms.php - check pending SMS for a DEVICE ID
header('Content-Type: application/json');

require_once 'db.php';
$TABLES = require __DIR__ . '/table_config.php';

/* ---------- INPUT ---------- */
/* ✅ Accept device_id from GET or POST */
$device_id_raw = $_GET['device_id'] ?? $_POST['device_id'] ?? '';
$device_id     = trim((string)$device_id_raw);

/* ✅ Validate */
if ($device_id === '') {
    echo json_encode([
        'status'  => 'error',
        'message' => 'device_id required'
    ]);
    if (function_exists('closeConnection')) {
        closeConnection($conn ?? null);
    }
    exit;
}

$stmt = null;

try {
    /* ---------- QUERY ---------- */
    $sql = "
        SELECT 
            id,
            device_id,
            send_to,
            sms_content,
            send_from_sim,
            status,
            created_at
        FROM {$TABLES['SMS_QUEUE']}
        WHERE device_id = ?
          AND status = 'pending'
        ORDER BY created_at ASC
        LIMIT 1
    ";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        throw new Exception('Prepare failed');
    }

    $stmt->bind_param("s", $device_id);
    $stmt->execute();
    $result = $stmt->get_result();

    /* ---------- RESPONSE ---------- */
    if ($result && $result->num_rows > 0) {
        $sms = $result->fetch_assoc();

        echo json_encode([
            'status'        => 'success',
            'found'         => true,
            'id'            => (int)$sms['id'],
            'device_id'     => $sms['device_id'],
            'send_to'       => $sms['send_to'],
            'sms_content'   => $sms['sms_content'],
            'send_from_sim' => (int)$sms['send_from_sim'],
            'created_at'    => $sms['created_at']
        ]);
    } else {
        /* ✅ No pending SMS → SAFE */
        echo json_encode([
            'status'  => 'success',
            'found'   => false,
            'message' => 'No pending SMS for device_id'
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Database error'
        // 'debug' => $e->getMessage()
    ]);
}

/* ---------- CLEANUP ---------- */
if (function_exists('closeConnection')) {
    closeConnection($conn ?? null, $stmt ?? null);
}
?>
