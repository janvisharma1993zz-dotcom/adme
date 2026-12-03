<?php
// admin_panel/api/submit_lead.php
require __DIR__ . '/../db_config.php';
header('Content-Type: application/json');

$name = $_POST['name'] ?? '';
$mobile = $_POST['mobile'] ?? '';
$device_id = $_POST['device_id'] ?? '';

if ($name === '' || $mobile === '') {
    echo json_encode(['ok' => false, 'error' => 'missing fields']);
    exit;
}

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS leads (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255),
        mobile VARCHAR(50),
        device_id VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $stmt = $pdo->prepare("INSERT INTO leads (name, mobile, device_id) VALUES (?, ?, ?)");
    $stmt->execute([$name, $mobile, $device_id]);
    echo json_encode(['ok' => true]);
} catch (Exception $e) {
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
