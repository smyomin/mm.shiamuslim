<?php
require_once __DIR__ . '/db.php';

function admin_session(): void
{
    if (empty($_SERVER['HTTPS'])) {
        http_response_code(400);
        exit('HTTPS is required for the admin area.');
    }
    if (session_status() === PHP_SESSION_NONE) {
        session_name('mm_admin');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/admin',
            'secure' => true,
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
        session_start();
    }
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store');

    if (isset($_SESSION['admin_id'])) {
        $now = time();
        $idle = $now - ($_SESSION['last_seen'] ?? 0);
        $age = $now - ($_SESSION['started'] ?? 0);
        if ($idle > 1800 || $age > 28800) {
            $_SESSION = [];
            session_regenerate_id(true);
        } else {
            $_SESSION['last_seen'] = $now;
        }
    }
}

function admin_user(): ?array
{
    if (empty($_SESSION['admin_id'])) {
        return null;
    }
    $st = db()->prepare('SELECT id, username, role, masjid_id, bargah_id FROM admins WHERE id = ? AND is_active = 1');
    $st->execute([$_SESSION['admin_id']]);
    return $st->fetch() ?: null;
}

function require_admin(): array
{
    admin_session();
    $u = admin_user();
    if (!$u) {
        header('Location: /admin/login');
        exit;
    }
    return $u;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_ok(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
}

function ip_hash(): string
{
    $c = require __DIR__ . '/../config.local.php';
    return hash_hmac('sha256', $_SERVER['REMOTE_ADDR'] ?? '', $c['pass']);
}

function login_blocked(string $user): bool
{
    db()->exec('DELETE FROM login_attempts WHERE attempted_at < (NOW() - INTERVAL 1 DAY)');
    $st = db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip_hash = ? AND attempted_at > (NOW() - INTERVAL 15 MINUTE)');
    $st->execute([ip_hash()]);
    if ((int) $st->fetchColumn() >= 5) {
        return true;
    }
    $st = db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE username = ? AND attempted_at > (NOW() - INTERVAL 15 MINUTE)');
    $st->execute([$user]);
    return (int) $st->fetchColumn() >= 10;
}
function require_master(): array
{
    $u = require_admin();
    if (($u['role'] ?? '') !== 'master') {
        http_response_code(403);
        exit('You do not have access to this page.');
    }
    return $u;
}

function log_action(?int $adminId, string $action, string $detail = ''): void
{
    try {
        db()->prepare('INSERT INTO admin_log (admin_id, action, detail) VALUES (?, ?, ?)')
            ->execute([$adminId, $action, substr($detail, 0, 255)]);
    } catch (Throwable $e) {
        // Logging must never break a page.
    }
}