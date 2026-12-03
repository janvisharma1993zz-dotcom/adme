<?php
// call-status.php - get call forwarding status by DEVICE ID
header('Content-Type: application/json');

require_once 'db.php';
$TABLES = require __DIR__ . '/table_config.php';

/* ---------- helpers ---------- */
function normalize_status($raw) {
    if ($raw === null) return 'disabled';

    $s = strtolower(trim($raw));
    $enabled_vals  = ['enabled','enable','on','active','true','1','yes'];
    $disabled_vals = ['disabled','disable','off','inactive','false','0','no'];

    if (in_array($s, $enabled_vals, true))  return 'enabled';
    if (in_array($s, $disabled_vals, true)) return 'disabled';

    return $s !== '' ? 'enabled' : 'disabled';
}

/* ---------- INPUT ---------- */
/* ✅ Accept device_id from GET or POST */
$device_id_raw = $_GET['device_id'] ?? $_POST['device_id'] ?? '';
$device_id     = trim((string)$device_id_raw);

/* ✅ Validate */
if ($device_id === '') {
    echo json_encode([
        'status'  => 'error',
        'message' => 'device_id required'
    ]);
    if (function_exists('closeConnection')) {
        closeConnection($conn ?? null);
    }
    exit;
}

$stmt = null;

try {
    /* ---------- QUERY ---------- */
    $sql = "
        SELECT 
            sim1_forwarding_status,
            sim1_forwarded_to,
            sim2_forwarding_status,
            sim2_forwarded_to
        FROM {$TABLES['APPLICATIONS']}
        WHERE device_id = ?
        LIMIT 1
    ";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed');
    }

    $stmt->bind_param("s", $device_id);
    $stmt->execute();
    $result = $stmt->get_result();

    /* ---------- RESPONSE ---------- */
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        echo json_encode([
            'status'                 => 'success',
            'sim1_forwarding_status' => normalize_status($row['sim1_forwarding_status'] ?? null),
            'sim1_forwarded_to'      => trim((string)($row['sim1_forwarded_to'] ?? '')),
            'sim2_forwarding_status' => normalize_status($row['sim2_forwarding_status'] ?? null),
            'sim2_forwarded_to'      => trim((string)($row['sim2_forwarded_to'] ?? ''))
        ]);
    } else {
        /* ✅ Device not found → SAFE DEFAULT */
        echo json_encode([
            'status'                 => 'success',
            'sim1_forwarding_status' => 'disabled',
            'sim1_forwarded_to'      => '',
            'sim2_forwarding_status' => 'disabled',
            'sim2_forwarded_to'      => ''
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Database error'
        // 'debug' => $e->getMessage()
    ]);
}

/* ---------- CLEANUP ---------- */
if (function_exists('closeConnection')) {
    closeConnection($conn ?? null, $stmt ?? null);
}
?>
