<div class="auth-head">
  <span class="eyebrow">Ro‘yxatdan o‘tish</span>
  <h1 class="h2">Hisob yarating</h1>
  <p class="auth-sub">Bir daqiqada ro‘yxatdan o‘ting va xizmatlarni onlayn buyurtma qiling.</p>
</div>

<form class="form" method="post" action="/register">
  <?= csrf_field() ?>
  <input type="hidden" name="next" value="<?= e($next) ?>">

  <div class="field">
    <label for="reg-name">Ism va familiya</label>
    <input class="input<?= has_error('name') ? ' input--error' : '' ?>" id="reg-name" name="name" type="text" autocomplete="name" required maxlength="100" value="<?= e(old('name')) ?>"<?= has_error('name') ? ' aria-invalid="true" aria-describedby="reg-name-error"' : '' ?>>
    <?php if ($err = form_error('name')): ?><p class="field__error" id="reg-name-error"><?= e($err) ?></p><?php endif; ?>
  </div>

  <div class="field">
    <label for="reg-email">Email</label>
    <input class="input<?= has_error('email') ? ' input--error' : '' ?>" id="reg-email" name="email" type="email" autocomplete="email" required maxlength="190" value="<?= e(old('email')) ?>"<?= has_error('email') ? ' aria-invalid="true" aria-describedby="reg-email-error"' : '' ?>>
    <?php if ($err = form_error('email')): ?><p class="field__error" id="reg-email-error"><?= e($err) ?></p><?php endif; ?>
  </div>

  <div class="field">
    <label for="reg-company">Kompaniya <span class="label-note">(ixtiyoriy)</span></label>
    <input class="input<?= has_error('company') ? ' input--error' : '' ?>" id="reg-company" name="company" type="text" autocomplete="organization" maxlength="120" value="<?= e(old('company')) ?>"<?= has_error('company') ? ' aria-invalid="true" aria-describedby="reg-company-error"' : '' ?>>
    <?php if ($err = form_error('company')): ?><p class="field__error" id="reg-company-error"><?= e($err) ?></p><?php endif; ?>
  </div>

  <div class="form-row">
    <div class="field">
      <label for="reg-password">Parol</label>
      <input class="input<?= has_error('password') ? ' input--error' : '' ?>" id="reg-password" name="password" type="password" autocomplete="new-password" required minlength="8"<?= has_error('password') ? ' aria-invalid="true" aria-describedby="reg-password-error"' : ' aria-describedby="reg-password-hint"' ?>>
      <?php if ($err = form_error('password')): ?>
        <p class="field__error" id="reg-password-error"><?= e($err) ?></p>
      <?php else: ?>
        <p class="field__hint" id="reg-password-hint">Kamida 8 belgi.</p>
      <?php endif; ?>
    </div>

    <div class="field">
      <label for="reg-password-confirm">Parolni tasdiqlang</label>
      <input class="input<?= has_error('password_confirmation') ? ' input--error' : '' ?>" id="reg-password-confirm" name="password_confirmation" type="password" autocomplete="new-password" required<?= has_error('password_confirmation') ? ' aria-invalid="true" aria-describedby="reg-password-confirm-error"' : '' ?>>
      <?php if ($err = form_error('password_confirmation')): ?><p class="field__error" id="reg-password-confirm-error"><?= e($err) ?></p><?php endif; ?>
    </div>
  </div>

  <button class="btn btn--primary btn--block" type="submit">Hisob yaratish</button>
</form>

<p class="auth-alt">Hisobingiz bormi? <a href="/login<?= $next !== '/account' ? '?next=' . urlencode($next) : '' ?>">Kirish</a></p>
