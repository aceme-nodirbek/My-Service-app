<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = '/'): string
{
    return '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return '/assets/' . ltrim($path, '/');
}

function money(int|float $amount): string
{
    return number_format((float) $amount, 0, ',', ' ') . ' so‘m';
}

function billing_label(string $billing): string
{
    return $billing === 'once' ? 'bir martalik' : 'oyiga';
}

function service_features(array $service): array
{
    $decoded = json_decode((string) ($service['features'] ?? '[]'), true);

    return is_array($decoded) ? array_values(array_filter($decoded, 'is_string')) : [];
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['_token'] ?? '';
    if (!is_string($token) || $token === '' || !hash_equals(csrf_token(), $token)) {
        abort_http(419);
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['_flashes'][] = ['type' => $type, 'message' => $message];
}

function flashes(): array
{
    $items = $_SESSION['_flashes'] ?? [];
    unset($_SESSION['_flashes']);

    return is_array($items) ? $items : [];
}

function keep_old(array $input, array $errors = []): void
{
    $_SESSION['_old'] = $input;
    $_SESSION['_errors'] = $errors;
}

function old(string $key, string $default = ''): string
{
    $value = $_SESSION['_old'][$key] ?? $default;

    return is_scalar($value) ? (string) $value : $default;
}

function form_error(string $key): string
{
    return (string) ($_SESSION['_errors'][$key] ?? '');
}

function has_error(string $key): bool
{
    return isset($_SESSION['_errors'][$key]);
}

function clear_old(): void
{
    unset($_SESSION['_old'], $_SESSION['_errors']);
}

function view(string $name, array $data = []): string
{
    $file = APP_PATH . '/views/' . $name . '.php';
    if (!is_file($file)) {
        throw new RuntimeException('View topilmadi: ' . $name);
    }

    extract($data, EXTR_SKIP);
    ob_start();
    require $file;
    $html = ob_get_clean();

    return is_string($html) ? $html : '';
}

function render(string $viewName, array $data = [], string $layout = 'layouts/app'): never
{
    $data['title'] = $data['title'] ?? APP_NAME;
    $data['description'] = $data['description'] ?? APP_DESCRIPTION;

    $content = view($viewName, $data);
    echo view($layout, array_merge($data, ['content' => $content]));
    clear_old();
    exit;
}

function redirect(string $to): never
{
    header('Location: ' . $to, true, 302);
    exit;
}

function safe_next(?string $candidate, string $fallback = '/account'): string
{
    if (!is_string($candidate) || $candidate === '' || $candidate[0] !== '/') {
        return $fallback;
    }
    if (str_starts_with($candidate, '//') || str_contains($candidate, '\\') || preg_match('/[\r\n]/', $candidate)) {
        return $fallback;
    }

    return $candidate;
}

function abort_http(int $code): never
{
    http_response_code($code);

    $pages = [
        403 => ['Ruxsat yo‘q', 'Bu sahifaga kirish huquqingiz yo‘q. Agar bu xatolik deb hisoblasangiz, administratorga murojaat qiling.'],
        404 => ['Sahifa topilmadi', 'Siz izlagan sahifa mavjud emas yoki boshqa manzilga ko‘chirilgan.'],
        405 => ['Usul qo‘llab-quvvatlanmaydi', 'Bu manzil uchun so‘rov usuli mos emas.'],
        419 => ['Sessiya eskirgan', 'Sahifa juda uzoq ochiq turgan bo‘lishi mumkin. Orqaga qaytib, amalni qaytadan bajaring.'],
    ];
    [$title, $message] = $pages[$code] ?? ['Xatolik', 'Kutilmagan xatolik yuz berdi.'];

    echo view('layouts/app', [
        'title' => $title,
        'description' => APP_DESCRIPTION,
        'content' => view('pages/error', ['code' => $code, 'title' => $title, 'message' => $message]),
    ]);
    exit;
}

function order_statuses(): array
{
    return [
        'new' => 'Yangi',
        'reviewing' => 'Ko‘rib chiqilmoqda',
        'active' => 'Faol',
        'completed' => 'Yakunlangan',
        'cancelled' => 'Bekor qilingan',
    ];
}

function status_label(string $status): string
{
    return order_statuses()[$status] ?? $status;
}

function status_tone(string $status): string
{
    return array_key_exists($status, order_statuses()) ? $status : 'completed';
}

function status_description(string $status): string
{
    return [
        'new' => 'Buyurtma qabul qilindi. Mas’ul menejer ikki soat ichida bog‘lanadi va ish rejasini kelishadi.',
        'reviewing' => 'Mutaxassis jamoasi ehtiyojlaringizni o‘rganmoqda va taklif hamda ish rejasini tayyorlamoqda.',
        'active' => 'Xizmat ishga tushdi va shartnoma shartlariga muvofiq ko‘rsatilmoqda.',
        'completed' => 'Xizmat to‘liq yakunlandi. Hisobot bilan tanishing yoki yangi buyurtma bering.',
        'cancelled' => 'Buyurtma bekor qilindi. Savollar bo‘lsa, biz bilan bog‘laning — menejer tushuntirish beradi.',
    ][$status] ?? '';
}

function order_number(int $id): string
{
    return 'QL-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT);
}

function date_uz(?string $datetime): string
{
    if (!$datetime) {
        return '—';
    }
    try {
        $date = new DateTimeImmutable($datetime);
    } catch (Exception) {
        return '—';
    }
    $months = [1 => 'yanvar', 'fevral', 'mart', 'aprel', 'may', 'iyun', 'iyul', 'avgust', 'sentabr', 'oktabr', 'noyabr', 'dekabr'];

    return $date->format('j') . ' ' . $months[(int) $date->format('n')] . ' ' . $date->format('Y') . ', ' . $date->format('H:i');
}

function slugify(string $text): string
{
    $text = mb_strtolower(trim($text));

    $cyrillic = [
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'yo', 'ж' => 'j',
        'з' => 'z', 'и' => 'i', 'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o',
        'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f', 'х' => 'x', 'ц' => 'ts',
        'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sh', 'ъ' => '', 'ы' => 'i', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
        'ў' => 'o', 'қ' => 'q', 'ғ' => 'g', 'ҳ' => 'h',
    ];
    $text = strtr($text, $cyrillic);
    $text = str_replace(['o‘', 'oʻ', "o'", 'o`', 'g‘', 'gʻ', "g'", 'g`', '‘', '’', "'"], ['o', 'o', 'o', 'o', 'g', 'g', 'g', 'g', '', '', ''], $text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    $text = trim($text, '-');

    return $text !== '' ? substr($text, 0, 70) : 'xizmat';
}

function unique_slug(PDO $pdo, string $table, string $base, ?int $ignoreId = null): string
{
    if (!in_array($table, ['services', 'categories'], true)) {
        throw new InvalidArgumentException('Slug jadvali qo‘llab-quvvatlanmaydi.');
    }
    $slug = $base;
    $i = 2;
    while (true) {
        $sql = "SELECT COUNT(*) FROM {$table} WHERE slug = ?";
        $params = [$slug];
        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        if ((int) $stmt->fetchColumn() === 0) {
            return $slug;
        }
        $slug = substr($base, 0, 64) . '-' . $i;
        $i++;
    }
}
