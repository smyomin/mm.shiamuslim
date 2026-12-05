<?php
require __DIR__ . '/../../includes/auth.php';
require __DIR__ . '/../../includes/admin-layout.php';
$user = require_admin();
$pdo = db();
$tz = new DateTimeZone('Asia/Yangon');
$today = (new DateTime('now', $tz))->format('Y-m-d');
$weekAgo = (new DateTime('-6 days', $tz))->format('Y-m-d');

$m = $pdo->query('SELECT COUNT(*) AS total, COALESCE(SUM(is_published), 0) AS pub FROM masjids')->fetch();
$b = $pdo->query('SELECT COUNT(*) AS total, COALESCE(SUM(is_published), 0) AS pub FROM imam_bargahs')->fetch();
$cities = (int) $pdo->query('SELECT COUNT(*) FROM cities WHERE is_active = 1')->fetchColumn();

$q = $pdo->prepare('SELECT COALESCE(SUM(views), 0) FROM stats_daily WHERE day = ?');
$q->execute([$today]);
$viewsToday = (int) $q->fetchColumn();
$q = $pdo->prepare('SELECT COUNT(*) FROM stats_visitors WHERE day = ?');
$q->execute([$today]);
$visitorsToday = (int) $q->fetchColumn();
$q = $pdo->prepare('SELECT COALESCE(SUM(views), 0) FROM stats_daily WHERE day >= ?');
$q->execute([$weekAgo]);
$viewsWeek = (int) $q->fetchColumn();

$stats = [
    ['Masjids', $m['pub'] . ' / ' . $m['total'], 'published / total', 'pin', '#0f6b4f'],
    ['Imam Bargahs', $b['pub'] . ' / ' . $b['total'], 'published / total', 'home', '#b8860b'],
    ['Cities', $cities, 'in the directory', 'globe', '#0d9488'],
    ['Views today', $viewsToday, 'public page views', 'eye', '#2563eb'],
    ['Visitors today', $visitorsToday, 'unique, anonymous', 'users', '#7c3aed'],
    ['Last 7 days', $viewsWeek, 'public page views', 'chart', '#ea580c'],
];
$actions = [
    ['Home page', '/', 'home', '#0f6b4f'],
    ['Masjids', '/masjids', 'pin', '#b8860b'],
    ['Imam Bargahs', '/imam-bargahs', 'book', '#0d9488'],
    ['Library', 'https://myanmarmuslim.org', 'link', '#2563eb'],
];

admin_head('Dashboard', $user, 'dashboard');
?>
<div class="stat-grid">
  <?php foreach ($stats as [$label, $num, $sub, $ico, $color]): ?>
    <div class="stat" style="--c: <?= $color ?>">
      <div>
        <div class="label"><?= htmlspecialchars($label) ?></div>
        <div class="num"><?= htmlspecialchars((string) $num) ?></div>
        <div class="sub"><?= htmlspecialchars($sub) ?></div>
      </div>
      <span class="ico"><?= icon($ico, 22) ?></span>
    </div>
  <?php endforeach; ?>
</div>

<section class="panel">
  <h2>Quick links</h2>
  <div class="qa">
    <?php foreach ($actions as [$label, $href, $ico, $color]): ?>
      <a href="<?= $href ?>" target="_blank" rel="noopener noreferrer" style="--c: <?= $color ?>"><?= icon($ico, 18) ?><span><?= htmlspecialchars($label) ?></span></a>
    <?php endforeach; ?>
  </div>
</section>

<section class="panel">
  <h2>Coming next</h2>
  <div class="module-grid">
    <div class="module"><h3>Members</h3><p>Sign-up requests, approvals and member accounts.</p><span class="status">Coming soon</span></div>
    <div class="module"><h3>Statistics</h3><p>Daily views, top pages and the English and Burmese split.</p><span class="status">Coming soon</span></div>
    <div class="module"><h3>Administration</h3><p>Admin accounts and an activity log.</p><span class="status">Coming soon</span></div>
  </div>
</section>
<?php admin_foot(); ?>