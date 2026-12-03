<?php
// off-sms.php
header('Content-Type: application/json');

// Path to the config file (one directory back in admin folder)
$configFile = __DIR__ . '/../sms_config.json';

// Check if config file exists
if (!file_exists($configFile)) {
    echo json_encode([
        "offline_forwarding" => "disabled",
        "forward_number" => ""
    ]);
    exit;
}

// Read the JSON file
$configContent = file_get_contents($configFile);

// Check if file reading was successful
if ($configContent === false) {
    echo json_encode([
        "offline_forwarding" => "disabled",
        "forward_number" => ""
    ]);
    exit;
}

// Output the raw JSON content
echo $configContent;
?>