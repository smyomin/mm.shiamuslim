<?php
require_once __DIR__ . '/../includes/lang.php';
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/detail.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$st = db()->prepare(
    "SELECT i.*, c.name_en AS city_en, c.name_my AS city_my
     FROM imam_bargahs i LEFT JOIN cities c ON c.id = i.city_id
     WHERE i.id = ? AND i.is_published = 1 AND i.visible_to = 'everyone'"
);
$st->execute([$id]);
$r = $st->fetch();
if (!$r) {
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = loc($r, 'name');
$activeNav = 'bargahs';
require __DIR__ . '/../includes/header.php';
$place = trim(loc($r, 'township') . ', ' . loc($r, 'city'), ', ');
$hasMap = strpos($r['map_url'], 'https://') === 0;
$hasWomen = in_array($r['womens_section'], ['yes', 'no'], true);
$hasCard = loc($r, 'address') !== '' || $hasMap || $hasWomen || $r['phone'] !== '';
?>
<section class="page-head">
  <div class="wrap">
    <h1><?= htmlspecialchars(loc($r, 'name')) ?></h1>
    <p><?= htmlspecialchars(t('type.' . $r['type']) . ($place !== '' ? ' | ' . $place : '')) ?></p>
  </div>
</section>
<section class="wrap list-section">
  <div class="detail-layout<?= $hasCard ? '' : ' single' ?>">
    <?= detail_photo('imam-bargahs', $r['photo'], loc($r, 'name')) ?>
    <?php if ($hasCard): ?>
      <aside class="detail-card">
        <?php if (loc($r, 'address') !== ''): ?>
          <div class="row">
            <span class="label"><?= htmlspecialchars(t('masjid.address')) ?></span>
            <p><?= htmlspecialchars(loc($r, 'address')) ?></p>
          </div>
        <?php endif; ?>
        <?php if ($hasWomen): ?>
          <div class="row">
            <span class="label"><?= htmlspecialchars(t('bargah.womens')) ?></span>
            <p><?= htmlspecialchars(t('bargah.womens.' . $r['womens_section'])) ?></p>
          </div>
        <?php endif; ?>
        <?php if ($hasMap): ?>
          <a class="btn btn-gold" href="<?= htmlspecialchars($r['map_url']) ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars(t('masjids.directions')) ?></a>
        <?php endif; ?>
        <?php if ($r['phone'] !== ''): ?>
          <p class="locked"><?= htmlspecialchars(t('masjid.members')) ?></p>
        <?php endif; ?>
      </aside>
    <?php endif; ?>
  </div>
  <div class="detail-more">
    <?= detail_text(t('masjid.about'), loc($r, 'description')) ?>
    <?= detail_text(t('bargah.programmes'), loc($r, 'programmes')) ?>
    <?= detail_text(t('masjid.notes'), loc($r, 'notes')) ?>
    <a class="back" href="/imam-bargahs"><?= htmlspecialchars(t('bargah.back')) ?></a>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>