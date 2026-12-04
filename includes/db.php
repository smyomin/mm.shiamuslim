<?php
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = require __DIR__ . '/../config.local.php';
        $pdo = new PDO(
            "mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4",
            $c['user'],
            $c['pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}

// Returns the Burmese value when the page is in Burmese and one exists, otherwise the English value.
function loc(array $row, string $field): string
{
    $v = ($GLOBALS['lang'] ?? 'en') === 'my' ? ($row[$field . '_my'] ?? '') : '';
    return $v !== '' ? $v : ($row[$field . '_en'] ?? '');
}