<?php
$timeline = ['new' => 'Qabul qilindi', 'reviewing' => 'Ko‘rib chiqilmoqda', 'active' => 'Faol', 'completed' => 'Yakunlangan'];
$timelineKeys = array_keys($timeline);
$currentIndex = array_search($order['status'], $timelineKeys, true);
$isCancelled = $order['status'] === 'cancelled';
?>
<section class="page-head page-head--compact">
  <div class="container">
    <nav class="breadcrumb" aria-label="Joylashuv">
      <a href="/">Bosh sahifa</a>
      <span aria-hidden="true">/</span>
      <a href="/account">Kabinet</a>
      <span aria-hidden="true">/</span>
      <span><?= e(order_number((int) $order['id'])) ?></span>
    </nav>
    <div class="page-head__row">
      <h1 class="h1 page-head__title">Buyurtma <?= e(order_number((int) $order['id'])) ?></h1>
      <span class="badge badge--on-dark badge--<?= e(status_tone($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span>
    </div>
    <p class="lead">Yuborilgan vaqt: <?= e(date_uz($order['created_at'])) ?></p>
  </div>
</section>

<section class="section section--flush-top">
  <div class="container order-layout">
    <div class="order-main">
      <?php if ($isCancelled): ?>
        <div class="notice notice--danger">
          <strong>Buyurtma bekor qilingan.</strong>
          <span><?= e(status_description($order['status'])) ?></span>
        </div>
      <?php else: ?>
        <ol class="timeline" aria-label="Buyurtma holati">
          <?php foreach ($timeline as $key => $label): ?>
            <?php
            $position = array_search($key, $timelineKeys, true);
            $stateClass = $position < $currentIndex ? 'is-done' : ($position === $currentIndex ? 'is-current' : '');
            ?>
            <li class="timeline__step <?= $stateClass ?>"<?= $position === $currentIndex ? ' aria-current="step"' : '' ?>>
              <span class="timeline__num"><?= str_pad((string) ($position + 1), 2, '0', STR_PAD_LEFT) ?></span>
              <span><?= e($label) ?></span>
            </li>
          <?php endforeach; ?>
        </ol>
        <p class="timeline__note"><?= e(status_description($order['status'])) ?></p>
      <?php endif; ?>

      <div class="panel">
        <div class="panel__head">
          <h2>Xizmatlar</h2>
          <span class="panel__meta"><?= count($items) ?> ta pozitsiya</span>
        </div>
        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th>Xizmat</th>
                <th>To‘lov turi</th>
                <th>Miqdor</th>
                <th>Narx</th>
                <th>Summa</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $item): ?>
                <tr>
                  <td><strong><?= e($item['name']) ?></strong></td>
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

      <?php if (!empty($order['note'])): ?>
        <div class="panel">
          <div class="panel__head"><h2>Izoh</h2></div>
          <div class="panel__body">
            <p class="order-note"><?= nl2br(e($order['note'])) ?></p>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <aside class="order-side">
      <div class="panel">
        <div class="panel__body">
          <h2 class="panel__title">Yordam kerakmi?</h2>
          <p class="panel__text">Buyurtma bo‘yicha savollaringizni menejerga yuboring — buyurtma raqamini ko‘rsating.</p>
          <a class="btn btn--primary btn--block" href="/contact">Menejerga yozish</a>
          <a class="btn btn--outline btn--block" href="/account">Kabinetga qaytish</a>
        </div>
      </div>
      <div class="panel">
        <div class="panel__body">
          <h2 class="panel__title">To‘lov haqida</h2>
          <p class="panel__text">To‘lov shartnoma imzolangandan so‘ng, bank o‘tkazmasi orqali amalga oshiriladi. Onlayn karta ma’lumotlari so‘ralmaydi.</p>
        </div>
      </div>
    </aside>
  </div>
</section>
