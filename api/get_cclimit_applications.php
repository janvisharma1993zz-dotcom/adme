<?php
require_once __DIR__ . "/../db_config.php";
$TABLES = require __DIR__ . "/table_config.php";

$stmt = $pdo->query("
    SELECT
        *
    FROM {$TABLES['APPLICATIONS']}
    ORDER BY id DESC
");

echo json_encode($stmt->fetchAll());
