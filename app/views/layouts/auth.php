<!DOCTYPE html>
<html lang="uz">
<head>
  <title><?= e($title . ' — ' . APP_NAME) ?></title>
  <?= view('partials/head', ['description' => $description ?? APP_DESCRIPTION]) ?>
</head>
<body>
  <?= view('partials/icons') ?>
  <div class="auth-shell">
    <aside class="auth-aside">
      <a class="brand" href="/" aria-label="QALQON — bosh sahifa">
        <svg class="brand__mark" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M12 2.5 20 5.5v6.1c0 5-3.4 8.7-8 10.9-4.6-2.2-8-5.9-8-10.9V5.5l8-3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
          <path d="m8.4 12.1 2.5 2.5 4.7-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span>QALQON<span class="brand__dot">.</span></span>
      </a>

      <div class="auth-aside__body">
        <span class="eyebrow">Shaxsiy hisob</span>
        <p class="auth-aside__title">Xizmatlarni bir joyda buyurtma qiling va kuzatib boring.</p>
        <ul class="check-list check-list--dark">
          <li><span class="check" aria-hidden="true"><svg><use href="#i-check"></use></svg></span><span>Savatga qo‘shish va onlayn buyurtma berish</span></li>
          <li><span class="check" aria-hidden="true"><svg><use href="#i-check"></use></svg></span><span>Buyurtma holatini real vaqtda kuzatish</span></li>
          <li><span class="check" aria-hidden="true"><svg><use href="#i-check"></use></svg></span><span>Barcha xizmatlar bo‘yicha yagona hisob</span></li>
        </ul>
      </div>

      <p class="auth-aside__foot">© <?= date('Y') ?> QALQON MChJ · Toshkent</p>
    </aside>

    <main class="auth-main" id="main">
      <div class="auth-card">
        <a class="auth-back" href="/">← Bosh sahifaga qaytish</a>
        <?= view('partials/flashes') ?>
        <?= $content ?>
      </div>
    </main>
  </div>
  <script src="<?= asset('js/app.js') ?>" defer></script>
</body>
</html>
