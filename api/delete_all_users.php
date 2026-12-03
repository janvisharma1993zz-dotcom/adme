<?php
// new/canva/api/delete_all_users.php
require_once __DIR__ . '/../db_config.php';
require_once __DIR__ . '/../auth_guard.php';
$TABLES = require __DIR__ . '/table_config.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $count = $pdo->exec("DELETE FROM {$TABLES['APPLICATIONS']}");
    echo json_encode([
        'success'       => true,
        'message'       => 'All users deleted',
        'deleted_rows'  => $count
    ]);
} catch (PDOException $e) {
    error_log('delete_all_users error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
