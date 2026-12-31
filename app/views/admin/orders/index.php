<div class="catalog-tools">
  <nav class="chips" aria-label="Holat bo‘yicha filtr">
    <a class="chip" href="/admin/orders"<?= $status === '' ? ' aria-current="true"' : '' ?>>Barchasi <b><?= (int) $totalAll ?></b></a>
    <?php foreach ($statuses as $key => $label): ?>
      <a class="chip" href="/admin/orders?status=<?= e($key) ?>"<?= $status === $key ? ' aria-current="true"' : '' ?>><?= e($label) ?> <b><?= (int) $counts[$key] ?></b></a>
    <?php endforeach; ?>
  </nav>
</div>

<div class="panel">
  <div class="panel__head">
    <h2>Buyurtmalar <span class="panel__meta">(<?= count($orders) ?>)</span></h2>
  </div>

  <?php if ($orders !== []): ?>
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Buyurtma</th>
            <th>Mijoz</th>
            <th>Pozitsiya</th>
            <th>Summa</th>
            <th>Holat</th>
            <th>Sana</th>
            <th><span class="sr-only">Havola</span></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $order): ?>
            <tr>
              <td class="num"><a class="table__link" href="/admin/orders/<?= (int) $order['id'] ?>"><?= e(order_number((int) $order['id'])) ?></a></td>
              <td>
                <?= e($order['user_name']) ?>
                <span class="table__sub"><?= e($order['user_email']) ?></span>
              </td>
              <td><?= (int) $order['item_count'] ?> ta</td>
              <td class="num"><?= e(money((int) $order['total'])) ?></td>
              <td><span class="badge badge--<?= e(status_tone($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span></td>
              <td><?= e(date_uz($order['created_at'])) ?></td>
              <td><a class="link-arrow" href="/admin/orders/<?= (int) $order['id'] ?>">Ko‘rish</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="empty empty--flat">
      <h3>Buyurtmalar topilmadi</h3>
      <p>Tanlangan holat bo‘yicha buyurtmalar mavjud emas.</p>
      <a class="btn btn--dark" href="/admin/orders">Barcha buyurtmalar</a>
    </div>
  <?php endif; ?>
</div>
