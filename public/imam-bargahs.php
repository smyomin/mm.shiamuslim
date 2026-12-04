<?php
require_once __DIR__ . '/../includes/lang.php';
require __DIR__ . '/../includes/db.php';
$pageTitle = t('bargahs.title');
$activeNav = 'bargahs';
require __DIR__ . '/../includes/header.php';

$cityId = isset($_GET['city']) ? (int) $_GET['city'] : 0;
$type = $_GET['type'] ?? '';
if (!in_array($type, ['imam_bargah', 'hussainiyah'], true)) {
    $type = '';
}
$url = fn(int $c, string $t) => '/imam-bargahs' . (($c || $t) ? '?' . http_build_query(array_filter(['city' => $c ?: null, 'type' => $t ?: null])) : '');

$cities = db()->query(
    "SELECT c.* FROM cities c WHERE c.is_active = 1 AND EXISTS (
        SELECT 1 FROM imam_bargahs i WHERE i.city_id = c.id AND i.is_published = 1 AND i.visible_to = 'everyone'
     ) ORDER BY c.sort_order"
)->fetchAll();
$types = db()->query(
    "SELECT DISTINCT type FROM imam_bargahs WHERE is_published = 1 AND visible_to = 'everyone' ORDER BY type"
)->fetchAll(PDO::FETCH_COLUMN);

$sql = "SELECT i.*, c.name_en AS city_en, c.name_my AS city_my
        FROM imam_bargahs i LEFT JOIN cities c ON c.id = i.city_id
        WHERE i.is_published = 1 AND i.visible_to = 'everyone'";
$args = [];
if ($cityId > 0) {
    $sql .= ' AND i.city_id = ?';
    $args[] = $cityId;
}
if ($type !== '') {
    $sql .= ' AND i.type = ?';
    $args[] = $type;
}
$sql .= ' ORDER BY c.sort_order, i.sort_order, i.name_en';
$st = db()->prepare($sql);
$st->execute($args);
$rows = $st->fetchAll();
?>
<section class="page-head">
  <div class="wrap">
    <h1><?= htmlspecialchars(t('bargahs.title')) ?></h1>
    <p><?= htmlspecialchars(t('bargahs.intro')) ?></p>
  </div>
</section>
<section class="wrap list-section">
  <?php if (count($cities) > 1): ?>
    <nav class="chips" aria-label="<?= htmlspecialchars(t('masjids.allcities')) ?>">
      <a class="chip<?= $cityId === 0 ? ' on' : '' ?>" href="<?= htmlspecialchars($url(0, $type)) ?>"><?= htmlspecialchars(t('masjids.allcities')) ?></a>
      <?php foreach ($cities as $c): ?>
        <a class="chip<?= $cityId === (int) $c['id'] ? ' on' : '' ?>" href="<?= htmlspecialchars($url((int) $c['id'], $type)) ?>"><?= htmlspecialchars(loc($c, 'name')) ?></a>
      <?php endforeach; ?>
    </nav>
  <?php endif; ?>
  <?php if (count($types) > 1): ?>
    <nav class="chips" aria-label="<?= htmlspecialchars(t('bargahs.alltypes')) ?>">
      <a class="chip<?= $type === '' ? ' on' : '' ?>" href="<?= htmlspecialchars($url($cityId, '')) ?>"><?= htmlspecialchars(t('bargahs.alltypes')) ?></a>
      <?php foreach ($types as $tp): ?>
        <a class="chip<?= $type === $tp ? ' on' : '' ?>" href="<?= htmlspecialchars($url($cityId, $tp)) ?>"><?= htmlspecialchars(t('type.' . $tp)) ?></a>
      <?php endforeach; ?>
    </nav>
  <?php endif; ?>
  <?php if (!$rows): ?>
    <p class="azaan-note"><?= htmlspecialchars(t('bargahs.empty')) ?></p>
  <?php else: ?>
    <div class="module-grid">
      <?php foreach ($rows as $r): ?>
        <div class="module">
          <span class="tag"><?= htmlspecialchars(t('type.' . $r['type'])) ?></span>
          <h3><a href="/imam-bargah?id=<?= (int) $r['id'] ?>"><?= htmlspecialchars(loc($r, 'name')) ?></a></h3>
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