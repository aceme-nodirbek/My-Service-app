<?php
$querySuffix = $q !== '' ? '&q=' . urlencode($q) : '';
?>
<section class="page-head">
  <div class="container">
    <nav class="breadcrumb" aria-label="Joylashuv">
      <a href="/">Bosh sahifa</a>
      <span aria-hidden="true">/</span>
      <span>Xizmatlar</span>
      <?php if ($activeCategory): ?>
        <span aria-hidden="true">/</span>
        <span><?= e($activeCategory['name']) ?></span>
      <?php endif; ?>
    </nav>
    <h1 class="h1 page-head__title"><?= e($activeCategory['name'] ?? 'Xizmatlar katalogi') ?></h1>
    <p class="lead"><?= e($activeCategory['description'] ?? 'Kiberxavfsizlikdan bulutgacha — tayyor xizmatni tanlang va bir necha daqiqada buyurtma bering.') ?></p>
  </div>
</section>

<section class="section section--flush-top">
  <div class="container">
    <div class="catalog-tools">
      <nav class="chips" aria-label="Yo‘nalishlar bo‘yicha filtr">
        <a class="chip" href="/services<?= $q !== '' ? '?q=' . urlencode($q) : '' ?>"<?= $activeCategory === null ? ' aria-current="true"' : '' ?>>Barchasi <b><?= (int) $totalAll ?></b></a>
        <?php foreach ($categories as $category): ?>
          <a class="chip" href="/services?category=<?= e($category['slug']) ?><?= $querySuffix ?>"<?= ($activeCategory['slug'] ?? '') === $category['slug'] ? ' aria-current="true"' : '' ?>>
            <?= e($category['name']) ?> <b><?= (int) $category['service_count'] ?></b>
          </a>
        <?php endforeach; ?>
      </nav>

      <form class="search" method="get" action="/services" role="search">
        <?php if ($activeCategory): ?>
          <input type="hidden" name="category" value="<?= e($activeCategory['slug']) ?>">
        <?php endif; ?>
        <label class="sr-only" for="catalog-q">Xizmat qidirish</label>
        <input class="input" id="catalog-q" type="search" name="q" value="<?= e($q) ?>" placeholder="Xizmat nomi bo‘yicha qidirish" maxlength="80">
        <button class="btn btn--dark" type="submit">Qidirish</button>
      </form>
    </div>

    <p class="result-count" role="status">
      <?= count($services) ?> ta xizmat topildi<?= $q !== '' ? ' — “' . e($q) . '” so‘rovi bo‘yicha' : '' ?>
    </p>

    <?php if ($services !== []): ?>
      <div class="card-grid">
        <?php foreach ($services as $service): ?>
          <?= view('partials/service-card', ['service' => $service]) ?>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty">
        <h3>Hech narsa topilmadi</h3>
        <p>Qidiruv so‘zini o‘zgartirib ko‘ring yoki boshqa yo‘nalishni tanlang.</p>
        <a class="btn btn--dark" href="/services">Barcha xizmatlar</a>
      </div>
    <?php endif; ?>
  </div>
</section>
