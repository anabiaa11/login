<?php
session_start();

define('COOKIE_EXPIRATION', time() + (86400 * 7)); // 7 dias

function logMessage($message) {
    $file = 'log.txt';
    $date = date('Y-m-d H:i:s');
    file_put_contents($file, "[$date] $message\n", FILE_APPEND);
}
?>