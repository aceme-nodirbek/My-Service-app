<section class="page-head page-head--compact">
  <div class="container">
    <nav class="breadcrumb" aria-label="Joylashuv">
      <a href="/">Bosh sahifa</a>
      <span aria-hidden="true">/</span>
      <span>Savat</span>
    </nav>
    <h1 class="h1 page-head__title">Savat</h1>
    <p class="lead">Tanlangan xizmatlarni tekshiring va buyurtmani tasdiqlang.</p>
  </div>
</section>

<section class="section section--flush-top">
  <div class="container">
    <?php if ($items === []): ?>
      <div class="empty">
        <h3>Savat bo‘sh</h3>
        <p>Xizmatlar katalogidan kerakli yo‘nalishni tanlab, savatga qo‘shishingiz mumkin.</p>
        <a class="btn btn--primary" href="/services">Xizmatlarni ko‘rish</a>
      </div>
    <?php else: ?>
      <div class="cart-layout">
        <div class="cart-items">
          <?php foreach ($items as $item): ?>
            <?php $cartService = $item['service']; ?>
            <article class="cart-item">
              <div class="cart-item__info">
                <span class="card__cat"><?= e($cartService['category_name']) ?></span>
                <h2><a href="/services/<?= e($cartService['slug']) ?>"><?= e($cartService['name']) ?></a></h2>
                <p><?= e(billing_label($cartService['billing'])) ?> · <?= e(money((int) $cartService['price'])) ?></p>
              </div>
              <div class="cart-item__side">
                <span class="cart-item__total"><?= e(money((int) $item['line_total'])) ?></span>
                <div class="cart-item__actions">
                  <form method="post" action="/cart/update" class="qty-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="service_id" value="<?= (int) $cartService['id'] ?>">
                    <label class="sr-only" for="qty-<?= (int) $cartService['id'] ?>">Miqdor</label>
                    <input class="input qty-input" id="qty-<?= (int) $cartService['id'] ?>" type="number" name="qty" min="1" max="9" value="<?= (int) $item['qty'] ?>">
                    <button class="btn btn--outline btn--sm" type="submit">Yangilash</button>
                  </form>
                  <form method="post" action="/cart/remove">
                    <?= csrf_field() ?>
                    <input type="hidden" name="service_id" value="<?= (int) $cartService['id'] ?>">
                    <button class="btn btn--danger btn--sm" type="submit">O‘chirish</button>
                  </form>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <aside class="summary" aria-label="Buyurtma xulosasi">
          <h2>Buyurtma xulosasi</h2>
          <dl class="summary__rows">
            <div><dt>Xizmatlar</dt><dd><?= count($items) ?> ta</dd></div>
            <?php if ($monthlyTotal > 0): ?>
              <div><dt>Oylik to‘lovlar</dt><dd><?= e(money($monthlyTotal)) ?></dd></div>
            <?php endif; ?>
            <?php if ($onceTotal > 0): ?>
              <div><dt>Bir martalik ishlar</dt><dd><?= e(money($onceTotal)) ?></dd></div>
            <?php endif; ?>
          </dl>
          <div class="summary__total">
            <span>Birinchi to‘lov</span>
            <strong><?= e(money((int) $total)) ?></strong>
          </div>

          <?php if ($user): ?>
            <form method="post" action="/checkout" class="checkout-form">
              <?= csrf_field() ?>
              <div class="field">
                <label for="checkout-note">Izoh <span class="label-note">(ixtiyoriy)</span></label>
                <textarea class="input" id="checkout-note" name="note" rows="3" maxlength="1000" placeholder="Loyiha yoki tashkilotingiz haqida qisqacha"></textarea>
              </div>
              <button class="btn btn--primary btn--block" type="submit">Buyurtmani tasdiqlash</button>
            </form>
            <p class="summary__note">Tasdiqlaganingizdan so‘ng buyurtma menejerga tushadi. To‘lov shartnoma asosida amalga oshiriladi.</p>
          <?php else: ?>
            <div class="summary__auth">
              <p>Buyurtmani tasdiqlash uchun tizimga kiring yoki hisob yarating.</p>
              <a class="btn btn--primary btn--block" href="/login?next=/cart">Kirish</a>
              <a class="btn btn--outline btn--block" href="/register?next=/cart">Ro‘yxatdan o‘tish</a>
            </div>
          <?php endif; ?>
        </aside>
      </div>
    <?php endif; ?>
  </div>
</section>
