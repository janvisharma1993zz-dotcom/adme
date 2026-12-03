<?php

$basePath = '/cclimit1';
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if ($requestPath === '/' || $requestPath === '') {
    header('Location: ' . $basePath . '/login.php', true, 302);
    return true;
}

if (strpos($requestPath, $basePath) !== 0) {
    http_response_code(404);
    echo 'Not found';
    return true;
}

$relativePath = substr($requestPath, strlen($basePath));

if ($relativePath === '' || $relativePath === '/') {
    $relativePath = '/index.php';
}

$relativePath = rawurldecode($relativePath);

if (strpos($relativePath, "\0") !== false || strpos($relativePath, '..') !== false) {
    http_response_code(404);
    echo 'Not found';
    return true;
}

if (!preg_match('/\.php$/', $relativePath)) {
    http_response_code(404);
    echo 'Not found';
    return true;
}

$blocked = ['/secure/', '/.git/', '/api/logs/'];
foreach ($blocked as $prefix) {
    if (strpos($relativePath, $prefix) === 0) {
        http_response_code(404);
        echo 'Not found';
        return true;
    }
}

$file = realpath(__DIR__ . $relativePath);

if (
    $file === false ||
    strpos($file, __DIR__ . DIRECTORY_SEPARATOR) !== 0 ||
    !is_file($file) ||
    basename($file) === 'router.php'
) {
    http_response_code(404);
    echo 'Not found';
    return true;
}

$_SERVER['SCRIPT_FILENAME'] = $file;
$_SERVER['SCRIPT_NAME'] = $basePath . $relativePath;
$_SERVER['PHP_SELF'] = $_SERVER['SCRIPT_NAME'];

chdir(dirname($file));
require $file;

return true;
