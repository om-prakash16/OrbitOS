<?php
$logPath = 'D:/xammp/htdocs/saas-app/storage/logs/laravel-2026-04-29.log';
if (!file_exists($logPath)) {
    die("Log file not found: $logPath");
}
$content = file_get_contents($logPath);
$pos = strrpos($content, 'local.ERROR');
if ($pos !== false) {
    echo "LATEST ERROR FOUND:\n";
    echo substr($content, $pos, 2000);
} else {
    echo "No 'local.ERROR' found in log.";
}
