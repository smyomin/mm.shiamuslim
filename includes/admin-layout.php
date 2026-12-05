<?php
function icon(string $name, int $size = 20): string
{
    static $paths = [
        'grid'   => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
        'users'  => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'chart'  => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
        'eye'    => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
        'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        'pin'    => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
        'home'   => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        'globe'  => '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
        'book'   => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
        'link'   => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>',
    ];
    return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
}

function admin_head(string $title, ?array $user = null, string $active = ''): void
{
    $GLOBALS['admin_has_shell'] = $user !== null;
    $nav = [
        'dashboard' => ['/admin/', 'grid', 'Dashboard', true],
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