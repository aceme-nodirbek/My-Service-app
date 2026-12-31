<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Cart;
use App\Database;

final class CatalogController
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

        $q = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 80);
        $categorySlug = trim((string) ($_GET['category'] ?? ''));

        $activeCategory = null;
        foreach ($categories as $category) {
            if ($category['slug'] === $categorySlug) {
                $activeCategory = $category;
                break;
            }
        }

        $sql = 'SELECT s.*, c.name AS category_name, c.slug AS category_slug
                FROM services s
                JOIN categories c ON c.id = s.category_id
                WHERE s.is_active = 1';
        $params = [];

        if ($activeCategory !== null) {
            $sql .= ' AND c.slug = ?';
            $params[] = $activeCategory['slug'];
        }
        if ($q !== '') {
            $needle = mb_strtolower($q);
            $sql .= ' AND (instr(lower(s.name), ?) > 0 OR instr(lower(s.tagline), ?) > 0 OR instr(lower(s.description), ?) > 0)';
            array_push($params, $needle, $needle, $needle);
        }
        $sql .= ' ORDER BY c.position, s.is_featured DESC, s.name';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $services = $stmt->fetchAll();

        $totalAll = (int) $pdo->query('SELECT COUNT(*) FROM services WHERE is_active = 1')->fetchColumn();

        render('pages/services/index', [
            'title' => $activeCategory['name'] ?? 'Xizmatlar',
            'description' => $activeCategory['description'] ?? 'QALQON xizmatlari katalogi: kiberxavfsizlik, bulut, DevOps, tarmoq va komplayens.',
            'categories' => $categories,
            'services' => $services,
            'activeCategory' => $activeCategory,
            'q' => $q,
            'totalAll' => $totalAll,
        ]);
    }

    public function show(string $slug): void
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare(
            'SELECT s.*, c.name AS category_name, c.slug AS category_slug, c.image AS category_image
             FROM services s
             JOIN categories c ON c.id = s.category_id
             WHERE s.slug = ? AND s.is_active = 1'
        );
        $stmt->execute([$slug]);
        $service = $stmt->fetch();

        if (!$service) {
            abort_http(404);
        }

        $stmt = $pdo->prepare(
            'SELECT s.*, c.name AS category_name, c.slug AS category_slug
             FROM services s
             JOIN categories c ON c.id = s.category_id
             WHERE s.category_id = ? AND s.id <> ? AND s.is_active = 1
             ORDER BY s.is_featured DESC, s.name
             LIMIT 3'
        );
        $stmt->execute([(int) $service['category_id'], (int) $service['id']]);

        render('pages/services/show', [
            'title' => $service['name'],
            'description' => $service['tagline'],
            'service' => $service,
            'related' => $stmt->fetchAll(),
            'inCart' => Cart::has((int) $service['id']),
        ]);
    }
}
