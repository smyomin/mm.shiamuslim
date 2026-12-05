<?php
function admin_head(string $title, ?array $user = null): void
{
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= htmlspecialchars($title) ?> | Admin</title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body class="admin">
<header class="admin-bar">
  <div class="wrap admin-bar-in">
    <strong>Portal admin</strong>
    <?php if ($user): ?>
      <form method="post" action="/admin/logout">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
        <span><?= htmlspecialchars($user['username']) ?></span>
        <button class="btn-small" type="submit">Sign out</button>
      </form>
    <?php endif; ?>
  </div>
</header>
<main class="wrap admin-main">
<?php
}

function admin_foot(): void
{
    ?>
</main>
</body>
</html>
<?php
}