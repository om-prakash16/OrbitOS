<?php
$output = shell_exec('D:\xammp\php\php.exe D:\xammp\htdocs\saas-app\test_browser_login.php');
preg_match('/"message":"(.*?)"/', $output, $matches);
echo "Message: " . ($matches[1] ?? 'Not found') . "\n";
preg_match('/"exception_class":"(.*?)"/', $output, $matches);
echo "Class: " . ($matches[1] ?? 'Not found') . "\n";
