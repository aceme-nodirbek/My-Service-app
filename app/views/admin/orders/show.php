<div class="admin-order-layout">
  <div class="admin-order-main">
    <div class="panel">
      <div class="panel__head">
        <h2>Buyurtma tarkibi</h2>
        <span class="badge badge--<?= e(status_tone($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span>
      </div>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Xizmat</th>
              <th>To‘lov turi</th>
              <th>Miqdor</th>
              <th>Birlik narxi</th>
              <th>Summa</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $item): ?>
              <tr>
                <td>
                  <strong><?= e($item['name']) ?></strong>
                  <span class="table__sub">service_id: <?= (int) $item['service_id'] ?></span>
                </td>
                <td><?= e(billing_label($item['billing'])) ?></td>
                <td class="num"><?= (int) $item['quantity'] ?></td>
                <td class="num"><?= e(money((int) $item['unit_price'])) ?></td>
                <td class="num"><?= e(money((int) $item['unit_price'] * (int) $item['quantity'])) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="panel__total">
        <span>Jami</span>
        <strong><?= e(money((int) $order['total'])) ?></strong>
      </div>
    </div>

    <div class="panel">
      <div class="panel__head"><h2>Mijoz izohi</h2></div>
      <div class="panel__body">
        <?php if (!empty($order['note'])): ?>
          <p class="order-note"><?= nl2br(e($order['note'])) ?></p>
        <?php else: ?>
          <p class="panel__text">Mijoz izoh qoldirmagan.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <aside class="admin-order-side">
    <div class="panel">
      <div class="panel__head"><h2>Holatni o‘zgartirish</h2></div>
      <div class="panel__body">
        <form method="post" action="/admin/orders/<?= (int) $order['id'] ?>/status" class="form">
          <?= csrf_field() ?>
          <div class="field">
            <label for="order-status">Buyurtma holati</label>
            <select class="input" id="order-status" name="status">
              <?php foreach ($statuses as $key => $label): ?>
                <option value="<?= e($key) ?>"<?= $order['status'] === $key ? ' selected' : '' ?>><?= e($label) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <button class="btn btn--primary btn--block" type="submit">Holatni saqlash</button>
        </form>
        <p class="panel__text">Joriy holat: <strong><?= e(status_label($order['status'])) ?></strong>. Mijoz o‘z kabinetida shu holatni ko‘radi.</p>
      </div>
    </div>

    <div class="panel">
      <div class="panel__head"><h2>Mijoz</h2></div>
      <div class="panel__body">
        <dl class="profile__list">
          <div><dt>Ism</dt><dd><?= e($order['user_name']) ?></dd></div>
          <div><dt>Email</dt><dd><a href="mailto:<?= e($order['user_email']) ?>"><?= e($order['user_email']) ?></a></dd></div>
          <div><dt>Kompaniya</dt><dd><?= e($order['user_company'] ?: 'Ko‘rsatilmagan') ?></dd></div>
          <div><dt>Telefon</dt><dd><?= e($order['user_phone'] ?: 'Ko‘rsatilmagan') ?></dd></div>
          <div><dt>Yaratilgan</dt><dd><?= e(date_uz($order['created_at'])) ?></dd></div>
          <div><dt>Yangilangan</dt><dd><?= e(date_uz($order['updated_at'])) ?></dd></div>
        </dl>
        <a class="btn btn--outline btn--block" href="/admin/orders">Buyurtmalar ro‘yxati</a>
      </div>
    </div>
  </aside>
</div>
