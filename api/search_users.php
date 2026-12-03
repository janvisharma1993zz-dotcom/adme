<?php
require_once __DIR__ . '/../db_config.php';
$TABLES = require __DIR__ . '/table_config.php';

header('Content-Type: application/json; charset=utf-8');

// Read JSON body
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

// ✅ Read POST payload correctly
$q = trim($data['q'] ?? '');

if ($q === '') {
    echo json_encode([]);
    exit;
}

$like = '%' . $q . '%';

// ✅ Use POSITIONAL placeholders (simplest & safest)
$sql = "
    SELECT id, fullname, mobilenumber, sim1number, sim2number
    FROM {$TABLES['APPLICATIONS']}
    WHERE fullname LIKE ?
       OR mobilenumber LIKE ?
       OR sim1number LIKE ?
       OR sim2number LIKE ?
    ORDER BY created_at DESC
    LIMIT 20
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$like, $like, $like, $like]);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
