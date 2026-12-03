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
<?php
$modules = [
    ['Library', 'Books, news, videos and duas.', 'https://myanmarmuslim.org'],
    ['Cemetery', 'Search for a grave and get directions.', null],
    ['Masjids', 'Addresses, contacts and prayer arrangements.', null],
    ['Imam Bargahs', 'Hussainiyahs and imam bargahs with majlis details.', null],
    ['History and Heritage', 'The story of the community and its landmarks.', null],
    ['Azaan and Events', 'Prayer times and the community calendar.', null],
    ['Scholars', 'Scholars and how to reach them.', null],
    ['Youth', 'The youth network and its programmes.', null],
    ['Community Services', 'Support and services for the community.', null],
];
?>
<section class="modules">
  <div class="wrap">
    <h2>Explore the community</h2>
    <div class="module-grid">
      <?php foreach ($modules as [$name, $desc, $url]):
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
        <<?= $tag ?><?= $attrs ?> class="module<?= $live ? ' is-live' : '' ?>">
          <h3><?= htmlspecialchars($name) ?></h3>
          <p><?= htmlspecialchars($desc) ?></p>
          <span class="status"><?= $live ? 'Open' : 'Coming soon' ?></span>
        </<?= $tag ?>>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>