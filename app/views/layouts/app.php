<?php
$documentTitle = $title === APP_NAME ? APP_NAME . ' — ' . APP_TAGLINE : $title . ' — ' . APP_NAME;
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <title><?= e($documentTitle) ?></title>
  <?= view('partials/head', ['description' => $description ?? APP_DESCRIPTION]) ?>
  <meta property="og:title" content="<?= e($documentTitle) ?>">
  <meta property="og:description" content="<?= e($description ?? APP_DESCRIPTION) ?>">
  <meta property="og:type" content="website">
</head>
<body>
  <?= view('partials/icons') ?>
  <a class="skip-link" href="#main">Asosiy mazmunga o‘tish</a>
  <?= view('partials/header') ?>
  <main id="main">
    <?= view('partials/flashes') ?>
    <?= $content ?>
  </main>
  <?= view('partials/footer') ?>
  <script src="<?= asset('js/app.js') ?>" defer></script>
</body>
</html>
