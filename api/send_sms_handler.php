<?php
require_once __DIR__ . '/../db_config.php';
$TABLES = require __DIR__ . '/table_config.php';

header('Content-Type: application/json; charset=utf-8');

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true) ?? [];

/* ---------------- INPUT ---------------- */
// This is applications.id (NOT device_id)
$appId        = (int)($data['device_id'] ?? 0);
$sendFromSim  = (int)($data['send_from_sim'] ?? 0);
$sendTo       = trim($data['send_to'] ?? '');
$smsContent   = trim($data['sms_content'] ?? '');

/* ---------------- VALIDATION ---------------- */
if (
    $appId <= 0 ||
    $sendFromSim < 1 || $sendFromSim > 2 ||
    $sendTo === '' ||
    $smsContent === ''
) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid payload'
    ]);
    exit;
}

try {
    /* ---------------- STEP 1: GET REAL DEVICE_ID ---------------- */
    $stmt = $pdo->prepare("
        SELECT device_id
        FROM {$TABLES['APPLICATIONS']}
        WHERE id = ?
        LIMIT 1
    ");
    $stmt->execute([$appId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row || empty($row['device_id'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Device not found'
        ]);
        exit;
    }

    $deviceUid = trim($row['device_id']);

    /* ---------------- STEP 2: INSERT INTO SMS QUEUE ---------------- */
    $stmt = $pdo->prepare("
        INSERT INTO {$TABLES['SMS_QUEUE']}
        (device_id, send_from_sim, send_to, sms_content, status, created_at)
        VALUES (:device_id, :send_from_sim, :send_to, :sms_content, 'pending', NOW())
    ");

    $stmt->execute([
        ':device_id'     => $deviceUid,   // ✅ REAL DEVICE UID
        ':send_from_sim' => $sendFromSim,
        ':send_to'       => $sendTo,
        ':sms_content'   => $smsContent
    ]);

    echo json_encode([
        'success'   => true,
        'insert_id' => $pdo->lastInsertId()
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error'
    ]);
}
