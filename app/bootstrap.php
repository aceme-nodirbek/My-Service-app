<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('STORAGE_PATH', BASE_PATH . '/storage');

define('APP_NAME', 'QALQON');
define('APP_TAGLINE', 'Kiberxavfsizlik va infratuzilma xizmatlari');
define('APP_DESCRIPTION', 'QALQON — kiberxavfsizlik, bulut infratuzilmasi, DevOps, tarmoq va komplayens bo‘yicha tayyor xizmatlar platformasi. Xizmatni tanlang, onlayn buyurtma bering, menejer ikki soat ichida bog‘lanadi.');
define('APP_EMAIL', 'hello@qalqon.uz');
define('APP_PHONE', '+998 71 200 00 00');
define('APP_ADDRESS', 'Toshkent, Amir Temur shoh ko‘chasi, 107B');

foreach ([STORAGE_PATH, STORAGE_PATH . '/sessions', STORAGE_PATH . '/logs'] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

error_reporting(E_ALL);
ini_set('log_errors', '1');
ini_set('error_log', STORAGE_PATH . '/logs/php-error.log');
ini_set('display_errors', getenv('APP_DEBUG') === '1' ? '1' : '0');

spl_autoload_register(static function (string $class): void {
    if (!str_starts_with($class, 'App\\')) {
        return;
    }
    $file = APP_PATH . '/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require APP_PATH . '/helpers.php';

set_exception_handler(static function (Throwable $e): void {
    error_log(sprintf('[unhandled] %s in %s:%d', $e->getMessage(), $e->getFile(), $e->getLine()));
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=utf-8');
    }
    if (getenv('APP_DEBUG') === '1') {
        echo '<pre>' . htmlspecialchars((string) $e, ENT_QUOTES, 'UTF-8') . '</pre>';
        return;
    }
    require APP_PATH . '/views/errors/500.php';
});

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; script-src 'self'; form-action 'self'; base-uri 'self'");
}

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.save_path', STORAGE_PATH . '/sessions');
session_name('qalqon_session');

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();
