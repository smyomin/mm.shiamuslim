<?php
require_once __DIR__ . '/icons.php';
function admin_head(string $title, ?array $user = null, string $active = ''): void
{
    $GLOBALS['admin_has_shell'] = $user !== null;
    $nav = [
        'dashboard' => ['/admin/', 'grid', 'Dashboard', true],
        'events'    => ['/admin/events', 'calendar', 'Events', true],
        'members'   => ['#', 'users', 'Members', false],
        'stats'     => ['#', 'chart', 'Statistics', false],
        'admins'    => ['#', 'shield', 'Administration', false],
    ];
    $tz = new DateTimeZone('Asia/Yangon');
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= htmlspecialchars($title) ?> | Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;500;600&family=Source+Serif+4:opsz,wght@8..60,600;8..60,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/style.css">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<meta name="theme-color" content="#083d2e">
</head>
<body class="admin<?= $user ? '' : ' admin-plain' ?>">
<?php if ($user): ?>
<div class="admin-shell">
  <aside class="admin-side">
    <a class="side-brand" href="/admin/">
      <span class="mark"><svg viewBox="0 0 40 40" width="26" height="26" aria-hidden="true"><g fill="none" stroke="#e3c25b" stroke-width="2"><rect x="9" y="9" width="22" height="22"/><rect x="9" y="9" width="22" height="22" transform="rotate(45 20 20)"/></g></svg></span>
      <span>Portal admin</span>
    </a>
    <nav class="side-nav" aria-label="Admin">
      <?php foreach ($nav as $key => [$href, $ico, $label, $live]): ?>
        <a class="side-link<?= $key === $active ? ' active' : '' ?><?= $live ? '' : ' soon' ?>" href="<?= $href ?>"><?= icon($ico) ?><span><?= $label ?></span></a>
      <?php endforeach; ?>
    </nav>
    <div class="side-foot">
      <a class="side-link" href="/" target="_blank" rel="noopener noreferrer"><?= icon('link') ?><span>View public site</span></a>
      <form method="post" action="/admin/logout">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
        <span class="who"><?= htmlspecialchars($user['username']) ?></span>
        <button class="btn-small" type="submit">Sign out</button>
      </form>
    </div>
  </aside>
  <div class="admin-content">
    <div class="admin-top">
      <h1><?= htmlspecialchars($title) ?></h1>
      <span class="date"><?= (new DateTime('now', $tz))->format('D, d M Y H:i') ?></span>
    </div>
<?php else: ?>
  <div class="admin-content plain">
<?php endif; ?>
<?php
}

function admin_foot(): void
{
    if (!empty($GLOBALS['admin_has_shell'])) {
        echo "  </div>\n</div>\n";
    } else {
        echo "  </div>\n";
    }
    echo "</body>\n</html>\n";
}