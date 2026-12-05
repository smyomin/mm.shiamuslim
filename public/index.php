<?php
$activeNav = 'home'; require __DIR__ . '/../includes/header.php';
$pageTitle = t('nav.home');
$activeNav = 'home';
?>
<section class="hero">
  <div class="wrap">
    <h1><?= htmlspecialchars(t('hero.title')) ?></h1>
    <p><?= htmlspecialchars(t('hero.text')) ?></p>
    <div class="hero-actions">
      <a class="btn btn-gold" href="https://myanmarmuslim.org" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars(t('hero.btn.library')) ?></a>
      <a class="btn btn-line" href="/masjids"><?= htmlspecialchars(t('hero.btn.masjid')) ?></a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/azaan.php'; $az = azaan_today(); ?>
<section class="azaan">
  <div class="wrap">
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
      <?php else: ?>
        <p class="azaan-note"><?= htmlspecialchars(t('azaan.unavailable')) ?></p>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php
$modules = [
    'library'  => 'https://myanmarmuslim.org',
    'cemetery' => null,
    'masjids'  => '/masjids',
    'bargahs'  => '/imam-bargahs',
    'heritage' => null,
    'azaan'    => null,
    'scholars' => null,
    'youth'    => null,
    'services' => null,
];
?>
<section class="modules">
  <div class="wrap">
    <h2><?= htmlspecialchars(t('modules.heading')) ?></h2>
    <div class="module-grid">
      <?php foreach ($modules as $key => $url):
          $live = $url !== null;
          $tag = $live ? 'a' : 'div';
          $attrs = '';
          if ($live) {
              $attrs = ' href="' . $url . '"';
              if (strpos($url, 'http') === 0) {
                  $attrs .= ' target="_blank" rel="noopener noreferrer"';
              }
          }
      ?>
        <<?= $tag ?><?= $attrs ?> class="module<?= $live ? ' is-live' : '' ?>" style="--c: <?= module_style($key)[1] ?>"><span class="mod-ico"><?= icon(module_style($key)[0], 24) ?></span>
          <h3><?= htmlspecialchars(t("mod.$key.name")) ?></h3>
          <p><?= htmlspecialchars(t("mod.$key.desc")) ?></p>
          <span class="status"><?= htmlspecialchars(t($live ? 'status.open' : 'status.soon')) ?></span>
        </<?= $tag ?>>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>