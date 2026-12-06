<?php
require_once __DIR__ . '/lang.php';
require_once __DIR__ . '/track.php';
require_once __DIR__ . '/icons.php';
require_once __DIR__ . '/sites.php';
require_once __DIR__ . '/cards.php';
track_view();
$activeNav = $activeNav ?? '';
$navItems = [
    'home'     => ['/', 'nav.home'],
    'library'  => ['https://myanmarmuslim.org', 'nav.library'],
    'cemetery' => [CEMETERY_URL, 'nav.cemetery'],
    'masjids'  => ['/masjids', 'nav.masjids'],
    'bargahs'  => ['/imam-bargahs', 'nav.bargahs'],
    'heritage' => ['#', 'nav.heritage'],
    'azaan'    => ['/azaan', 'nav.azaan'],
    'scholars' => ['#', 'nav.scholars'],
    'youth'    => ['#', 'nav.youth'],
    'services' => ['#', 'nav.services'],
];
$here = strtok($_SERVER['REQUEST_URI'], '?');
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars(($pageTitle ?? t('nav.home')) . ' | ' . t('site.name')) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;500;600&family=Noto+Sans+Myanmar:wght@400;500;600&family=Source+Serif+4:opsz,wght@8..60,600;8..60,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/style.css">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<meta name="theme-color" content="#083d2e">
</head>
<body>
<header class="site-header">
  <div class="topbar">
    <div class="wrap">
      
      <span class="langs">
        <a href="<?= htmlspecialchars($here) ?>?lang=en" lang="en"<?= $lang === 'en' ? ' class="on"' : '' ?>>English</a>
        <a href="<?= htmlspecialchars($here) ?>?lang=my" lang="my"<?= $lang === 'my' ? ' class="on"' : '' ?>>&#4121;&#4156;&#4116;&#4154;&#4121;&#4140;</a>
      </span>
    </div>
  </div>
  <div class="mainbar">
    <div class="wrap mainbar-in">
      <a class="brand" href="/">
        <span class="mark">
          <svg viewBox="0 0 40 40" width="30" height="30" aria-hidden="true"><g fill="none" stroke="#e3c25b" stroke-width="2"><rect x="9" y="9" width="22" height="22"/><rect x="9" y="9" width="22" height="22" transform="rotate(45 20 20)"/></g></svg>
        </span>
        <span class="brand-text">
          <strong><?= htmlspecialchars(t('site.name')) ?></strong>
          <small><?= htmlspecialchars(t('site.tagline')) ?></small>
        </span>
      </a>
      <button class="menu-btn" aria-label="Menu" onclick="document.body.classList.toggle('nav-open')">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
  <nav class="main-nav" aria-label="Main">
    <div class="wrap">
      <?php foreach ($navItems as $key => $item): ?>
        <a href="<?= $item[0] ?>"<?= $key === $activeNav ? ' class="active"' : '' ?><?= strpos($item[0], 'http') === 0 ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= htmlspecialchars(t($item[1])) ?></a>
      <?php endforeach; ?>
    </div>
  </nav>
</header>
<main>