<?php
use App\Auth;
use App\Database;

$adminCurrent = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$adminUser = Auth::user();
$unreadMessages = 0;
try {
    $unreadMessages = (int) Database::pdo()->query('SELECT COUNT(*) FROM messages WHERE is_handled = 0')->fetchColumn();
} catch (Throwable) {
}
$isAdminActive = static function (string $path) use ($adminCurrent): bool {
    if ($path === '/admin') {
        return $adminCurrent === '/admin';
    }

    return $adminCurrent === $path || str_starts_with($adminCurrent, $path . '/');
};
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <title><?= e($title) ?> — QALQON admin</title>
  <meta name="robots" content="noindex, nofollow">
  <?= view('partials/head', ['description' => 'QALQON boshqaruv paneli']) ?>
</head>
<body class="admin-body">
  <?= view('partials/icons') ?>
  <div class="admin-shell">
    <aside class="admin-side">
      <a class="brand" href="/admin">
        <svg class="brand__mark" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M12 2.5 20 5.5v6.1c0 5-3.4 8.7-8 10.9-4.6-2.2-8-5.9-8-10.9V5.5l8-3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
          <path d="m8.4 12.1 2.5 2.5 4.7-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span>QALQON<span class="brand__dot">.</span></span>
        <span class="brand__tag">admin</span>
      </a>

      <nav class="admin-nav" aria-label="Admin menyusi">
        <a href="/admin"<?= $isAdminActive('/admin') ? ' aria-current="page"' : '' ?>>Boshqaruv paneli</a>
        <a href="/admin/orders"<?= $isAdminActive('/admin/orders') ? ' aria-current="page"' : '' ?>>Buyurtmalar</a>
        <a href="/admin/services"<?= $isAdminActive('/admin/services') ? ' aria-current="page"' : '' ?>>Xizmatlar</a>
        <a href="/admin/users"<?= $isAdminActive('/admin/users') ? ' aria-current="page"' : '' ?>>Foydalanuvchilar</a>
        <a href="/admin/messages"<?= $isAdminActive('/admin/messages') ? ' aria-current="page"' : '' ?>>
          <span>Xabarlar</span>
          <?php if ($unreadMessages > 0): ?><span class="count"><?= $unreadMessages ?></span><?php endif; ?>
        </a>
      </nav>

      <div class="admin-side__foot">
        <a href="/">Saytni ochish</a>
        <form method="post" action="/logout">
          <?= csrf_field() ?>
          <button class="admin-link-btn" type="submit">Chiqish</button>
        </form>
      </div>
    </aside>

    <div class="admin-main">
      <header class="admin-top">
        <h1><?= e($pageTitle ?? $title ?? 'Admin') ?></h1>
        <div class="admin-top__user">
          <span><?= e($adminUser['name'] ?? '') ?></span>
          <span class="admin-top__role">admin</span>
        </div>
      </header>
      <main class="admin-content" id="main">
        <?= view('partials/flashes') ?>
        <?= $content ?>
      </main>
    </div>
  </div>
  <script src="<?= asset('js/app.js') ?>" defer></script>
</body>
</html>
