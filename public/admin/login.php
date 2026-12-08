<?php
require __DIR__ . '/../../includes/auth.php';
require __DIR__ . '/../../includes/admin-layout.php';
admin_session();
if (admin_user()) {
    header('Location: /admin/');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim((string) ($_POST['username'] ?? ''));
    $pass = (string) ($_POST['password'] ?? '');

    if (!csrf_ok()) {
        $error = 'Your session expired. Please try again.';
    } elseif (login_blocked($user)) {
        $error = 'Too many attempts. Please wait 15 minutes and try again.';
    } else {
        $st = db()->prepare('SELECT * FROM admins WHERE username = ?');
        $st->execute([$user]);
        $row = $st->fetch();
        $hash = $row['password_hash'] ?? password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);

        if (password_verify($pass, $hash) && $row && (int) $row['is_active'] === 1) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $row['id'];
            $_SESSION['started'] = $_SESSION['last_seen'] = time();
            db()->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = ?')->execute([$row['id']]);
            if (password_needs_rehash($row['password_hash'], PASSWORD_DEFAULT)) {
                db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')
                    ->execute([password_hash($pass, PASSWORD_DEFAULT), $row['id']]);
            }
            db()->prepare('DELETE FROM login_attempts WHERE ip_hash = ?')->execute([ip_hash()]);
            header('Location: /admin/');
            exit;
        }

        db()->prepare('INSERT INTO login_attempts (ip_hash, username) VALUES (?, ?)')
            ->execute([ip_hash(), substr($user, 0, 60)]);
        $error = 'Incorrect username or password.';
    }
}

admin_head('Sign in');
?>
<div class="login-card">
  <h1>Sign in</h1>
  <?php if ($error !== ''): ?><p class="form-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="post" action="/admin/login">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
    <label for="u">Username</label>
    <input id="u" name="username" type="text" autocomplete="username" required autofocus>
    <label for="p">Password</label>
    <input id="p" name="password" type="password" autocomplete="current-password" required>
    <button type="submit">Sign in</button>
  </form>
</div>
<?php admin_foot(); ?>