<?php
declare(strict_types=1);

namespace App;

final class Cart
{
    private const MAX_QTY = 9;

    /** @return array<int, int> service_id => quantity */
    public static function raw(): array
    {
        $cart = $_SESSION['cart'] ?? [];
        if (!is_array($cart)) {
            return [];
        }

        $clean = [];
        foreach ($cart as $id => $qty) {
            $clean[(int) $id] = max(1, min(self::MAX_QTY, (int) $qty));
        }

        return $clean;
    }

    public static function add(int $serviceId, int $qty = 1): void
    {
        $cart = self::raw();
        $cart[$serviceId] = min(self::MAX_QTY, ($cart[$serviceId] ?? 0) + max(1, min(self::MAX_QTY, $qty)));
        $_SESSION['cart'] = $cart;
    }

    public static function update(int $serviceId, int $qty): void
    {
        $cart = self::raw();
        if ($qty <= 0) {
            unset($cart[$serviceId]);
        } else {
            $cart[$serviceId] = min(self::MAX_QTY, $qty);
        }
        $_SESSION['cart'] = $cart;
    }

    public static function remove(int $serviceId): void
    {
        $cart = self::raw();
        unset($cart[$serviceId]);
        $_SESSION['cart'] = $cart;
    }

    public static function clear(): void
    {
        unset($_SESSION['cart']);
    }

    public static function has(int $serviceId): bool
    {
        return isset(self::raw()[$serviceId]);
    }

    public static function count(): int
    {
        return array_sum(self::raw());
    }

    /**
     * Faol xizmatlar bo‘yicha savat tarkibi. Narxlar har doim bazadan olinadi.
     *
     * @return array<int, array{service: array, qty: int, line_total: int}>
     */
    public static function items(): array
    {
        $cart = self::raw();
        if ($cart === []) {
            return [];
        }

        $ids = array_map('intval', array_keys($cart));
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = Database::pdo()->prepare(
            "SELECT s.*, c.name AS category_name, c.slug AS category_slug
             FROM services s
             JOIN categories c ON c.id = s.category_id
             WHERE s.id IN ($placeholders) AND s.is_active = 1"
        );
        $stmt->execute($ids);

        $items = [];
        $valid = [];
        foreach ($stmt->fetchAll() as $row) {
            $qty = $cart[(int) $row['id']] ?? 1;
            $valid[(int) $row['id']] = true;
            $items[] = [
                'service' => $row,
                'qty' => $qty,
                'line_total' => (int) $row['price'] * $qty,
            ];
        }

        // Katalogdan olib tashlangan xizmatlarni savatdan tozalaymiz.
        if (count($valid) !== count($cart)) {
            $_SESSION['cart'] = array_intersect_key($cart, $valid);
        }

        return $items;
    }

    public static function total(): int
    {
        return array_sum(array_column(self::items(), 'line_total'));
    }
}
