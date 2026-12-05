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
  <div class="module"><h3>Visitor statistics</h3><p>Visits, popular pages, languages and countries.</p><span class="status">Coming soon</span></div>
  <div class="module"><h3>Administration</h3><p>Admin accounts and an activity log.</p><span class="status">Coming soon</span></div>
  <div class="module"><h3>Directory data</h3><p>Masjids and imam bargahs are loaded from the spreadsheet, not edited here.</p></div>
</div>
<?php admin_foot(); ?>