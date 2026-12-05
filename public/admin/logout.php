<?php
require __DIR__ . '/../../includes/auth.php';
admin_session();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => $p['path'],
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_destroy();
}
header('Location: /admin/login');
exit;