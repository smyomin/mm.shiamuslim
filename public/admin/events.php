<?php
require __DIR__ . '/../../includes/auth.php';
require __DIR__ . '/../../includes/admin-layout.php';
$user = require_master();
$h = fn($s): string => htmlspecialchars((string) $s);
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$rows = db()->query(
    "SELECT e.*, COALESCE(m.name_en, b.name_en) AS venue, IF(e.masjid_id IS NULL, 'bargah', 'masjid') AS vtype
     FROM events e
     LEFT JOIN masjids m ON m.id = e.masjid_id
     LEFT JOIN imam_bargahs b ON b.id = e.bargah_id
     ORDER BY e.starts_on DESC, e.start_time DESC
     LIMIT 300"
)->fetchAll();

admin_head('Events', $user, 'events');
?>
<?php if ($flash !== ''): ?><p class="flash"><?= $h($flash) ?></p><?php endif; ?>
<p><a class="btn-admin" href="/admin/event-edit">Add event</a></p>
<?php if (!$rows): ?>
  <p class="azaan-note">No events yet.</p>
<?php else: ?>
  <div class="table-wrap">
    <table class="admin-table">
      <thead><tr><th>Event</th><th>Venue</th><th>When</th><th>Type</th><th>Seen by</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><strong><?= $h($r['title_en']) ?></strong><?= $r['title_my'] !== '' ? '<div class="sub">' . $h($r['title_my']) . '</div>' : '' ?></td>
          <td><?= $h($r['venue']) ?><div class="sub"><?= $r['vtype'] === 'masjid' ? 'Masjid' : 'Imam Bargah' ?></div></td>
          <td><?php if ($r['repeat_type'] === 'weekly'): ?>Every <?= $h(date('l', strtotime($r['starts_on']))) ?><div class="sub"><?= $h(substr($r['start_time'], 0, 5)) ?> &middot; from <?= $h($r['starts_on']) ?><?= $r['ends_on'] ? ' to ' . $h($r['ends_on']) : '' ?></div><?php else: ?><?= $h($r['starts_on']) ?><div class="sub"><?= $h(substr($r['start_time'], 0, 5)) ?></div><?php endif; ?></td>
          <td><?= $h(ucfirst($r['category'])) ?></td>
          <td><?= $r['visible_to'] === 'members' ? 'Members' : 'Everyone' ?></td>
          <td><span class="badge <?= $r['is_published'] ? 'on' : 'off' ?>"><?= $r['is_published'] ? 'Live' : 'Hidden' ?></span></td>
          <td><a href="/admin/event-edit?id=<?= (int) $r['id'] ?>">Edit</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
<?php admin_foot(); ?>