<?php
$pageTitle = 'Home';
$activeNav = 'home';
require __DIR__ . '/../includes/header.php';
?>
<section class="hero">
  <div class="wrap">
    <h1>Faith, heritage and community in one place</h1>
    <p>Find mosques and imam bargahs, check azaan times, search the cemetery and read the library, all from your phone.</p>
    <div class="hero-actions">
      <a class="btn btn-gold" href="https://myanmarmuslim.org" target="_blank" rel="noopener noreferrer">Open the library</a>
      <a class="btn btn-line" href="#">Find a masjid</a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/azaan.php'; $az = azaan_today(); ?>
<section class="azaan">
  <div class="wrap">
    <div class="azaan-card">
      <div class="azaan-head">
        <strong>Prayer times, Yangon</strong>
        <?php if ($az): ?><span><?= htmlspecialchars($az['date']) ?><?= $az['hijri'] ? ' | ' . htmlspecialchars($az['hijri']) : '' ?></span><?php endif; ?>
      </div>
      <?php if ($az): ?>
        <ul class="azaan-times">
          <?php foreach ($az['times'] as $label => $time): ?>
            <li><span><?= $label ?></span><b><?= htmlspecialchars($time) ?></b></li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="azaan-note">Prayer times are temporarily unavailable. Please check again soon.</p>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>