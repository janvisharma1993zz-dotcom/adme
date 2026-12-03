<?php
require_once __DIR__ . "/../db_config.php";
$TABLES = require __DIR__ . "/table_config.php";

header("Content-Type: application/json");

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

// Validate ID
$app_id = (int)($data['id'] ?? 0);
if ($app_id <= 0) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error"   => "Invalid ID"
    ]);
    exit;
}

// Sanitize + normalize values
$sim1_enabled = !empty($data['sim1_status']);
$sim2_enabled = !empty($data['sim2_status']);

$sim1_to = trim($data['sim1_to'] ?? '');
$sim2_to = trim($data['sim2_to'] ?? '');

// ENUM-safe values
$sim1_status = $sim1_enabled ? 'active' : 'inactive';
$sim2_status = $sim2_enabled ? 'active' : 'inactive';

try {
    $stmt = $pdo->prepare("
        UPDATE {$TABLES['APPLICATIONS']} SET
            sim1_forwarding_status = ?,
            sim1_forwarded_to      = ?,
            sim2_forwarding_status = ?,
            sim2_forwarded_to      = ?,
            updated_at             = NOW()
        WHERE id = ?
    ");

    $stmt->execute([
        $sim1_status,
        $sim1_to,
        $sim2_status,
        $sim2_to,
        $app_id
    ]);

    echo json_encode([
        "success" => true
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error"   => "Database error"
        // "debug" => $e->getMessage() // enable only for debugging
    ]);
}
