<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Auth;
use App\Database;
use PDOException;

final class AuthController
{
    public function showRegister(): void
    {
        if (Auth::check()) {
            redirect('/account');
        }

        render('pages/auth/register', [
            'title' => 'Ro‘yxatdan o‘tish',
            'next' => safe_next((string) ($_GET['next'] ?? '')),
        ], 'layouts/auth');
    }

    public function register(): void
    {
        if (Auth::check()) {
            redirect('/account');
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $company = trim((string) ($_POST['company'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['password_confirmation'] ?? '');
        $next = safe_next((string) ($_POST['next'] ?? ''));

        $errors = [];
        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
            $errors['name'] = 'Ismni 2–100 belgi oralig‘ida kiriting.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
            $errors['email'] = 'To‘g‘ri email manzil kiriting.';
        }
        if (mb_strlen($company) > 120) {
            $errors['company'] = 'Kompaniya nomi 120 belgidan oshmasligi kerak.';
        }
        if (mb_strlen($password) < 8) {
            $errors['password'] = 'Parol kamida 8 belgidan iborat bo‘lsin.';
        } elseif (mb_strlen($password) > 200) {
            $errors['password'] = 'Parol juda uzun.';
        }
        if ($password !== $confirm) {
            $errors['password_confirmation'] = 'Parollar mos kelmadi.';
        }

        $pdo = Database::pdo();

        if (!isset($errors['email'])) {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
            $stmt->execute([$email]);
            if ((int) $stmt->fetchColumn() > 0) {
                $errors['email'] = 'Bu email allaqachon ro‘yxatdan o‘tgan. Tizimga kirib ko‘ring.';
            }
        }

        $backTo = '/register' . ($next !== '/account' ? '?next=' . urlencode($next) : '');

        if ($errors !== []) {
            keep_old(['name' => $name, 'email' => $email, 'company' => $company, 'next' => $next], $errors);
            flash('error', 'Formada xatolar bor, iltimos tekshirib qayta yuboring.');
            redirect($backTo);
        }

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users (name, email, password_hash, role, company) VALUES (?, ?, ?, 'customer', ?)"
            );
            $stmt->execute([
                $name,
                $email,
                password_hash($password, PASSWORD_DEFAULT),
                $company !== '' ? $company : null,
            ]);
        } catch (PDOException $e) {
            keep_old(['name' => $name, 'email' => $email, 'company' => $company, 'next' => $next], [
                'email' => 'Bu email allaqachon ro‘yxatdan o‘tgan. Tizimga kirib ko‘ring.',
            ]);
            flash('error', 'Hisob yaratib bo‘lmadi, qayta urinib ko‘ring.');
            redirect($backTo);
        }

        Auth::login((int) $pdo->lastInsertId());
        flash('success', 'Xush kelibsiz, ' . $name . '! Hisobingiz yaratildi.');
        redirect($next);
    }

    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('/account');
        }

        $intended = (string) ($_SESSION['intended'] ?? '');

        render('pages/auth/login', [
            'title' => 'Kirish',
            'next' => safe_next((string) ($_GET['next'] ?? $intended)),
        ], 'layouts/auth');
    }

    public function login(): void
    {
        if (Auth::check()) {
            redirect('/account');
        }

        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $next = safe_next((string) ($_POST['next'] ?? ''));
        $backTo = '/login' . ($next !== '/account' ? '?next=' . urlencode($next) : '');

        $lockedUntil = (int) ($_SESSION['login_locked_until'] ?? 0);
        if ($lockedUntil > time()) {
            keep_old(['email' => $email, 'next' => $next], [
                'form' => 'Juda ko‘p noto‘g‘ri urinish. ' . ($lockedUntil - time()) . ' soniyadan so‘ng qayta urinib ko‘ring.',
            ]);
            redirect($backTo);
        }

        $pdo = Database::pdo();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
                    ->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
            }
            Auth::login((int) $user['id']);
            unset($_SESSION['intended']);
            flash('success', 'Xush kelibsiz, ' . $user['name'] . '!');
            if ($user['role'] === 'admin' && $next === '/account') {
                $next = '/admin';
            }
            redirect($next);
        }

        $attempts = (int) ($_SESSION['login_attempts'] ?? 0) + 1;
        if ($attempts >= 5) {
            $_SESSION['login_attempts'] = 0;
            $_SESSION['login_locked_until'] = time() + 120;
            $message = 'Juda ko‘p noto‘g‘ri urinish. 2 daqiqadan so‘ng qayta urinib ko‘ring.';
        } else {
            $_SESSION['login_attempts'] = $attempts;
            $message = 'Email yoki parol noto‘g‘ri.';
        }

        keep_old(['email' => $email, 'next' => $next], ['form' => $message]);
        redirect($backTo);
    }

    public function logout(): void
    {
        Auth::logout();
        session_start();
        flash('info', 'Siz hisobingizdan chiqdingiz.');
        redirect('/');
    }
}
