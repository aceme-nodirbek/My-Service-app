<div class="panel">
  <div class="panel__head">
    <h2>Kelgan xabarlar <span class="panel__meta">(<?= count($messages) ?>)</span></h2>
  </div>

  <?php if ($messages === []): ?>
    <div class="empty empty--flat">
      <h3>Xabarlar yo‘q</h3>
      <p>Saytning “Aloqa” sahifasi orqali kelgan murojaatlar shu yerda ko‘rinadi.</p>
    </div>
  <?php else: ?>
    <ul class="message-list">
      <?php foreach ($messages as $message): ?>
        <li class="message-item<?= (int) $message['is_handled'] === 1 ? ' is-handled' : '' ?>">
          <div class="message-item__head">
            <div>
              <strong><?= e($message['name']) ?></strong>
              <span class="table__sub"><?= e($message['email']) ?><?= $message['phone'] ? ' · ' . e($message['phone']) : '' ?><?= $message['company'] ? ' · ' . e($message['company']) : '' ?></span>
            </div>
            <div class="message-item__meta">
              <span><?= e(date_uz($message['created_at'])) ?></span>
              <span class="badge badge--<?= (int) $message['is_handled'] === 1 ? 'completed' : 'new' ?>"><?= (int) $message['is_handled'] === 1 ? 'Ko‘rib chiqilgan' : 'Yangi' ?></span>
            </div>
          </div>
          <p class="message-item__body"><?= nl2br(e($message['body'])) ?></p>
          <div class="message-item__actions">
            <a class="btn btn--outline btn--sm" href="mailto:<?= e($message['email']) ?>">Javob yozish</a>
            <form method="post" action="/admin/messages/<?= (int) $message['id'] ?>/toggle">
              <?= csrf_field() ?>
              <button class="btn btn--outline btn--sm" type="submit"><?= (int) $message['is_handled'] === 1 ? 'Qayta ochish' : 'Ko‘rib chiqilgan deb belgilash' ?></button>
            </form>
            <form method="post" action="/admin/messages/<?= (int) $message['id'] ?>/delete" data-confirm="Xabarni butunlay o‘chirishni tasdiqlaysizmi?">
              <?= csrf_field() ?>
              <button class="btn btn--danger btn--sm" type="submit">O‘chirish</button>
            </form>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
