<?php
$features = service_features($service);
$deliveryLabel = $service['billing'] === 'once' ? 'Yetkazib berish' : 'Ishga tushirish';
?>
<article class="container detail">
  <header class="detail__head">
    <nav class="breadcrumb" aria-label="Joylashuv">
      <a href="/">Bosh sahifa</a>
      <span aria-hidden="true">/</span>
      <a href="/services">Xizmatlar</a>
      <span aria-hidden="true">/</span>
      <a href="/services?category=<?= e($service['category_slug']) ?>"><?= e($service['category_name']) ?></a>
    </nav>
    <span class="eyebrow"><?= e($service['category_name']) ?></span>
    <h1 class="detail__title"><?= e($service['name']) ?></h1>
    <p class="lead"><?= e($service['tagline']) ?></p>
  </header>

  <div class="detail__main">
    <figure class="detail__media">
      <img src="<?= asset('img/' . ($service['category_image'] ?: 'cat-cybersecurity.jpg')) ?>" alt="" width="1200" height="600">
    </figure>

    <section class="detail__section" aria-labelledby="about-title">
      <h2 id="about-title">Xizmat haqida</h2>
      <p><?= nl2br(e($service['description'])) ?></p>
    </section>

    <?php if ($features !== []): ?>
      <section class="detail__section" aria-labelledby="includes-title">
        <h2 id="includes-title">Nimalar kiradi</h2>
        <ul class="check-list">
          <?php foreach ($features as $feature): ?>
            <li>
              <span class="check" aria-hidden="true"><svg><use href="#i-check"></use></svg></span>
              <span><?= e($feature) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endif; ?>
  </div>

  <aside class="buy-card" aria-label="Buyurtma berish">
    <div class="buy-card__price">
      <span class="amount"><?= e(money((int) $service['price'])) ?></span>
      <span class="unit"><?= $service['billing'] === 'once' ? 'bir martalik to‘lov' : 'har oy, shartnoma asosida' ?></span>
    </div>

    <dl class="buy-meta">
      <div><dt>Yo‘nalish</dt><dd><?= e($service['category_name']) ?></dd></div>
      <div><dt><?= e($deliveryLabel) ?></dt><dd><?= $service['delivery_days'] ? (int) $service['delivery_days'] . ' kun' : 'Kelishilgan holda' ?></dd></div>
      <div><dt>To‘lov turi</dt><dd><?= e(billing_label($service['billing'])) ?></dd></div>
    </dl>

    <form method="post" action="/cart/add" class="buy-form">
      <?= csrf_field() ?>
      <input type="hidden" name="service_id" value="<?= (int) $service['id'] ?>">
      <input type="hidden" name="return_to" value="/services/<?= e($service['slug']) ?>">
      <button class="btn btn--primary btn--block" type="submit"><?= $inCart ? 'Savatga yana qo‘shish' : 'Savatga qo‘shish' ?></button>
    </form>

    <?php if ($inCart): ?>
      <a class="btn btn--dark btn--block" href="/cart">Savatda — ko‘rib chiqish <svg aria-hidden="true"><use href="#i-arrow"></use></svg></a>
    <?php endif; ?>

    <p class="buy-card__note">Buyurtmadan so‘ng mas’ul menejer ikki soat ichida bog‘lanadi va ish rejasini kelishadi.</p>
    <a class="buy-card__link" href="/contact">Savol bormi? Yozing <svg aria-hidden="true"><use href="#i-arrow"></use></svg></a>
  </aside>
</article>

<?php if ($related !== []): ?>
  <section class="section section--tight section--bordered" aria-labelledby="related-title">
    <div class="container">
      <div class="section-head section-head--row">
        <div>
          <span class="eyebrow">Shu yo‘nalishda</span>
          <h2 class="h2" id="related-title">O‘xshash xizmatlar</h2>
        </div>
        <a class="link-arrow" href="/services?category=<?= e($service['category_slug']) ?>">Yo‘nalishdagi barcha xizmatlar <svg aria-hidden="true"><use href="#i-arrow"></use></svg></a>
      </div>
      <div class="card-grid">
        <?php foreach ($related as $item): ?>
          <?= view('partials/service-card', ['service' => $item]) ?>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>
