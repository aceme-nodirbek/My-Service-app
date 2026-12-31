<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Database;

final class HomeController
{
    public function index(): void
    {
        $pdo = Database::pdo();

        $categories = $pdo->query(
            'SELECT c.*, COUNT(s.id) AS service_count
             FROM categories c
             LEFT JOIN services s ON s.category_id = c.id AND s.is_active = 1
             GROUP BY c.id
             ORDER BY c.position, c.id'
        )->fetchAll();

        $featured = $pdo->query(
            'SELECT s.*, c.name AS category_name, c.slug AS category_slug
             FROM services s
             JOIN categories c ON c.id = s.category_id
             WHERE s.is_active = 1 AND s.is_featured = 1
             ORDER BY s.id
             LIMIT 3'
        )->fetchAll();

        $stats = [
            'services' => (int) $pdo->query('SELECT COUNT(*) FROM services WHERE is_active = 1')->fetchColumn(),
            'categories' => (int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
        ];

        render('pages/home', [
            'title' => APP_NAME,
            'categories' => $categories,
            'featured' => $featured,
            'stats' => $stats,
        ]);
    }
}
