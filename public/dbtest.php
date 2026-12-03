<?php
$c = require __DIR__ . '/../config.local.php';
try {
    $pdo = new PDO("mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4", $c['user'], $c['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    echo 'Database connected: ' . $pdo->query('SELECT DATABASE()')->fetchColumn();
} catch (Exception $e) {
    echo 'Database connection failed';
}
