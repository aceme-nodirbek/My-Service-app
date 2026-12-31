<?php
declare(strict_types=1);

namespace App;

use PDO;
use Throwable;

final class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $pdo = new PDO('sqlite:' . STORAGE_PATH . '/database.sqlite', null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        $pdo->exec('PRAGMA journal_mode = WAL');
        $pdo->exec('PRAGMA foreign_keys = ON');
        $pdo->exec('PRAGMA busy_timeout = 5000');

        self::$pdo = $pdo;
        self::migrate($pdo);

        $seeded = $pdo->query("SELECT value FROM settings WHERE name = 'seeded'")->fetchColumn();
        if ($seeded !== '1') {
            self::seed($pdo);
        }

        return $pdo;
    }

    private static function migrate(PDO $pdo): void
    {
        $pdo->exec(<<<'SQL'
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE COLLATE NOCASE,
                password_hash TEXT NOT NULL,
                role TEXT NOT NULL DEFAULT 'customer' CHECK (role IN ('customer', 'admin')),
                company TEXT,
                phone TEXT,
                created_at TEXT NOT NULL DEFAULT (datetime('now'))
            );

            CREATE TABLE IF NOT EXISTS categories (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                slug TEXT NOT NULL UNIQUE,
                name TEXT NOT NULL,
                tagline TEXT NOT NULL,
                description TEXT NOT NULL,
                image TEXT,
                position INTEGER NOT NULL DEFAULT 0
            );

            CREATE TABLE IF NOT EXISTS services (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                category_id INTEGER NOT NULL REFERENCES categories(id),
                slug TEXT NOT NULL UNIQUE,
                name TEXT NOT NULL,
                tagline TEXT NOT NULL,
                description TEXT NOT NULL,
                features TEXT NOT NULL DEFAULT '[]',
                price INTEGER NOT NULL DEFAULT 0,
                billing TEXT NOT NULL DEFAULT 'monthly' CHECK (billing IN ('monthly', 'once')),
                delivery_days INTEGER,
                is_featured INTEGER NOT NULL DEFAULT 0,
                is_active INTEGER NOT NULL DEFAULT 1,
                created_at TEXT NOT NULL DEFAULT (datetime('now'))
            );

            CREATE TABLE IF NOT EXISTS orders (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL REFERENCES users(id),
                status TEXT NOT NULL DEFAULT 'new' CHECK (status IN ('new', 'reviewing', 'active', 'completed', 'cancelled')),
                total INTEGER NOT NULL DEFAULT 0,
                note TEXT,
                created_at TEXT NOT NULL DEFAULT (datetime('now')),
                updated_at TEXT
            );

            CREATE TABLE IF NOT EXISTS order_items (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                order_id INTEGER NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
                service_id INTEGER NOT NULL REFERENCES services(id),
                name TEXT NOT NULL,
                billing TEXT NOT NULL,
                unit_price INTEGER NOT NULL,
                quantity INTEGER NOT NULL DEFAULT 1
            );

            CREATE TABLE IF NOT EXISTS messages (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL,
                phone TEXT,
                company TEXT,
                body TEXT NOT NULL,
                is_handled INTEGER NOT NULL DEFAULT 0,
                created_at TEXT NOT NULL DEFAULT (datetime('now'))
            );

            CREATE TABLE IF NOT EXISTS settings (
                name TEXT PRIMARY KEY,
                value TEXT NOT NULL
            );

            CREATE INDEX IF NOT EXISTS idx_services_category ON services(category_id);
            CREATE INDEX IF NOT EXISTS idx_orders_user ON orders(user_id);
            CREATE INDEX IF NOT EXISTS idx_order_items_order ON order_items(order_id);
            SQL);
    }

    private static function seed(PDO $pdo): void
    {
        $data = require APP_PATH . '/seed_data.php';

        $pdo->beginTransaction();
        try {
            $insertCategory = $pdo->prepare(
                'INSERT INTO categories (slug, name, tagline, description, image, position) VALUES (?, ?, ?, ?, ?, ?)'
            );
            $categoryIds = [];
            foreach ($data['categories'] as $index => $category) {
                $insertCategory->execute([
                    $category['slug'],
                    $category['name'],
                    $category['tagline'],
                    $category['description'],
                    $category['image'],
                    $index + 1,
                ]);
                $categoryIds[$category['slug']] = (int) $pdo->lastInsertId();
            }

            $insertService = $pdo->prepare(
                'INSERT INTO services (category_id, slug, name, tagline, description, features, price, billing, delivery_days, is_featured, is_active)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)'
            );
            foreach ($data['services'] as $service) {
                $insertService->execute([
                    $categoryIds[$service['category']],
                    $service['slug'],
                    $service['name'],
                    $service['tagline'],
                    $service['description'],
                    json_encode($service['features'], JSON_UNESCAPED_UNICODE),
                    $service['price'],
                    $service['billing'],
                    $service['delivery_days'],
                    $service['featured'] ? 1 : 0,
                ]);
            }

            $insertAdmin = $pdo->prepare(
                "INSERT INTO users (name, email, password_hash, role, company, phone) VALUES (?, ?, ?, 'admin', ?, ?)"
            );
            $insertAdmin->execute([
                $data['admin']['name'],
                $data['admin']['email'],
                password_hash($data['admin']['password'], PASSWORD_DEFAULT),
                'QALQON MChJ',
                APP_PHONE,
            ]);

            $pdo->prepare("INSERT INTO settings (name, value) VALUES ('seeded', '1'), ('admin_default_password', '1')")->execute();

            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
