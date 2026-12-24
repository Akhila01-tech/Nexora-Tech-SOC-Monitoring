<?php

function writeLog($action, $status = 'INFO', $details = '') {

    $logFile = '/var/log/nexora/nexora_activity.log';

    $time = date('Y-m-d H:i:s');

    $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';

    $username = $_SESSION['username'] ?? 'GUEST';

    $userId = $_SESSION['user_id'] ?? 'NULL';

    $action = strtoupper($action);

    $details = str_replace(
        ["\n", "\r", "|"],
        [' ', ' ', '/'],
        $details
    );

    $logEntry = "[$time] IP: $ip | USER: $username | USER_ID: $userId | ACTION: $action | STATUS: $status | DETAILS: $details" . PHP_EOL;

    file_put_contents(
        $logFile,
        $logEntry,
        FILE_APPEND | LOCK_EX
    );
}
?>
