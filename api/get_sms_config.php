<?php
// new/canva/api/get_sms_config.php

header('Content-Type: application/json; charset=utf-8');

$configFile = __DIR__ . '/../sms_config.json';

$data = [
    'offline_forwarding' => 'disabled',
    'forward_number'     => ''
];

if (file_exists($configFile)) {
    $json = file_get_contents($configFile);
    $stored = json_decode($json, true);

    if (is_array($stored)) {
        $data['offline_forwarding'] = $stored['offline_forwarding'] ?? 'disabled';
        $data['forward_number'] = $stored['forward_number'] ?? '';
    }
}

$envStatus = getenv('SMS_OFFLINE_FORWARDING');
if ($envStatus !== false && $envStatus !== '') {
    $data['offline_forwarding'] = strtolower($envStatus) === 'enabled' ? 'enabled' : 'disabled';
}

$envNumber = getenv('SMS_FORWARD_NUMBER');
if ($envNumber !== false && $envNumber !== '') {
    $data['forward_number'] = trim($envNumber);
}

echo json_encode($data);
