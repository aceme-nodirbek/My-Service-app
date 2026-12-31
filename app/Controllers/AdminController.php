<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Auth;
use App\Database;
use PDO;

final class AdminController
{
    public function dashboard(): void
    {
        Auth::requireAdmin();
        $pdo = Database::pdo();

        $stats = [
            'revenue' => (int) $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status IN ('active', 'completed')")->fetchColumn(),
            'orders' => (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
            'orders_new' => (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'new'")->fetchColumn(),
            'users' => (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
            'services' => (int) $pdo->query('SELECT COUNT(*) FROM services')->fetchColumn(),
            'services_active' => (int) $pdo->query('SELECT COUNT(*) FROM services WHERE is_active = 1')->fetchColumn(),
            'messages_new' => (int) $pdo->query('SELECT COUNT(*) FROM messages WHERE is_handled = 0')->fetchColumn(),
        ];

        $recentOrders = $pdo->query(
            'SELECT o.*, u.name AS user_name, u.email AS user_email,
                    (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS item_count
             FROM orders o
             JOIN users u ON u.id = o.user_id
             ORDER BY o.id DESC
             LIMIT 6'
        )->fetchAll();

        $recentUsers = $pdo->query(
            'SELECT u.*,
                    (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS order_count
             FROM users u
             ORDER BY u.id DESC
             LIMIT 5'
        )->fetchAll();

        $defaultPassword = (string) $pdo->query("SELECT value FROM settings WHERE name = 'admin_default_password'")->fetchColumn() === '1';

        render('admin/dashboard', [
            'title' => 'Boshqaruv paneli',
            'pageTitle' => 'Boshqaruv paneli',
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'recentUsers' => $recentUsers,
            'defaultPassword' => $defaultPassword,
        ], 'layouts/admin');
    }

    public function services(): void
    {
        Auth::requireAdmin();

        $services = Database::pdo()->query(
            'SELECT s.*, c.name AS category_name
             FROM services s
             JOIN categories c ON c.id = s.category_id
             ORDER BY c.position, s.id'
        )->fetchAll();

        render('admin/services/index', [
            'title' => 'Xizmatlar',
            'pageTitle' => 'Xizmatlar',
            'services' => $services,
        ], 'layouts/admin');
    }

    public function createService(): void
    {
        Auth::requireAdmin();

        render('admin/services/form', [
            'title' => 'Yangi xizmat',
            'pageTitle' => 'Yangi xizmat',
            'service' => null,
            'categories' => $this->categories(),
            'action' => '/admin/services',
        ], 'layouts/admin');
    }

    public function editService(string $id): void
    {
        Auth::requireAdmin();
        $pdo = Database::pdo();

        $stmt = $pdo->prepare('SELECT * FROM services WHERE id = ?');
        $stmt->execute([(int) $id]);
        $service = $stmt->fetch();

        if (!$service) {
            abort_http(404);
        }

        render('admin/services/form', [
            'title' => 'Tahrirlash: ' . $service['name'],
            'pageTitle' => 'Xizmatni tahrirlash',
            'service' => $service,
            'categories' => $this->categories(),
            'action' => '/admin/services/' . (int) $service['id'],
        ], 'layouts/admin');
    }

    public function storeService(): void
    {
        Auth::requireAdmin();
        $pdo = Database::pdo();

        [$data, $errors, $old] = $this->collectServiceInput($pdo, null);

        if ($errors !== []) {
            keep_old($old, $errors);
            flash('error', 'Xizmatni saqlab bo‘lmadi. Xatolarni tekshiring.');
            redirect('/admin/services/new');
        }

        $pdo->prepare(
            'INSERT INTO services (category_id, slug, name, tagline, description, features, price, billing, delivery_days, is_featured, is_active)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            $data['category_id'],
            $data['slug'],
            $data['name'],
            $data['tagline'],
            $data['description'],
            $data['features'],
            $data['price'],
            $data['billing'],
            $data['delivery_days'],
            $data['is_featured'],
            $data['is_active'],
        ]);

        flash('success', '«' . $data['name'] . '» katalogga qo‘shildi.');
        redirect('/admin/services');
    }

    public function updateService(string $id): void
    {
        Auth::requireAdmin();
        $pdo = Database::pdo();

        $stmt = $pdo->prepare('SELECT id FROM services WHERE id = ?');
        $stmt->execute([(int) $id]);
        if (!$stmt->fetch()) {
            abort_http(404);
        }
        $serviceId = (int) $id;

        [$data, $errors, $old] = $this->collectServiceInput($pdo, $serviceId);

        if ($errors !== []) {
            keep_old($old, $errors);
            flash('error', 'O‘zgarishlarni saqlab bo‘lmadi. Xatolarni tekshiring.');
            redirect('/admin/services/' . $serviceId . '/edit');
        }

        $pdo->prepare(
            'UPDATE services
             SET category_id = ?, slug = ?, name = ?, tagline = ?, description = ?, features = ?, price = ?,
                 billing = ?, delivery_days = ?, is_featured = ?, is_active = ?
             WHERE id = ?'
        )->execute([
            $data['category_id'],
            $data['slug'],
            $data['name'],
            $data['tagline'],
            $data['description'],
            $data['features'],
            $data['price'],
            $data['billing'],
            $data['delivery_days'],
            $data['is_featured'],
            $data['is_active'],
            $serviceId,
        ]);

        flash('success', 'Xizmat ma’lumotlari yangilandi.');
        redirect('/admin/services');
    }

    public function toggleService(string $id): void
    {
        Auth::requireAdmin();
        $pdo = Database::pdo();

        $stmt = $pdo->prepare('SELECT id, name, is_active FROM services WHERE id = ?');
        $stmt->execute([(int) $id]);
        $service = $stmt->fetch();

        if (!$service) {
            abort_http(404);
        }

        $newState = (int) $service['is_active'] === 1 ? 0 : 1;
        $pdo->prepare('UPDATE services SET is_active = ? WHERE id = ?')->execute([$newState, (int) $service['id']]);

        flash('success', $newState === 1
            ? '«' . $service['name'] . '» katalogda faollashtirildi.'
            : '«' . $service['name'] . '» katalogdan yashirildi.');

        redirect('/admin/services');
    }

    public function deleteService(string $id): void
    {
        Auth::requireAdmin();
        $pdo = Database::pdo();

        $stmt = $pdo->prepare('SELECT id, name FROM services WHERE id = ?');
        $stmt->execute([(int) $id]);
        $service = $stmt->fetch();

        if (!$service) {
            abort_http(404);
        }

        $refs = $pdo->prepare('SELECT COUNT(*) FROM order_items WHERE service_id = ?');
        $refs->execute([(int) $service['id']]);

        if ((int) $refs->fetchColumn() > 0) {
            $pdo->prepare('UPDATE services SET is_active = 0 WHERE id = ?')->execute([(int) $service['id']]);
            flash('info', '«' . $service['name'] . '» bo‘yicha buyurtmalar mavjud, shuning uchun xizmat o‘chirilmadi — katalogdan yashirildi.');
        } else {
            $pdo->prepare('DELETE FROM services WHERE id = ?')->execute([(int) $service['id']]);
            flash('success', '«' . $service['name'] . '» o‘chirildi.');
        }

        redirect('/admin/services');
    }

    public function orders(): void
    {
        Auth::requireAdmin();
        $pdo = Database::pdo();

        $statuses = order_statuses();
        $status = (string) ($_GET['status'] ?? '');
        if (!array_key_exists($status, $statuses)) {
            $status = '';
        }

        $counts = array_fill_keys(array_keys($statuses), 0);
        foreach ($pdo->query('SELECT status, COUNT(*) AS cnt FROM orders GROUP BY status')->fetchAll() as $row) {
            $counts[$row['status']] = (int) $row['cnt'];
        }

        $sql = 'SELECT o.*, u.name AS user_name, u.email AS user_email,
                       (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS item_count
                FROM orders o
                JOIN users u ON u.id = o.user_id';
        $params = [];
        if ($status !== '') {
            $sql .= ' WHERE o.status = ?';
            $params[] = $status;
        }
        $sql .= ' ORDER BY o.id DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        render('admin/orders/index', [
            'title' => 'Buyurtmalar',
            'pageTitle' => 'Buyurtmalar',
            'orders' => $stmt->fetchAll(),
            'statuses' => $statuses,
            'counts' => $counts,
            'totalAll' => array_sum($counts),
            'status' => $status,
        ], 'layouts/admin');
    }

    public function showOrder(string $id): void
    {
        Auth::requireAdmin();
        $pdo = Database::pdo();

        $stmt = $pdo->prepare(
            'SELECT o.*, u.name AS user_name, u.email AS user_email, u.company AS user_company, u.phone AS user_phone
             FROM orders o
             JOIN users u ON u.id = o.user_id
             WHERE o.id = ?'
        );
        $stmt->execute([(int) $id]);
        $order = $stmt->fetch();

        if (!$order) {
            abort_http(404);
        }

        $stmt = $pdo->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id');
        $stmt->execute([(int) $order['id']]);

        render('admin/orders/show', [
            'title' => 'Buyurtma ' . order_number((int) $order['id']),
            'pageTitle' => 'Buyurtma ' . order_number((int) $order['id']),
            'order' => $order,
            'items' => $stmt->fetchAll(),
            'statuses' => order_statuses(),
        ], 'layouts/admin');
    }

    public function updateOrderStatus(string $id): void
    {
        Auth::requireAdmin();
        $pdo = Database::pdo();

        $stmt = $pdo->prepare('SELECT id FROM orders WHERE id = ?');
        $stmt->execute([(int) $id]);
        if (!$stmt->fetch()) {
            abort_http(404);
        }

        $status = (string) ($_POST['status'] ?? '');
        if (!array_key_exists($status, order_statuses())) {
            flash('error', 'Noto‘g‘ri holat tanlandi.');
            redirect('/admin/orders/' . (int) $id);
        }

        $pdo->prepare("UPDATE orders SET status = ?, updated_at = datetime('now') WHERE id = ?")
            ->execute([$status, (int) $id]);

        flash('success', 'Buyurtma holati yangilandi: ' . status_label($status) . '.');
        redirect('/admin/orders/' . (int) $id);
    }

    public function users(): void
    {
        Auth::requireAdmin();

        $users = Database::pdo()->query(
            "SELECT u.*,
                    (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS order_count,
                    (SELECT COALESCE(SUM(o.total), 0) FROM orders o WHERE o.user_id = u.id AND o.status <> 'cancelled') AS total
             FROM users u
             ORDER BY u.id DESC"
        )->fetchAll();

        render('admin/users/index', [
            'title' => 'Foydalanuvchilar',
            'pageTitle' => 'Foydalanuvchilar',
            'users' => $users,
        ], 'layouts/admin');
    }

    public function updateUserRole(string $id): void
    {
        $admin = Auth::requireAdmin();
        $pdo = Database::pdo();
        $userId = (int) $id;

        if ($userId === (int) $admin['id']) {
            flash('error', 'O‘z rolingizni o‘zgartira olmaysiz.');
            redirect('/admin/users');
        }

        $stmt = $pdo->prepare('SELECT id FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        if (!$stmt->fetch()) {
            abort_http(404);
        }

        $role = (string) ($_POST['role'] ?? '');
        if (!in_array($role, ['customer', 'admin'], true)) {
            flash('error', 'Noto‘g‘ri rol tanlandi.');
            redirect('/admin/users');
        }

        $pdo->prepare('UPDATE users SET role = ? WHERE id = ?')->execute([$role, $userId]);
        flash('success', 'Foydalanuvchi roli yangilandi.');
        redirect('/admin/users');
    }

    public function messages(): void
    {
        Auth::requireAdmin();

        $messages = Database::pdo()->query('SELECT * FROM messages ORDER BY is_handled ASC, id DESC')->fetchAll();

        render('admin/messages/index', [
            'title' => 'Xabarlar',
            'pageTitle' => 'Xabarlar',
            'messages' => $messages,
        ], 'layouts/admin');
    }

    public function toggleMessage(string $id): void
    {
        Auth::requireAdmin();
        $pdo = Database::pdo();

        $stmt = $pdo->prepare('SELECT id, is_handled FROM messages WHERE id = ?');
        $stmt->execute([(int) $id]);
        $message = $stmt->fetch();

        if (!$message) {
            abort_http(404);
        }

        $newState = (int) $message['is_handled'] === 1 ? 0 : 1;
        $pdo->prepare('UPDATE messages SET is_handled = ? WHERE id = ?')->execute([$newState, (int) $message['id']]);

        flash('success', $newState === 1 ? 'Xabar ko‘rib chiqilgan deb belgilandi.' : 'Xabar qayta ochildi.');
        redirect('/admin/messages');
    }

    public function deleteMessage(string $id): void
    {
        Auth::requireAdmin();
        $pdo = Database::pdo();

        $stmt = $pdo->prepare('SELECT id FROM messages WHERE id = ?');
        $stmt->execute([(int) $id]);
        if (!$stmt->fetch()) {
            abort_http(404);
        }

        $pdo->prepare('DELETE FROM messages WHERE id = ?')->execute([(int) $id]);
        flash('success', 'Xabar o‘chirildi.');
        redirect('/admin/messages');
    }

    private function categories(): array
    {
        return Database::pdo()->query('SELECT id, name FROM categories ORDER BY position, id')->fetchAll();
    }

    /**
     * @return array{0: array<string, mixed>, 1: array<string, string>, 2: array<string, string>}
     */
    private function collectServiceInput(PDO $pdo, ?int $ignoreId): array
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $slugInput = mb_strtolower(trim((string) ($_POST['slug'] ?? '')));
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $tagline = trim((string) ($_POST['tagline'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $featuresRaw = (string) ($_POST['features'] ?? '');
        $priceRaw = trim((string) ($_POST['price'] ?? ''));
        $billing = (string) ($_POST['billing'] ?? 'monthly');
        $deliveryRaw = trim((string) ($_POST['delivery_days'] ?? ''));
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        $errors = [];

        if (mb_strlen($name) < 3 || mb_strlen($name) > 120) {
            $errors['name'] = 'Nom 3–120 belgi oralig‘ida bo‘lsin.';
        }
        if ($tagline === '' || mb_strlen($tagline) > 180) {
            $errors['tagline'] = 'Qisqa tavsif 1–180 belgi oralig‘ida bo‘lsin.';
        }
        if (mb_strlen($description) < 20 || mb_strlen($description) > 3000) {
            $errors['description'] = 'To‘liq tavsif 20–3000 belgi oralig‘ida bo‘lsin.';
        }

        $categoryCheck = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
        $categoryCheck->execute([$categoryId]);
        if ((int) $categoryCheck->fetchColumn() === 0) {
            $errors['category_id'] = 'Yo‘nalishni tanlang.';
        }

        if (!in_array($billing, ['monthly', 'once'], true)) {
            $errors['billing'] = 'To‘lov turini tanlang.';
        }

        if ($priceRaw === '' || !preg_match('/^\d{1,11}$/', $priceRaw)) {
            $errors['price'] = 'Narxni butun son sifatida kiriting (so‘m).';
        }
        if ($deliveryRaw === '' || !preg_match('/^\d{1,3}$/', $deliveryRaw) || (int) $deliveryRaw < 1 || (int) $deliveryRaw > 180) {
            $errors['delivery_days'] = 'Muddatni 1–180 kun oralig‘ida kiriting.';
        }

        if ($slugInput !== '' && !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slugInput)) {
            $errors['slug'] = 'Slug faqat lotin harflari, raqam va chiziqchadan iborat bo‘lsin.';
        }

        $features = [];
        foreach (preg_split('/\r\n|\r|\n/', $featuresRaw) ?: [] as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $features[] = mb_substr($line, 0, 160);
            if (count($features) >= 12) {
                break;
            }
        }
        if ($features === []) {
            $errors['features'] = 'Kamida bitta band kiriting (har qatorda bittasi).';
        }

        $baseSlug = $slugInput !== '' ? $slugInput : slugify($name);
        $data = [
            'name' => $name,
            'slug' => $errors === [] ? unique_slug($pdo, 'services', $baseSlug, $ignoreId) : $baseSlug,
            'category_id' => $categoryId,
            'tagline' => $tagline,
            'description' => $description,
            'features' => json_encode($features, JSON_UNESCAPED_UNICODE),
            'price' => (int) $priceRaw,
            'billing' => $billing,
            'delivery_days' => (int) $deliveryRaw,
            'is_featured' => $isFeatured,
            'is_active' => $isActive,
        ];

        $old = [
            'name' => $name,
            'slug' => $slugInput,
            'category_id' => (string) $categoryId,
            'tagline' => $tagline,
            'description' => $description,
            'features' => $featuresRaw,
            'price' => $priceRaw,
            'billing' => $billing,
            'delivery_days' => $deliveryRaw,
            'is_featured' => (string) $isFeatured,
            'is_active' => (string) $isActive,
        ];

        return [$data, $errors, $old];
    }
}
