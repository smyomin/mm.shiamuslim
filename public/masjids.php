<?php
require_once __DIR__ . '/../includes/lang.php';
require __DIR__ . '/../includes/db.php';
$pageTitle = t('masjids.title');
$activeNav = 'masjids';
require __DIR__ . '/../includes/header.php';

$rows = db()->query(
    "SELECT * FROM masjids WHERE is_published = 1 AND visible_to = 'everyone' ORDER BY sort_order, name_en"
)->fetchAll();
?>
<section class="page-head">
  <div class="wrap">
    <h1><?= htmlspecialchars(t('masjids.title')) ?></h1>
    <p><?= htmlspecialchars(t('masjids.intro')) ?></p>
  </div>
</section>
<section class="wrap list-section">
  <?php if (!$rows): ?>
    <p class="azaan-note"><?= htmlspecialchars(t('masjids.empty')) ?></p>
  <?php else: ?>
    <div class="module-grid">
      <?php foreach ($rows as $r): ?>
        <div class="module">
          <h3><?= htmlspecialchars(loc($r, 'name')) ?></h3>
          <p class="meta"><?= htmlspecialchars(trim(loc($r, 'township') . ', ' . loc($r, 'city'), ', ')) ?></p>
          <?php if (loc($r, 'address') !== ''): ?><p><?= htmlspecialchars(loc($r, 'address')) ?></p><?php endif; ?>
          <?php if (strpos($r['map_url'], 'https://') === 0): ?>
            <a class="status" href="<?= htmlspecialchars($r['map_url']) ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars(t('masjids.directions')) ?></a>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>