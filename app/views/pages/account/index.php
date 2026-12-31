<section class="page-head page-head--compact">
  <div class="container">
    <nav class="breadcrumb" aria-label="Joylashuv">
      <a href="/">Bosh sahifa</a>
      <span aria-hidden="true">/</span>
      <span>Kabinet</span>
    </nav>
    <h1 class="h1 page-head__title">Salom, <?= e($user['name']) ?></h1>
    <p class="lead">Buyurtmalaringizni kuzatib boring va hisob ma’lumotlarini yangilang.</p>
  </div>
</section>

<section class="section section--flush-top">
  <div class="container account-layout">
    <div class="account-main">
      <div class="stat-grid stat-grid--3">
        <div class="stat stat--accent">
          <span class="stat__label">Buyurtmalar</span>
          <span class="stat__value"><?= (int) $stats['orders'] ?></span>
          <span class="stat__hint">Jami yuborilgan</span>
        </div>
        <div class="stat">
          <span class="stat__label">Faol xizmatlar</span>
          <span class="stat__value"><?= (int) $stats['active'] ?></span>
          <span class="stat__hint">Hozir ko‘rsatilmoqda</span>
        </div>
        <div class="stat">
          <span class="stat__label">Jami summa</span>
          <span class="stat__value stat__value--money"><?= e(money((int) $stats['total'])) ?></span>
          <span class="stat__hint">Bekor qilinganlarsiz</span>
        </div>
      </div>

      <div class="panel">
        <div class="panel__head">
          <h2>Buyurtmalar tarixi</h2>
          <a class="link-arrow" href="/services">Yangi buyurtma <svg aria-hidden="true"><use href="#i-arrow"></use></svg></a>
        </div>

        <?php if ($orders !== []): ?>
          <div class="table-wrap">
            <table class="table">
              <thead>
                <tr>
                  <th>Buyurtma</th>
                  <th>Sana</th>
                  <th>Xizmatlar</th>
                  <th>Summa</th>
                  <th>Holat</th>
                  <th><span class="sr-only">Havola</span></th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($orders as $order): ?>
                  <tr>
                    <td class="num"><?= e(order_number((int) $order['id'])) ?></td>
                    <td><?= e(date_uz($order['created_at'])) ?></td>
                    <td><?= (int) $order['item_count'] ?> ta</td>
                    <td class="num"><?= e(money((int) $order['total'])) ?></td>
                    <td><span class="badge badge--<?= e(status_tone($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span></td>
                    <td><a class="link-arrow" href="/account/orders/<?= (int) $order['id'] ?>">Batafsil</a></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="empty empty--flat">
            <h3>Hali buyurtmalar yo‘q</h3>
            <p>Katalogdan xizmat tanlab, birinchi buyurtmani yuboring.</p>
            <a class="btn btn--primary" href="/services">Xizmatlarni ko‘rish</a>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <aside class="account-aside">
      <div class="panel">
        <div class="panel__body">
          <h2 class="panel__title">Profil</h2>
          <dl class="profile__list">
            <div><dt>Ism</dt><dd><?= e($user['name']) ?></dd></div>
            <div><dt>Email</dt><dd><?= e($user['email']) ?></dd></div>
            <div><dt>Kompaniya</dt><dd><?= e($user['company'] ?: 'Ko‘rsatilmagan') ?></dd></div>
            <div><dt>Ro‘yxatdan o‘tgan</dt><dd><?= e(date_uz($user['created_at'])) ?></dd></div>
          </dl>
        </div>
      </div>

      <div class="panel">
        <div class="panel__body">
          <h2 class="panel__title">Parolni o‘zgartirish</h2>
          <form method="post" action="/account/password" class="form">
            <?= csrf_field() ?>

            <div class="field">
              <label for="pw-current">Joriy parol</label>
              <input class="input<?= has_error('current_password') ? ' input--error' : '' ?>" id="pw-current" name="current_password" type="password" autocomplete="current-password" required>
              <?php if ($err = form_error('current_password')): ?><p class="field__error"><?= e($err) ?></p><?php endif; ?>
            </div>

            <div class="field">
              <label for="pw-new">Yangi parol</label>
              <input class="input<?= has_error('password') ? ' input--error' : '' ?>" id="pw-new" name="password" type="password" autocomplete="new-password" required minlength="8">
              <?php if ($err = form_error('password')): ?><p class="field__error"><?= e($err) ?></p><?php else: ?><p class="field__hint">Kamida 8 belgi.</p><?php endif; ?>
            </div>

            <div class="field">
              <label for="pw-confirm">Yangi parolni tasdiqlang</label>
              <input class="input<?= has_error('password_confirmation') ? ' input--error' : '' ?>" id="pw-confirm" name="password_confirmation" type="password" autocomplete="new-password" required>
              <?php if ($err = form_error('password_confirmation')): ?><p class="field__error"><?= e($err) ?></p><?php endif; ?>
            </div>

            <button class="btn btn--dark btn--block" type="submit">Parolni yangilash</button>
          </form>
        </div>
      </div>
    </aside>
  </div>
</section>
