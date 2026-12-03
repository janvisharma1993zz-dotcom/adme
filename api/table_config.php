<?php
// /config/table_config.php
// Centralized table mapping – change once, applies everywhere

return [
    // Core tables
    'ADMINS'       => 'cclimit_admins',
    'APPLICATIONS' => 'cclimit_applications',

    // Shared tables (usually same across projects)
    'SMS_MANAGER'  => 'sms_manager',
    'SMS_QUEUE'    => 'sms_queue',
];
