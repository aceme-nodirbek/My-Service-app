<?php $formError = form_error('form'); ?>
<div class="auth-head">
  <span class="eyebrow">Kirish</span>
  <h1 class="h2">Hisobingizga kiring</h1>
  <p class="auth-sub">Buyurtmalarni kuzatish va yangi xizmat buyurtma qilish uchun kiring.</p>
</div>

<?php if ($formError !== ''): ?>
  <p class="form-error" role="alert"><?= e($formError) ?></p>
<?php endif; ?>

<form class="form" method="post" action="/login">
  <?= csrf_field() ?>
  <input type="hidden" name="next" value="<?= e($next) ?>">

  <div class="field">
    <label for="login-email">Email</label>
    <input class="input<?= has_error('email') ? ' input--error' : '' ?>" id="login-email" name="email" type="email" autocomplete="email" required value="<?= e(old('email')) ?>"<?= has_error('email') ? ' aria-invalid="true" aria-describedby="login-email-error"' : '' ?>>
    <?php if ($err = form_error('email')): ?><p class="field__error" id="login-email-error"><?= e($err) ?></p><?php endif; ?>
  </div>

  <div class="field">
    <label for="login-password">Parol</label>
    <input class="input" id="login-password" name="password" type="password" autocomplete="current-password" required>
  </div>

  <button class="btn btn--primary btn--block" type="submit">Kirish</button>
</form>

<p class="auth-alt">Hisobingiz yo‘qmi? <a href="/register<?= $next !== '/account' ? '?next=' . urlencode($next) : '' ?>">Ro‘yxatdan o‘ting</a></p>
