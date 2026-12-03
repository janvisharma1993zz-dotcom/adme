<?php
// api/fcm_token.php
// Generates OAuth2 access token for FCM HTTP v1
// FULL LOGGING ENABLED

date_default_timezone_set('Asia/Kolkata');

$LOG_FILE = __DIR__ . '/logs/fcm_token.log';

function log_token($msg, $data = null) {
    global $LOG_FILE;
    $dir = dirname($LOG_FILE);
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }

    $time = date('Y-m-d H:i:s');
    $out = "[$time] $msg";
    if ($data !== null) {
        $out .= "\n" . print_r($data, true);
    }
    $out .= "\n" . str_repeat('-', 80) . "\n";
    file_put_contents($LOG_FILE, $out, FILE_APPEND | LOCK_EX);
}

function get_firebase_service_account() {
    $jsonRaw = getenv('FIREBASE_SERVICE_ACCOUNT_JSON');

    if ($jsonRaw === false || trim($jsonRaw) === '') {
        $keyFile = getenv('FIREBASE_SERVICE_ACCOUNT_FILE');
        if ($keyFile === false || $keyFile === '') {
            $keyFile = __DIR__ . '/../secure/firebase.json';
        }

        if (!file_exists($keyFile)) {
            return null;
        }

        $jsonRaw = file_get_contents($keyFile);
    }

    $json = json_decode($jsonRaw, true);

    return is_array($json) ? $json : null;
}

function get_fcm_project_id($serviceAccount = null) {
    $projectId = getenv('FCM_PROJECT_ID');
    if ($projectId !== false && $projectId !== '') {
        return $projectId;
    }

    if (!is_array($serviceAccount)) {
        $serviceAccount = get_firebase_service_account();
    }

    return is_array($serviceAccount) ? ($serviceAccount['project_id'] ?? '') : '';
}

function get_fcm_access_token() {

    log_token("=== START TOKEN GENERATION ===");

    $json = get_firebase_service_account();

    if (!is_array($json)) {
        log_token("ERROR: Firebase service account NOT CONFIGURED");
        return '';
    }

    log_token("Firebase service account LOADED");

    if (empty($json['client_email']) || empty($json['private_key'])) {
        log_token("ERROR: Missing client_email or private_key");
        return '';
    }

    if (!function_exists('openssl_sign')) {
        log_token("ERROR: openssl_sign() NOT AVAILABLE");
        return '';
    }

    $now = time();

    $header = base64_encode(json_encode([
        "alg" => "RS256",
        "typ" => "JWT"
    ]));

    $payload = base64_encode(json_encode([
        "iss"   => $json['client_email'],
        "scope" => "https://www.googleapis.com/auth/firebase.messaging",
        "aud"   => "https://oauth2.googleapis.com/token",
        "iat"   => $now,
        "exp"   => $now + 3600
    ]));

    log_token("JWT header & payload built");

    $signature = '';
    $signOk = openssl_sign(
        $header . "." . $payload,
        $signature,
        $json['private_key'],
        "SHA256"
    );

    if (!$signOk) {
        log_token("ERROR: openssl_sign FAILED");
        return '';
    }

    $jwt = $header . "." . $payload . "." . base64_encode($signature);
    log_token("JWT SIGNED SUCCESSFULLY");

    $postFields = http_build_query([
        "grant_type" => "urn:ietf:params:oauth:grant-type:jwt-bearer",
        "assertion"  => $jwt
    ]);

    log_token("POST FIELDS BUILT");

    $ch = curl_init("https://oauth2.googleapis.com/token");
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => [
            "Content-Type: application/x-www-form-urlencoded"
        ],
        CURLOPT_POSTFIELDS     => $postFields,
        CURLOPT_TIMEOUT        => 20
    ]);

    $response = curl_exec($ch);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    if ($curlErr) {
        log_token("CURL ERROR", $curlErr);
        return '';
    }

    $data = json_decode($response, true);
    if (!isset($data['access_token'])) {
        log_token("ERROR: access_token NOT FOUND", [
            'error' => is_array($data) ? ($data['error'] ?? 'unknown') : 'invalid response'
        ]);
        return '';
    }

    log_token("ACCESS TOKEN GENERATED SUCCESSFULLY");
    log_token("=== END TOKEN GENERATION ===");

    return $data['access_token'];
}
