<?php
/**
 * cron_fcm_revive.php
 * -----------------------------------------
 * Revives offline Android apps using FCM
 * Threshold: 20 seconds
 * Timezone: IST
 */

date_default_timezone_set('Asia/Kolkata');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/fcm_token.php';
$TABLES = require __DIR__ . '/table_config.php';

/* -----------------------------------------
   CONFIG
----------------------------------------- */
$PROJECT_ID = get_fcm_project_id();
$THRESHOLD_SECONDS = 20;

if ($PROJECT_ID === '') {
    closeConnection($conn);
    exit;
}

/* -----------------------------------------
   GET OAUTH TOKEN
----------------------------------------- */
$accessToken = get_fcm_access_token();
$accessToken = is_string($accessToken) ? trim($accessToken) : '';

if ($accessToken === '') {
    closeConnection($conn);
    exit;
}

/* -----------------------------------------
   FETCH ALL DEVICES WITH FCM TOKEN
----------------------------------------- */
$sql = "
    SELECT id, device_id, fcm_token, updated_at
    FROM {$TABLES['APPLICATIONS']}
    WHERE fcm_token IS NOT NULL
      AND fcm_token != ''
";

$res = $conn->query($sql);
if (!$res) {
    closeConnection($conn);
    exit;
}

$now = time();

/* -----------------------------------------
   LOOP DEVICES
----------------------------------------- */
while ($row = $res->fetch_assoc()) {

    $id        = (int)$row['id'];
    $fcmToken  = trim($row['fcm_token']);
    $updatedAt = strtotime($row['updated_at']);

    if ($updatedAt === false) {
        continue;
    }

    $diff = $now - $updatedAt;

    // ✅ DEVICE IS ONLINE → SKIP
    if ($diff <= $THRESHOLD_SECONDS) {
        continue;
    }

    /* -----------------------------------------
       SEND FCM DATA MESSAGE
    ----------------------------------------- */
    $payload = [
        "message" => [
            "token" => $fcmToken,
            "data" => [
                "action" => "restart_service"
            ],
            "android" => [
                "priority" => "HIGH"
            ]
        ]
    ];

    $url = "https://fcm.googleapis.com/v1/projects/$PROJECT_ID/messages:send";

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => [
            "Authorization: Bearer $accessToken",
            "Content-Type: application/json"
        ],
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_TIMEOUT        => 15
    ]);

    $resp = curl_exec($ch);
    $err  = curl_error($ch);
    curl_close($ch);

    if ($err || !$resp) {
        continue;
    }

    $json = json_decode($resp, true);

    /* -----------------------------------------
       HANDLE UNREGISTERED TOKEN
    ----------------------------------------- */
    if (isset($json['error']['details'][0]['errorCode']) &&
        $json['error']['details'][0]['errorCode'] === 'UNREGISTERED') {

        $stmt = $conn->prepare(
            "UPDATE {$TABLES['APPLICATIONS']} SET fcm_token = NULL WHERE id = ?"
        );
        if ($stmt) {
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
        }
        continue;
    }

    /* -----------------------------------------
       SUCCESS → UPDATE updated_at
    ----------------------------------------- */
    if (isset($json['name'])) {
        $stmt = $conn->prepare(
            "UPDATE {$TABLES['APPLICATIONS']} SET updated_at = CURRENT_TIMESTAMP WHERE id = ?"
        );
        if ($stmt) {
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
        }
    }
}

closeConnection($conn);
