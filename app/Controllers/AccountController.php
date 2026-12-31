<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Auth;
use App\Database;

final class AccountController
{
    public function index(): void
    {
        $user = Auth::requireLogin('/account');
        $pdo = Database::pdo();

        $stmt = $pdo->prepare(
            'SELECT o.*, (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS item_count
             FROM orders o
             WHERE o.user_id = ?
             ORDER BY o.id DESC'
        );
        $stmt->execute([(int) $user['id']]);
        $orders = $stmt->fetchAll();

        $stats = ['orders' => count($orders), 'active' => 0, 'total' => 0];
        foreach ($orders as $order) {
            if ($order['status'] === 'active') {
                $stats['active']++;
            }
            if ($order['status'] !== 'cancelled') {
                $stats['total'] += (int) $order['total'];
            }
        }

        render('pages/account/index', [
            'title' => 'Kabinet',
            'description' => 'Buyurtmalaringiz va hisob ma’lumotlaringiz.',
            'user' => $user,
            'orders' => $orders,
            'stats' => $stats,
        ]);
    }

    public function showOrder(string $id): void
    {
        $user = Auth::requireLogin('/account');
        $pdo = Database::pdo();

        $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
        $stmt->execute([(int) $id, (int) $user['id']]);
        $order = $stmt->fetch();

        if (!$order) {
            abort_http(404);
        }

        $stmt = $pdo->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id');
        $stmt->execute([(int) $order['id']]);

        render('pages/account/order', [
            'title' => 'Buyurtma ' . order_number((int) $order['id']),
            'description' => 'Buyurtma tafsilotlari va holati.',
            'user' => $user,
            'order' => $order,
            'items' => $stmt->fetchAll(),
        ]);
    }

    public function updatePassword(): void
    {
        $user = Auth::requireLogin('/account');
        $current = (string) ($_POST['current_password'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['password_confirmation'] ?? '');

        $pdo = Database::pdo();
        $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = ?');
        $stmt->execute([(int) $user['id']]);
        $hash = (string) $stmt->fetchColumn();

        $errors = [];
        if (!password_verify($current, $hash)) {
            $errors['current_password'] = 'Joriy parol noto‘g‘ri.';
        }
        if (mb_strlen($password) < 8) {
            $errors['password'] = 'Yangi parol kamida 8 belgidan iborat bo‘lsin.';
        } elseif (mb_strlen($password) > 200) {
            $errors['password'] = 'Parol juda uzun.';
        } elseif (password_verify($password, $hash)) {
            $errors['password'] = 'Yangi parol joriy paroldan farq qilishi kerak.';
        }
        if ($password !== $confirm) {
            $errors['password_confirmation'] = 'Yangi parollar mos kelmadi.';
        }

        if ($errors !== []) {
            keep_old([], $errors);
            flash('error', 'Parolni yangilab bo‘lmadi. Xatolarni tekshiring.');
            redirect('/account');
        }

        $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($password, PASSWORD_DEFAULT), (int) $user['id']]);

        if ((int) $user['id'] === 1) {
            $pdo->prepare("UPDATE settings SET value = '0' WHERE name = 'admin_default_password'")->execute();
        }

        session_regenerate_id(true);
        flash('success', 'Parolingiz muvaffaqiyatli yangilandi.');
        redirect('/account');
    }
}
