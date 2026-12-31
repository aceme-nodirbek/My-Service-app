<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Auth;
use App\Cart;
use App\Database;
use Throwable;

final class CartController
{
    public function index(): void
    {
        $items = Cart::items();

        $monthlyTotal = 0;
        $onceTotal = 0;
        foreach ($items as $item) {
            if ($item['service']['billing'] === 'once') {
                $onceTotal += $item['line_total'];
            } else {
                $monthlyTotal += $item['line_total'];
            }
        }

        render('pages/cart/index', [
            'title' => 'Savat',
            'items' => $items,
            'monthlyTotal' => $monthlyTotal,
            'onceTotal' => $onceTotal,
            'total' => $monthlyTotal + $onceTotal,
            'user' => Auth::user(),
        ]);
    }

    public function add(): void
    {
        $serviceId = (int) ($_POST['service_id'] ?? 0);
        $qty = max(1, min(9, (int) ($_POST['qty'] ?? 1)));
        $returnTo = safe_next((string) ($_POST['return_to'] ?? '/cart'), '/cart');

        $stmt = Database::pdo()->prepare('SELECT id, name FROM services WHERE id = ? AND is_active = 1');
        $stmt->execute([$serviceId]);
        $service = $stmt->fetch();

        if (!$service) {
            flash('error', 'Xizmat topilmadi yoki katalogdan olib tashlangan.');
            redirect('/services');
        }

        Cart::add($serviceId, $qty);
        flash('success', '«' . $service['name'] . '» savatga qo‘shildi.');
        redirect($returnTo);
    }

    public function update(): void
    {
        $serviceId = (int) ($_POST['service_id'] ?? 0);
        $qty = (int) ($_POST['qty'] ?? 1);

        if ($serviceId > 0) {
            Cart::update($serviceId, $qty);
            flash('success', 'Savat yangilandi.');
        }

        redirect('/cart');
    }

    public function remove(): void
    {
        $serviceId = (int) ($_POST['service_id'] ?? 0);

        if ($serviceId > 0) {
            Cart::remove($serviceId);
            flash('info', 'Xizmat savatdan olib tashlandi.');
        }

        redirect('/cart');
    }

    public function checkout(): void
    {
        $user = Auth::requireLogin('/cart');

        $items = Cart::items();
        if ($items === []) {
            flash('error', 'Savat bo‘sh. Avval xizmat tanlang.');
            redirect('/services');
        }

        $note = trim((string) ($_POST['note'] ?? ''));
        if (mb_strlen($note) > 1000) {
            flash('error', 'Izoh 1000 belgidan oshmasligi kerak.');
            redirect('/cart');
        }

        // Summa har doim bazadagi joriy narxlar asosida hisoblanadi.
        $total = 0;
        foreach ($items as $item) {
            $total += $item['line_total'];
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $pdo->prepare("INSERT INTO orders (user_id, status, total, note) VALUES (?, 'new', ?, ?)")
                ->execute([(int) $user['id'], $total, $note !== '' ? $note : null]);
            $orderId = (int) $pdo->lastInsertId();

            $insertItem = $pdo->prepare(
                'INSERT INTO order_items (order_id, service_id, name, billing, unit_price, quantity) VALUES (?, ?, ?, ?, ?, ?)'
            );
            foreach ($items as $item) {
                $insertItem->execute([
                    $orderId,
                    (int) $item['service']['id'],
                    $item['service']['name'],
                    $item['service']['billing'],
                    (int) $item['service']['price'],
                    $item['qty'],
                ]);
            }
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        Cart::clear();
        flash('success', 'Buyurtma ' . order_number($orderId) . ' qabul qilindi. Mas’ul menejer ikki soat ichida bog‘lanadi.');
        redirect('/account/orders/' . $orderId);
    }
}
