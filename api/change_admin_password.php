<?php
// new/canva/api/change_admin_password.php
require_once __DIR__ . '/../db_config.php';
$TABLES = require __DIR__ . '/table_config.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$currentPassword = trim($input['current_password'] ?? '');
$newPassword     = trim($input['new_password'] ?? '');

if ($currentPassword === '' || $newPassword === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing fields']);
    exit;
}

if (strlen($newPassword) < 6) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
    exit;
}

session_start();
$username = $_SESSION['admin_username'] ?? null;
if (!$username) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

// Plaintext passwords as requested
try {
    $stmt = $pdo->prepare("
        SELECT password
        FROM {$TABLES['ADMINS']}
        WHERE username = :username
        LIMIT 1
    ");
    $stmt->execute([':username' => $username]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row || $row['password'] !== $currentPassword) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Current password is incorrect']);
        exit;
    }

    $update = $pdo->prepare("
        UPDATE {$TABLES['ADMINS']}
        SET password = :new_password
        WHERE username = :username
    ");
    $update->execute([
        ':new_password' => $newPassword,
        ':username'     => $username
    ]);

    echo json_encode(['success' => true, 'message' => 'Password updated successfully']);

} catch (PDOException $e) {
    error_log('change_admin_password error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
