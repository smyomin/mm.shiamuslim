<?php $siteName = 'Myanmar Shia Portal'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars(($pageTitle ?? 'Home') . ' | ' . $siteName) ?></title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="site-header">
  <div class="wrap bar">
    <a class="brand" href="/"><?= $siteName ?></a>
    <button class="menu-btn" aria-label="Menu" onclick="document.body.classList.toggle('nav-open')">&#9776;</button>
  </div>
  <nav class="main-nav">
    <div class="wrap">
      <a href="/">Home</a>
      <a href="https://myanmarmuslims.org">Library</a>
      <a href="#">Cemetery</a>
      <a href="#">Masjids</a>
      <a href="#">Imam Bargahs</a>
      <a href="#">History &amp; Heritage</a>
      <a href="#">Azaan &amp; Events</a>
      <a href="#">Scholars</a>
      <a href="#">Youth</a>
      <a href="#">Services</a>
    </div>
  </nav>
</header>
<main class="wrap">