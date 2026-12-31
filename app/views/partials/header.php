<?php
use App\Auth;
use App\Cart;

$current = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$navUser = Auth::user();
$cartCount = Cart::count();
$isActive = static fn (string $path): bool => $current === $path || str_starts_with($current, $path . '/');
$loginUrl = '/login' . ($current === '/cart' ? '?next=/cart' : '');
?>
<header class="site-header" id="site-header">
  <div class="container site-header__inner">
    <a class="brand" href="/" aria-label="QALQON — bosh sahifa">
      <svg class="brand__mark" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <path d="M12 2.5 20 5.5v6.1c0 5-3.4 8.7-8 10.9-4.6-2.2-8-5.9-8-10.9V5.5l8-3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
        <path d="m8.4 12.1 2.5 2.5 4.7-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span>QALQON<span class="brand__dot">.</span></span>
    </a>

    <nav class="site-nav" id="site-nav" aria-label="Asosiy menyu">
      <div class="site-nav__links">
        <a href="/services"<?= $isActive('/services') ? ' aria-current="page"' : '' ?>>Xizmatlar</a>
        <a href="/#yonalishlar">Yo‘nalishlar</a>
        <a href="/#jarayon">Jarayon</a>
        <a href="/contact"<?= $isActive('/contact') ? ' aria-current="page"' : '' ?>>Aloqa</a>
      </div>
      <div class="site-nav__auth">
        <?php if ($navUser): ?>
          <a href="/account">Kabinet</a>
          <?php if ($navUser['role'] === 'admin'): ?><a href="/admin">Admin panel</a><?php endif; ?>
          <form method="post" action="/logout">
            <?= csrf_field() ?>
            <button class="nav-auth-btn" type="submit">Chiqish</button>
          </form>
        <?php else: ?>
          <a href="<?= e($loginUrl) ?>">Kirish</a>
          <a class="btn btn--primary btn--block" href="/register">Ro‘yxatdan o‘tish</a>
        <?php endif; ?>
      </div>
    </nav>

    <div class="site-actions">
      <a class="cart-link" href="/cart" aria-label="Savat: <?= $cartCount ?> ta xizmat">
        <svg aria-hidden="true"><use href="#i-cart"></use></svg>
        <span class="cart-link__label">Savat</span>
        <?php if ($cartCount > 0): ?><span class="cart-count"><?= $cartCount ?></span><?php endif; ?>
      </a>

      <div class="site-actions__auth">
        <?php if ($navUser): ?>
          <?php if ($navUser['role'] === 'admin'): ?>
            <a class="site-actions__link site-actions__link--admin" href="/admin">Admin</a>
          <?php endif; ?>
          <a class="site-actions__link" href="/account">Kabinet</a>
          <form method="post" action="/logout">
            <?= csrf_field() ?>
            <button class="link-btn" type="submit">Chiqish</button>
          </form>
        <?php else: ?>
          <a class="site-actions__link" href="<?= e($loginUrl) ?>">Kirish</a>
          <a class="btn btn--primary btn--sm" href="/register">Ro‘yxatdan o‘tish</a>
        <?php endif; ?>
      </div>

      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-nav-toggle>
        <span class="sr-only">Menyuni ochish</span>
        <svg class="nav-toggle__open" aria-hidden="true"><use href="#i-menu"></use></svg>
        <svg class="nav-toggle__close" aria-hidden="true"><use href="#i-close"></use></svg>
      </button>
    </div>
  </div>
</header>
