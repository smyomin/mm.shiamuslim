<?php
require_once __DIR__ . '/../includes/lang.php';
require __DIR__ . '/../includes/azaan.php';
require __DIR__ . '/../includes/hijri.php';
$pageTitle = t('azaan.page.title');
$activeNav = 'azaan';
require __DIR__ . '/../includes/header.php';
$az = azaan_today();
$upcoming = $az ? upcoming_islamic_dates($az, 5) : [];

$rows = [];
$next = null;
if ($az) {
    $nowHm = (new DateTime('now', new DateTimeZone('Asia/Yangon')))->format('H:i');
    $rows = [
        ['prayer.fajr', 'moon', $az['times']['Fajr']],
        ['prayer.sunrise', 'sunrise', $az['times']['Sunrise']],
        ['prayer.dhuhr.asr', 'sun', $az['times']['Dhuhr']],
        ['prayer.maghrib.isha', 'sunset', $az['times']['Maghrib']],
    ];
    foreach ($rows as $i => $r) {
        if ($r[2] > $nowHm) {
            $next = $i;
            break;
        }
    }
    if ($next === null) {
        $next = 0;
    }
}
?>
<section class="page-head">
  <div class="wrap">
    <h1><?= htmlspecialchars(t('azaan.page.title')) ?></h1>
    <p><?= htmlspecialchars(t('azaan.page.intro')) ?></p>
  </div>
</section>
<section class="wrap list-section">
  <div class="az-layout">
    <div class="az-col az-left">
      <div class="az-card az-prayer">
        <div class="az-head"><strong><?= htmlspecialchars(t('azaan.title')) ?></strong></div>
        <?php if ($az): ?>
          <ul class="az-rows">
            <?php foreach ($rows as $i => [$label, $ico, $time]): ?>
              <li class="az-row<?= $i === $next ? ' next' : '' ?>">
                <span class="az-ico"><?= icon($ico, 20) ?></span>
                <span class="az-name"><?= htmlspecialchars(t($label)) ?><?php if ($i === $next): ?> <em><?= htmlspecialchars(t('azaan.next')) ?></em><?php endif; ?></span>
                <b class="az-time"><?= htmlspecialchars($time) ?></b>
              </li>
            <?php endforeach; ?>
          </ul>
          <p class="azaan-method"><?= htmlspecialchars(t('azaan.method')) ?></p>
        <?php else: ?>
          <p class="azaan-note"><?= htmlspecialchars(t('azaan.unavailable')) ?></p>
        <?php endif; ?>
      </div>
      <div class="az-upcoming"><?= upcoming_panel($upcoming) ?></div>
    </div>

    <div class="az-col az-right">
      <?php if ($az && !empty($az['hm'])): ?>
        <div class="hijri-banner az-hijri">
          <span class="lbl"><?= htmlspecialchars(t('azaan.today.islamic')) ?></span>
          <div class="big"><?= htmlspecialchars($az['hd'] . ' ' . t('hijri.' . $az['hm']) . ' ' . $az['hy'] . ' ' . t('hijri.era')) ?></div>
          <div class="greg"><?= htmlspecialchars(t('weekday.' . $az['w']) . ', ' . $az['d'] . ' ' . t('month.' . $az['m']) . ' ' . $az['y']) ?></div>
          <div class="note"><?= htmlspecialchars(t('azaan.hijri.note')) ?></div>
        </div>
      <?php endif; ?>
      <div class="panel az-events">
        <h2 class="h-ico"><?= icon('users', 18) ?><span><?= htmlspecialchars(t('events.title')) ?></span></h2>
        <p class="azaan-note"><?= htmlspecialchars(t('events.soon')) ?></p>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>