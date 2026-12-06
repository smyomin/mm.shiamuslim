<?php
require_once __DIR__ . '/../includes/lang.php';
require __DIR__ . '/../includes/azaan.php';
$pageTitle = t('azaan.page.title');
$activeNav = 'azaan';
require __DIR__ . '/../includes/header.php';
$az = azaan_today();
?>
<section class="page-head">
  <div class="wrap">
    <h1><?= htmlspecialchars(t('azaan.page.title')) ?></h1>
    <p><?= htmlspecialchars(t('azaan.page.intro')) ?></p>
  </div>
</section>
<section class="wrap list-section">
  <div class="azaan-card">
    <div class="azaan-head">
      <strong><?= htmlspecialchars(t('azaan.title')) ?></strong>
      <?php if ($az): ?><span><?= htmlspecialchars(azaan_dates($az)) ?></span><?php endif; ?>
    </div>
    <?php if ($az): ?>
      <ul class="azaan-times">
        <?php foreach ($az['times'] as $label => $time): ?>
          <li><span><?= htmlspecialchars(t('prayer.' . strtolower($label))) ?></span><b><?= htmlspecialchars($time) ?></b></li>
        <?php endforeach; ?>
      </ul>
      <p class="azaan-method"><?= htmlspecialchars(t('azaan.method')) ?></p>
    <?php else: ?>
      <p class="azaan-note"><?= htmlspecialchars(t('azaan.unavailable')) ?></p>
    <?php endif; ?>
  </div>

  <h2 class="events-h"><?= htmlspecialchars(t('events.title')) ?></h2>
  <p class="azaan-note"><?= htmlspecialchars(t('events.soon')) ?></p>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>