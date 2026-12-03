<?php
require_once __DIR__ . "/../db_config.php";
require_once __DIR__ . "/helpers.php";
$TABLES = require __DIR__ . "/table_config.php";

header('Content-Type: application/json; charset=utf-8');

/**
 * STEP 1: Get and validate user_id (application ID)
 */
$app_id = (int)($_GET['user_id'] ?? 0);
if ($app_id <= 0) {
    echo json_encode([]);
    exit;
}

/**
 * STEP 2: Fetch SMS using application ID directly
 * (sms_manager.device_id STORES application id)
 */
$stmt = $pdo->prepare("
    SELECT received_from, received_sms, received_at
    FROM {$TABLES['SMS_MANAGER']}
    WHERE device_id = ?
    ORDER BY received_at DESC
    LIMIT 50
");

$stmt->execute([$app_id]);

/**
 * STEP 3: Format response
 */
$data = [];
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $data[] = [
        "sender"  => htmlspecialchars($row['received_from'], ENT_QUOTES, 'UTF-8'),
        "message" => htmlspecialchars($row['received_sms'], ENT_QUOTES, 'UTF-8'),
        "time"    => time_ago($row['received_at'])
    ];
}

echo json_encode($data);
