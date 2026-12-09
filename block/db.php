<?php
error_reporting(E_ALL);
ini_set('display_errors', '0'); // 0 = выключить показ на экране
ini_set('log_errors', '1');     // 1 = включить запись в лог
ini_set('error_log', __DIR__ . '/../php_errors.log'); // Путь к файлу лога
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'MySQL-8.4';
$db   = 'somnia';
$user = 'root';
$pass = '';
$port = '3306';

$dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";

$pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
?>
