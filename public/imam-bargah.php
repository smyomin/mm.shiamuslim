<?php
require_once __DIR__ . '/../includes/lang.php';
require __DIR__ . '/../includes/db.php';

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
?>
<section class="page-head">
  <div class="wrap">
    <h1><?= htmlspecialchars(loc($r, 'name')) ?></h1>
    <p><?= htmlspecialchars(t('type.' . $r['type']) . ($place !== '' ? ' | ' . $place : '')) ?></p>
  </div>
</section>
<section class="wrap list-section">
  <div class="detail">
    <?php if ($r['photo'] !== ''): ?>
      <img class="detail-photo" src="/uploads/imam-bargahs/<?= rawurlencode(basename($r['photo'])) ?>" alt="<?= htmlspecialchars(loc($r, 'name')) ?>">
    <?php endif; ?>

    <?php if (loc($r, 'address') !== ''): ?>
      <div class="detail-block">
        <h2><?= htmlspecialchars(t('masjid.address')) ?></h2>
        <p><?= htmlspecialchars(loc($r, 'address')) ?></p>
        <?php if (strpos($r['map_url'], 'https://') === 0): ?>
          <a class="btn btn-gold" href="<?= htmlspecialchars($r['map_url']) ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars(t('masjids.directions')) ?></a>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if (loc($r, 'description') !== ''): ?>
      <div class="detail-block">
        <h2><?= htmlspecialchars(t('masjid.about')) ?></h2>
        <p><?= nl2br(htmlspecialchars(loc($r, 'description'))) ?></p>
      </div>
    <?php endif; ?>

    <?php if (loc($r, 'programmes') !== ''): ?>
      <div class="detail-block">
        <h2><?= htmlspecialchars(t('bargah.programmes')) ?></h2>
        <p><?= nl2br(htmlspecialchars(loc($r, 'programmes'))) ?></p>
      </div>
    <?php endif; ?>

    <?php if (in_array($r['womens_section'], ['yes', 'no'], true)): ?>
      <div class="detail-block">
        <h2><?= htmlspecialchars(t('bargah.womens')) ?></h2>
        <p><?= htmlspecialchars(t('bargah.womens.' . $r['womens_section'])) ?></p>
      </div>
    <?php endif; ?>

    <?php if (loc($r, 'notes') !== ''): ?>
      <div class="detail-block">
        <h2><?= htmlspecialchars(t('masjid.notes')) ?></h2>
        <p><?= nl2br(htmlspecialchars(loc($r, 'notes'))) ?></p>
      </div>
    <?php endif; ?>

    <?php if ($r['phone'] !== ''): ?>
      <p class="locked"><?= htmlspecialchars(t('masjid.members')) ?></p>
    <?php endif; ?>

    <a class="back" href="/imam-bargahs"><?= htmlspecialchars(t('bargah.back')) ?></a>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>