<?php
http_response_code(404);
require_once __DIR__ . '/../includes/lang.php';
$pageTitle = t('error.404.title');
require __DIR__ . '/../includes/header.php';
?>
<section class="notfound">
  <div class="wrap">
    <h1><?= htmlspecialchars(t('error.404.title')) ?></h1>
    <p><?= htmlspecialchars(t('error.404.text')) ?></p>
    <a class="btn btn-gold" href="/"><?= htmlspecialchars(t('error.back')) ?></a>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>