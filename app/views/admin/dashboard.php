<?php if ($defaultPassword): ?>
  <div class="notice notice--warning">
    <strong>Standart admin paroli o‘zgartirilmagan.</strong>
    <span>Xavfsizlik uchun <a href="/account">kabinetda parolni yangilang</a>.</span>
  </div>
<?php endif; ?>

<div class="stat-grid">
  <div class="stat stat--accent">
    <span class="stat__label">Shartnomalar summasi</span>
    <span class="stat__value stat__value--money"><?= e(money((int) $stats['revenue'])) ?></span>
    <span class="stat__hint">Faol va yakunlangan buyurtmalar</span>
  </div>
  <div class="stat">
    <span class="stat__label">Buyurtmalar</span>
    <span class="stat__value"><?= (int) $stats['orders'] ?></span>
    <span class="stat__hint"><?= (int) $stats['orders_new'] ?> tasi yangi</span>
  </div>
  <div class="stat">
    <span class="stat__label">Foydalanuvchilar</span>
    <span class="stat__value"><?= (int) $stats['users'] ?></span>
    <span class="stat__hint">Ro‘yxatdan o‘tgan hisoblar</span>
  </div>
  <div class="stat">
    <span class="stat__label">Faol xizmatlar</span>
    <span class="stat__value"><?= (int) $stats['services_active'] ?> <small>/ <?= (int) $stats['services'] ?></small></span>
    <span class="stat__hint"><?= (int) $stats['messages_new'] ?> ta yangi xabar</span>
  </div>
</div>

<div class="admin-grid-2">
  <div class="panel">
    <div class="panel__head">
      <h2>So‘nggi buyurtmalar</h2>
      <a class="link-arrow" href="/admin/orders">Barchasi <svg aria-hidden="true"><use href="#i-arrow"></use></svg></a>
    </div>
    <?php if ($recentOrders !== []): ?>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Buyurtma</th>
              <th>Mijoz</th>
              <th>Summa</th>
              <th>Holat</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentOrders as $order): ?>
              <tr>
                <td>
                  <a class="table__link" href="/admin/orders/<?= (int) $order['id'] ?>"><?= e(order_number((int) $order['id'])) ?></a>
                  <span class="table__sub"><?= e(date_uz($order['created_at'])) ?></span>
                </td>
                <td>
                  <?= e($order['user_name']) ?>
                  <span class="table__sub"><?= e($order['user_email']) ?></span>
                </td>
                <td class="num"><?= e(money((int) $order['total'])) ?></td>
                <td><span class="badge badge--<?= e(status_tone($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="empty empty--flat">
        <p>Hali buyurtmalar yo‘q. Mijozlar buyurtma bergach, ular shu yerda ko‘rinadi.</p>
      </div>
    <?php endif; ?>
  </div>

  <div class="panel">
    <div class="panel__head">
      <h2>Yangi foydalanuvchilar</h2>
      <a class="link-arrow" href="/admin/users">Barchasi <svg aria-hidden="true"><use href="#i-arrow"></use></svg></a>
    </div>
    <ul class="user-list">
      <?php foreach ($recentUsers as $recentUser): ?>
        <li>
          <div>
            <strong><?= e($recentUser['name']) ?></strong>
            <span class="table__sub"><?= e($recentUser['email']) ?></span>
          </div>
          <div class="user-list__meta">
            <span><?= (int) $recentUser['order_count'] ?> buyurtma</span>
            <span class="badge badge--<?= $recentUser['role'] === 'admin' ? 'new' : 'completed' ?>"><?= e($recentUser['role']) ?></span>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>
