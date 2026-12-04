<?php
// Command line only: php bin/create-admin.php
if (PHP_SAPI !== 'cli') {
    exit('Command line only.');
}

$c = require __DIR__ . '/../config.local.php';
$pdo = new PDO("mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4", $c['user'], $c['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

function ask(string $prompt, bool $hidden = false): string
{
    echo $prompt;
    if ($hidden) {
        system('stty -echo');
    }
    $v = trim((string) fgets(STDIN));
    if ($hidden) {
        system('stty echo');
        echo "\n";
    }
    return $v;
}

$user = ask('Admin username (letters, numbers, . _ -): ');
if (!preg_match('/^[A-Za-z0-9._-]{3,40}$/', $user)) {
    exit("Invalid username.\n");
}

$pass = ask('Password (at least 12 characters): ', true);
$again = ask('Repeat password: ', true);
if (strlen($pass) < 12) {
    exit("Password is too short.\n");
}
if ($pass !== $again) {
    exit("Passwords do not match.\n");
}

try {
    $st = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
    $st->execute([$user, password_hash($pass, PASSWORD_DEFAULT)]);
    echo "Admin created.\n";
} catch (PDOException $e) {
    echo "Could not create the admin. That username may already exist.\n";
}