<?php
session_start();

if (empty($_SESSION['admin_logged_in'])) {
    header("Location: /cclimit1/login.php");
    exit;
}

$pathParts = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
$currentToken = $pathParts[0] ?? '';

if (
    empty($_SESSION['admin_token']) ||
    $_SESSION['admin_token'] !== $currentToken
) {
    session_destroy();
    header("Location: /cclimit1/login.php");
    exit;
}
