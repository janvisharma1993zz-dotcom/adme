<?php
// api/fcm_send.php
// Sends DATA message to Android via FCM HTTP v1

date_default_timezone_set('Asia/Kolkata');

require_once __DIR__ . '/fcm_token.php';

$projectId = get_fcm_project_id();

if ($projectId === '') {
    http_response_code(500);
    exit("FCM project not configured");
}

$fcmToken = $_POST['fcm_token'] ?? '';
if ($fcmToken === '') {
    http_response_code(400);
    exit("Missing fcm_token");
}

$accessToken = get_fcm_access_token();
$accessToken = is_string($accessToken) ? trim($accessToken) : '';

if ($accessToken === '') {
    http_response_code(500);
    exit("OAuth token failed");
}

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

$url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => [
        "Authorization: Bearer $accessToken",
        "Content-Type: application/json"
    ],
    CURLOPT_POSTFIELDS     => json_encode($payload),
    CURLOPT_TIMEOUT        => 20
]);

$response = curl_exec($ch);
$curlErr  = curl_error($ch);
curl_close($ch);

if ($curlErr) {
    http_response_code(500);
    exit("FCM CURL ERROR");
}

echo $response;
