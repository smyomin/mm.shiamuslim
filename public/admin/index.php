<?php
require __DIR__ . '/../../includes/auth.php';
require __DIR__ . '/../../includes/admin-layout.php';
$user = require_admin();
admin_head('Dashboard', $user);
?>
<h1>Dashboard</h1>
<p>Signed in as <strong><?= htmlspecialchars($user['username']) ?></strong>.</p>
<div class="module-grid">
  <div class="module"><h3>Members</h3><p>Approve and manage member accounts.</p><span class="status">Coming soon</span></div>
  <?php
$tz = new DateTimeZone('Asia/Yangon');
$today = (new DateTime('now', $tz))->format('Y-m-d');
$weekAgo = (new DateTime('-6 days', $tz))->format('Y-m-d');
$q = db()->prepare('SELECT COALESCE(SUM(views), 0) FROM stats_daily WHERE day = ?');
$q->execute([$today]);
$viewsToday = (int) $q->fetchColumn();
$q = db()->prepare('SELECT COUNT(*) FROM stats_visitors WHERE day = ?');
$q->execute([$today]);
$visitorsToday = (int) $q->fetchColumn();
$q = db()->prepare('SELECT COALESCE(SUM(views), 0) FROM stats_daily WHERE day >= ?');
$q->execute([$weekAgo]);
$viewsWeek = (int) $q->fetchColumn();
?>
  <div class="module"><h3>Visitor statistics</h3><p>Today: <strong><?= $viewsToday ?></strong> page views from <strong><?= $visitorsToday ?></strong> visitors.<br>Last 7 days: <strong><?= $viewsWeek ?></strong> page views.</p><span class="status">Details coming soon</span></div>
  <div class="module"><h3>Administration</h3><p>Admin accounts and an activity log.</p><span class="status">Coming soon</span></div>
  <div class="module"><h3>Directory data</h3><p>Masjids and imam bargahs are loaded from the spreadsheet, not edited here.</p></div>
</div>
<?php admin_foot(); ?>