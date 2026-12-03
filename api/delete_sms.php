<?php
// api/delete_sms.php
require_once __DIR__ . '/../db_config.php';
$TABLES = require __DIR__ . '/table_config.php';

header('Content-Type: application/json');

try {
    $raw  = file_get_contents('php://input');
    $data = json_decode($raw, true);

    $id = isset($data['id']) ? (int)$data['id'] : 0;

    if (!$id) {
        echo json_encode([
            'success' => false,
            'error'   => 'Invalid SMS id'
        ]);
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM {$TABLES['SMS_MANAGER']} WHERE id = ?");
    $stmt->execute([$id]);

    echo json_encode([
        'success' => true,
        'deleted' => $stmt->rowCount()
    ]);
} catch (Throwable $e) {
    echo json_encode([
        'success' => false,
        'error'   => 'Server error'
    ]);
}
