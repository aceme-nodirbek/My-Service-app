<?php use App\Auth; $currentAdmin = Auth::user(); ?>
<div class="panel">
  <div class="panel__head">
    <h2>Foydalanuvchilar <span class="panel__meta">(<?= count($users) ?>)</span></h2>
  </div>

  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Foydalanuvchi</th>
          <th>Kompaniya</th>
          <th>Buyurtmalar</th>
          <th>Summa</th>
          <th>Ro‘yxatdan o‘tgan</th>
          <th>Rol</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $listedUser): ?>
          <?php $isSelf = (int) $listedUser['id'] === (int) $currentAdmin['id']; ?>
          <tr>
            <td>
              <strong><?= e($listedUser['name']) ?></strong>
              <span class="table__sub"><?= e($listedUser['email']) ?></span>
            </td>
            <td><?= e($listedUser['company'] ?: '—') ?></td>
            <td class="num"><?= (int) $listedUser['order_count'] ?></td>
            <td class="num"><?= e(money((int) $listedUser['total'])) ?></td>
            <td><?= e(date_uz($listedUser['created_at'])) ?></td>
            <td>
              <?php if ($isSelf): ?>
                <span class="badge badge--new">admin (siz)</span>
              <?php else: ?>
                <form method="post" action="/admin/users/<?= (int) $listedUser['id'] ?>/role" class="role-form">
                  <?= csrf_field() ?>
                  <label class="sr-only" for="role-<?= (int) $listedUser['id'] ?>">Rol</label>
                  <select class="input input--sm" id="role-<?= (int) $listedUser['id'] ?>" name="role">
                    <option value="customer"<?= $listedUser['role'] === 'customer' ? ' selected' : '' ?>>customer</option>
                    <option value="admin"<?= $listedUser['role'] === 'admin' ? ' selected' : '' ?>>admin</option>
                  </select>
                  <button class="btn btn--outline btn--sm" type="submit">Saqlash</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
