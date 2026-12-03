<?php
$siteName = 'Myanmar Shia Muslim Community';
$activeNav = $activeNav ?? '';
$navItems = [
    'home'     => ['/', 'Home'],
    'library'  => ['https://myanmarmuslim.org', 'Library'],
    'cemetery' => ['#', 'Cemetery'],
    'masjids'  => ['#', 'Masjids'],
    'bargahs'  => ['#', 'Imam Bargahs'],
    'heritage' => ['#', 'Heritage'],
    'azaan'    => ['#', 'Azaan &amp; Events'],
    'scholars' => ['#', 'Scholars'],
    'youth'    => ['#', 'Youth'],
    'services' => ['#', 'Services'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars(($pageTitle ?? 'Home') . ' | ' . $siteName) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;500;600&family=Noto+Sans+Myanmar:wght@400;500;600&family=Source+Serif+4:opsz,wght@8..60,600;8..60,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="site-header">
  <div class="topbar">
    <div class="wrap">Mosques, imam bargahs, heritage and community services</div>
  </div>
  <div class="mainbar">
    <div class="wrap mainbar-in">
      <a class="brand" href="/">
        <span class="mark">
          <svg viewBox="0 0 40 40" width="30" height="30" aria-hidden="true"><g fill="none" stroke="#e3c25b" stroke-width="2"><rect x="9" y="9" width="22" height="22"/><rect x="9" y="9" width="22" height="22" transform="rotate(45 20 20)"/></g></svg>
        </span>
        <span class="brand-text">
          <strong><?= $siteName ?></strong>
          <small>Faith, heritage and service</small>
        </span>
      </a>
      <button class="menu-btn" aria-label="Open menu" onclick="document.body.classList.toggle('nav-open')">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
  <nav class="main-nav" aria-label="Main">
    <div class="wrap">
      <?php foreach ($navItems as $key => $item): ?>
        <a href="<?= $item[0] ?>"<?= $key === $activeNav ? ' class="active"' : '' ?><?= strpos($item[0], 'http') === 0 ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= $item[1] ?></a>
      <?php endforeach; ?>
    </div>
  </nav>
</header>
<main>