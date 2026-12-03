<?php
// /new/canva/api/get_sms_inbox.php
require_once __DIR__ . "/../db_config.php";
$TABLES = require __DIR__ . "/table_config.php";

header('Content-Type: application/json; charset=utf-8');

/**
 * Get last 10 digits of a mobile number
 */
function last10($number): string {
    $digits = preg_replace('/\D+/', '', (string)$number);
    return strlen($digits) > 10 ? substr($digits, -10) : $digits;
}

try {
    /* ---------------- FETCH SMS ---------------- */
    $stmt = $pdo->prepare("
        SELECT 
            id,
            sim1number,
            sim2number,
            received_sms,
            received_from,
            received_at
        FROM {$TABLES['SMS_MANAGER']}
        ORDER BY received_at DESC
        LIMIT 500
    ");
    $stmt->execute();

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /* ---------------- LOAD APPLICATIONS ---------------- */
    $appStmt = $pdo->prepare("
        SELECT id, device, device_id, sim1number
        FROM {$TABLES['APPLICATIONS']}
        ORDER BY id DESC
    ");

    $data = [];

    foreach ($rows as $row) {

        $appId       = null;
        $appDevice   = null;
        $appDeviceId = null;

        $smsLast10 = last10($row['sim1number']);

        if ($smsLast10 !== '') {
            $appStmt->execute();
            while ($app = $appStmt->fetch(PDO::FETCH_ASSOC)) {
                if (last10($app['sim1number']) === $smsLast10) {
                    $appId       = (int)$app['id'];
                    $appDevice   = $app['device'];
                    $appDeviceId = $app['device_id']; // ✅ THIS IS WHAT YOU WANT
                    break;
                }
            }
        }

        // Skip if not linked to any application
        if ($appId === null) {
            continue;
        }

        $data[] = [
            'id'            => (int)$row['id'],
            'device_id'     => $appDeviceId,     // ✅ SHOWN IN UI INSTEAD OF MOBILE
            'sim1number'    => $row['sim1number'],
            'sim2number'    => $row['sim2number'],
            'received_sms'  => $row['received_sms'],
            'received_from' => $row['received_from'],
            'received_at'   => $row['received_at'],
            'app_id'        => $appId,
            'app_device'    => $appDevice,
        ];
    }

    echo json_encode($data);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => true]);
}
