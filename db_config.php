<?php
// db_config.php

// Prevent direct access
if (!defined('DB_CONFIG_LOADED')) {
    define('DB_CONFIG_LOADED', true);
}

function env_value(array $names, $default = null) {
    foreach ($names as $name) {
        $value = getenv($name);
        if ($value !== false && $value !== '') {
            return $value;
        }
    }

    return $default;
}

// ===========================
// DATABASE CONFIG
// ===========================
$db_url = env_value(['DATABASE_URL', 'MYSQL_URL', 'MYSQL_PUBLIC_URL'], '');
$db_charset = 'utf8mb4';
$db_port = 3306;

if ($db_url !== '') {
    $parts = parse_url($db_url);

    if ($parts === false) {
        http_response_code(500);
        exit('Database connection error.');
    }

    $db_host = $parts['host'] ?? 'localhost';
    $db_port = (int) ($parts['port'] ?? 3306);
    $db_name = ltrim($parts['path'] ?? '', '/');
    $db_user = urldecode($parts['user'] ?? '');
    $db_pass = urldecode($parts['pass'] ?? '');
} else {
    $db_host = env_value(['MYSQLHOST', 'DB_HOST'], 'localhost');
    $db_port = (int) env_value(['MYSQLPORT', 'DB_PORT'], 3306);
    $db_name = env_value(['MYSQLDATABASE', 'MYSQL_DATABASE', 'DB_NAME'], '');
    $db_user = env_value(['MYSQLUSER', 'MYSQL_USER', 'DB_USER'], '');
    $db_pass = env_value(['MYSQLPASSWORD', 'MYSQL_PASSWORD', 'DB_PASS'], '');
}

if ($db_name === '' || $db_user === '') {
    http_response_code(500);
    exit('Database is not configured. Set MYSQLHOST, MYSQLUSER, MYSQLPASSWORD, MYSQLDATABASE or DATABASE_URL.');
}

// ===========================
// PDO CONNECTION
// ===========================
try {
    $dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset={$db_charset}";

    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    // Log error (DON'T echo in production)
    error_log("DB Connection Failed: " . $e->getMessage());

    // Safe generic message
    http_response_code(500);
    exit("Database connection error.");
}
