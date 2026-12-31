<section class="section error-page">
  <div class="container error-page__inner">
    <span class="error-page__code"><?= (int) $code ?></span>
    <span class="eyebrow">Xatolik</span>
    <h1 class="h1"><?= e($title) ?></h1>
    <p class="lead"><?= e($message) ?></p>
    <div class="error-page__actions">
      <a class="btn btn--primary" href="/">Bosh sahifa</a>
      <a class="btn btn--dark" href="/services">Xizmatlar katalogi</a>
    </div>
  </div>
</section>
