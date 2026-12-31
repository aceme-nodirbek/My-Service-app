<?php
use App\Database;

$footerCategories = [];
try {
    $footerCategories = Database::pdo()->query('SELECT slug, name FROM categories ORDER BY position, id')->fetchAll();
} catch (Throwable) {
}
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a class="brand" href="/" aria-label="QALQON — bosh sahifa">
          <svg class="brand__mark" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 2.5 20 5.5v6.1c0 5-3.4 8.7-8 10.9-4.6-2.2-8-5.9-8-10.9V5.5l8-3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
            <path d="m8.4 12.1 2.5 2.5 4.7-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span>QALQON<span class="brand__dot">.</span></span>
        </a>
        <p class="footer-brand__text">Kiberxavfsizlik, bulut, DevOps va tarmoq yo‘nalishlarida tayyor xizmatlar. Siz tanlaysiz — qolganini biz bajaramiz.</p>
      </div>

      <div class="footer-col">
        <h4>Yo‘nalishlar</h4>
        <ul>
          <?php foreach ($footerCategories as $category): ?>
            <li><a href="/services?category=<?= e($category['slug']) ?>"><?= e($category['name']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Kompaniya</h4>
        <ul>
          <li><a href="/services">Xizmatlar katalogi</a></li>
          <li><a href="/#jarayon">Ish jarayoni</a></li>
          <li><a href="/contact">Aloqa</a></li>
          <li><a href="/account">Shaxsiy kabinet</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Aloqa</h4>
        <ul>
          <li><a href="mailto:<?= e(APP_EMAIL) ?>"><?= e(APP_EMAIL) ?></a></li>
          <li><a href="tel:+998712000000"><?= e(APP_PHONE) ?></a></li>
          <li><span><?= e(APP_ADDRESS) ?></span></li>
          <li><span>Dush–Shan, 09:00–19:00</span></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <span>© <?= date('Y') ?> QALQON MChJ. Barcha huquqlar himoyalangan.</span>
      <span>Onlayn buyurtma · To‘lov shartnoma asosida</span>
    </div>
  </div>
</footer>
