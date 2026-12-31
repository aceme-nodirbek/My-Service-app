<section class="page-head page-head--compact">
  <div class="container">
    <nav class="breadcrumb" aria-label="Joylashuv">
      <a href="/">Bosh sahifa</a>
      <span aria-hidden="true">/</span>
      <span>Aloqa</span>
    </nav>
    <h1 class="h1 page-head__title">Biz bilan bog‘laning</h1>
    <p class="lead">Savolingiz, loyihangiz yoki bepul maslahat uchun yozing — ish kunlari ikki soat ichida javob beramiz.</p>
  </div>
</section>

<section class="section section--flush-top">
  <div class="container contact-layout">
    <div class="panel">
      <div class="panel__head">
        <h2>Xabar yuborish</h2>
      </div>
      <div class="panel__body">
        <form method="post" action="/contact" class="form form-grid">
          <?= csrf_field() ?>

          <div class="field">
            <label for="contact-name">Ism</label>
            <input class="input<?= has_error('name') ? ' input--error' : '' ?>" id="contact-name" name="name" type="text" autocomplete="name" required maxlength="100" value="<?= e(old('name')) ?>"<?= has_error('name') ? ' aria-invalid="true"' : '' ?>>
            <?php if ($err = form_error('name')): ?><p class="field__error"><?= e($err) ?></p><?php endif; ?>
          </div>

          <div class="field">
            <label for="contact-email">Email</label>
            <input class="input<?= has_error('email') ? ' input--error' : '' ?>" id="contact-email" name="email" type="email" autocomplete="email" required maxlength="190" value="<?= e(old('email')) ?>"<?= has_error('email') ? ' aria-invalid="true"' : '' ?>>
            <?php if ($err = form_error('email')): ?><p class="field__error"><?= e($err) ?></p><?php endif; ?>
          </div>

          <div class="field">
            <label for="contact-phone">Telefon <span class="label-note">(ixtiyoriy)</span></label>
            <input class="input<?= has_error('phone') ? ' input--error' : '' ?>" id="contact-phone" name="phone" type="tel" autocomplete="tel" maxlength="40" value="<?= e(old('phone')) ?>">
            <?php if ($err = form_error('phone')): ?><p class="field__error"><?= e($err) ?></p><?php endif; ?>
          </div>

          <div class="field">
            <label for="contact-company">Kompaniya <span class="label-note">(ixtiyoriy)</span></label>
            <input class="input<?= has_error('company') ? ' input--error' : '' ?>" id="contact-company" name="company" type="text" autocomplete="organization" maxlength="120" value="<?= e(old('company')) ?>">
            <?php if ($err = form_error('company')): ?><p class="field__error"><?= e($err) ?></p><?php endif; ?>
          </div>

          <div class="field field--full">
            <label for="contact-body">Xabar</label>
            <textarea class="input<?= has_error('body') ? ' input--error' : '' ?>" id="contact-body" name="body" rows="6" required minlength="10" maxlength="3000" placeholder="Muammo yoki loyihangiz haqida qisqacha yozing"><?= e(old('body')) ?></textarea>
            <?php if ($err = form_error('body')): ?><p class="field__error"><?= e($err) ?></p><?php endif; ?>
          </div>

          <div class="field field--full">
            <button class="btn btn--primary" type="submit">Xabar yuborish</button>
          </div>
        </form>
      </div>
    </div>

    <aside class="contact-info">
      <h2 class="panel__title">To‘g‘ridan-to‘g‘ri aloqa</h2>
      <dl class="contact-list">
        <div><dt>Email</dt><dd><a href="mailto:<?= e(APP_EMAIL) ?>"><?= e(APP_EMAIL) ?></a></dd></div>
        <div><dt>Telefon</dt><dd><a href="tel:+998712000000"><?= e(APP_PHONE) ?></a></dd></div>
        <div><dt>Manzil</dt><dd><?= e(APP_ADDRESS) ?></dd></div>
        <div><dt>Ish vaqti</dt><dd>Dushanba–Shanba, 09:00–19:00</dd></div>
      </dl>
      <p class="panel__text">Shoshilinch xavfsizlik hodisasi bo‘lsa, mavjud shartnoma bo‘yicha SOC navbatchisiga qo‘ng‘iroq qiling.</p>
    </aside>
  </div>
</section>
