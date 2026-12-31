<div class="panel">
  <div class="panel__head">
    <h2>Xizmatlar <span class="panel__meta">(<?= count($services) ?>)</span></h2>
    <a class="btn btn--primary btn--sm" href="/admin/services/new">Yangi xizmat</a>
  </div>

  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Xizmat</th>
          <th>Yo‘nalish</th>
          <th>Narx</th>
          <th>Holat</th>
          <th>Amallar</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($services as $service): ?>
          <tr>
            <td>
              <strong><?= e($service['name']) ?></strong>
              <span class="table__sub">/services/<?= e($service['slug']) ?></span>
            </td>
            <td><?= e($service['category_name']) ?></td>
            <td class="num">
              <?= e(money((int) $service['price'])) ?>
              <span class="table__sub"><?= e(billing_label($service['billing'])) ?></span>
            </td>
            <td>
              <span class="badge badge--<?= (int) $service['is_active'] === 1 ? 'active' : 'completed' ?>"><?= (int) $service['is_active'] === 1 ? 'Faol' : 'Yashirilgan' ?></span>
              <?php if ((int) $service['is_featured'] === 1): ?>
                <span class="badge badge--new">Tanlangan</span>
              <?php endif; ?>
            </td>
            <td>
              <div class="table__actions">
                <a class="btn btn--outline btn--sm" href="/admin/services/<?= (int) $service['id'] ?>/edit">Tahrirlash</a>
                <form method="post" action="/admin/services/<?= (int) $service['id'] ?>/toggle">
                  <?= csrf_field() ?>
                  <button class="btn btn--outline btn--sm" type="submit"><?= (int) $service['is_active'] === 1 ? 'Yashirish' : 'Faollashtirish' ?></button>
                </form>
                <form method="post" action="/admin/services/<?= (int) $service['id'] ?>/delete" data-confirm="«<?= e($service['name']) ?>» xizmatini o‘chirishni tasdiqlaysizmi?">
                  <?= csrf_field() ?>
                  <button class="btn btn--danger btn--sm" type="submit">O‘chirish</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
