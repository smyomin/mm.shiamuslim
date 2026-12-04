<?php
require_once __DIR__ . '/../includes/lang.php';
require __DIR__ . '/../includes/db.php';
$pageTitle = t('masjids.title');
$activeNav = 'masjids';
require __DIR__ . '/../includes/header.php';

$cityId = isset($_GET['city']) ? (int) $_GET['city'] : 0;

$cities = db()->query(
    "SELECT c.* FROM cities c WHERE c.is_active = 1 AND EXISTS (
        SELECT 1 FROM masjids m WHERE m.city_id = c.id AND m.is_published = 1 AND m.visible_to = 'everyone'
     ) ORDER BY c.sort_order"
)->fetchAll();

$sql = "SELECT m.*, c.name_en AS city_en, c.name_my AS city_my
        FROM masjids m LEFT JOIN cities c ON c.id = m.city_id
        WHERE m.is_published = 1 AND m.visible_to = 'everyone'";
$args = [];
if ($cityId > 0) {
    $sql .= ' AND m.city_id = ?';
    $args[] = $cityId;
}
$sql .= ' ORDER BY c.sort_order, m.sort_order, m.name_en';
$st = db()->prepare($sql);
$st->execute($args);
$rows = $st->fetchAll();
?>
<section class="page-head">
  <div class="wrap">
    <h1><?= htmlspecialchars(t('masjids.title')) ?></h1>
    <p><?= htmlspecialchars(t('masjids.intro')) ?></p>
  </div>
</section>
<section class="wrap list-section">
  <?php if (count($cities) > 1): ?>
    <nav class="chips" aria-label="<?= htmlspecialchars(t('masjids.allcities')) ?>">
      <a class="chip<?= $cityId === 0 ? ' on' : '' ?>" href="/masjids"><?= htmlspecialchars(t('masjids.allcities')) ?></a>
      <?php foreach ($cities as $c): ?>
        <a class="chip<?= $cityId === (int) $c['id'] ? ' on' : '' ?>" href="/masjids?city=<?= (int) $c['id'] ?>"><?= htmlspecialchars(loc($c, 'name')) ?></a>
      <?php endforeach; ?>
    </nav>
  <?php endif; ?>
  <?php if (!$rows): ?>
    <p class="azaan-note"><?= htmlspecialchars(t('masjids.empty')) ?></p>
  <?php else: ?>
    <div class="module-grid">
      <?php foreach ($rows as $r): ?>
        <div class="module">
          <h3><a href="/masjid?id=<?= (int) $r['id'] ?>"><?= htmlspecialchars(loc($r, 'name')) ?></a></h3>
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