<?php
$host = $_SERVER['HTTP_HOST'];
$scriptPath = $_SERVER['SCRIPT_NAME'];
$directoryPath = str_replace('\\', '/', dirname($scriptPath));

if ($directoryPath == '/' || $directoryPath == '.') {
    $directoryPath = '';
}

$baseUrl = "http://" . $host . $directoryPath . "/";
define('BASE_URL', $baseUrl);
?>