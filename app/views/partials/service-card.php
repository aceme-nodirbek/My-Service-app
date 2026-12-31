<article class="card">
  <span class="card__cat"><?= e($service['category_name']) ?></span>
  <h3><a href="/services/<?= e($service['slug']) ?>"><?= e($service['name']) ?></a></h3>
  <p class="card__tag"><?= e($service['tagline']) ?></p>
  <div class="card__foot">
    <span class="card__price">
      <?= e(money((int) $service['price'])) ?>
      <small><?= e(billing_label($service['billing'])) ?></small>
    </span>
    <span class="card__go" aria-hidden="true"><svg><use href="#i-arrow"></use></svg></span>
  </div>
</article>
