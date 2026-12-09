<?php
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
