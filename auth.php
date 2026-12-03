<?php
require_once __DIR__ . "/db_config.php";
$TABLES = require __DIR__ . "/api/table_config.php";

session_start();

header('Content-Type: application/json; charset=utf-8');

/* --------------------------
   INPUT
-------------------------- */
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    echo json_encode([
        'success' => false,
        'error'   => 'Username and password required'
    ]);
    exit;
}

/* --------------------------
   GET TOKEN FROM URL
   example.com/file1/login.php
   => token = file1
-------------------------- */
$pathParts   = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
$tokenFromUrl = $pathParts[0] ?? '';

if ($tokenFromUrl === '') {
    echo json_encode([
        'success' => false,
        'error'   => 'Invalid access path'
    ]);
    exit;
}

/* --------------------------
   FETCH ADMIN
-------------------------- */
$stmt = $pdo->prepare("
    SELECT id, username, password, token, expiry_date
    FROM {$TABLES['ADMINS']}
    WHERE username = ?
    LIMIT 1
");
$stmt->execute([$username]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    echo json_encode([
        'success' => false,
        'error'   => 'Username not found'
    ]);
    exit;
}

/* --------------------------
   TOKEN CHECK
-------------------------- */
if ($admin['token'] !== $tokenFromUrl) {
    echo json_encode([
        'success' => false,
        'error'   => 'Invalid token'
    ]);
    exit;
}

/* --------------------------
   PASSWORD CHECK (PLAINTEXT)
-------------------------- */
if ($admin['password'] !== $password) {
    echo json_encode([
        'success' => false,
        'error'   => 'Incorrect password'
    ]);
    exit;
}

/* --------------------------
   EXPIRY CHECK
-------------------------- */
if (!empty($admin['expiry_date']) && strtotime($admin['expiry_date']) < time()) {
    echo json_encode([
        'success' => false,
        'error'   => 'Account expired'
    ]);
    exit;
}

/* --------------------------
   LOGIN SUCCESS
-------------------------- */
session_regenerate_id(true);

$_SESSION['admin_logged_in'] = true;
$_SESSION['admin_id']       = $admin['id'];
$_SESSION['admin_username'] = $admin['username'];
$_SESSION['admin_token']    = $admin['token'];

echo json_encode([
    'success' => true
]);
