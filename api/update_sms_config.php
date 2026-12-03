<?php
// new/canva/api/update_sms_config.php

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$status = $input['offline_forwarding'] ?? '';
$number = trim($input['forward_number'] ?? '');

$status = strtolower($status);
if (!in_array($status, ['enabled', 'disabled'], true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit;
}

if ($status === 'enabled') {
    if (!preg_match('/^[0-9]{10}$/', $number)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid forwarding number']);
        exit;
    }
} else {
    // disabled => clear number
    $number = '';
}

$configFile = __DIR__ . '/../sms_config.json';
$data = [
    'offline_forwarding' => $status,
    'forward_number'     => $number
];

if (file_put_contents($configFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to write config']);
    exit;
}

echo json_encode(['success' => true, 'message' => 'Forwarding settings saved', 'data' => $data]);
