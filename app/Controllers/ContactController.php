<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Database;

final class ContactController
{
    public function show(): void
    {
        render('pages/contact', [
            'title' => 'Aloqa',
            'description' => 'QALQON jamoasi bilan bog‘laning: bepul maslahat, loyiha bo‘yicha savollar yoki hamkorlik takliflari.',
        ]);
    }

    public function submit(): void
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $company = trim((string) ($_POST['company'] ?? ''));
        $body = trim((string) ($_POST['body'] ?? ''));

        $errors = [];
        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
            $errors['name'] = 'Ismingizni kiriting (2–100 belgi).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
            $errors['email'] = 'To‘g‘ri email manzil kiriting.';
        }
        if ($phone !== '' && mb_strlen($phone) > 40) {
            $errors['phone'] = 'Telefon raqami juda uzun.';
        }
        if (mb_strlen($company) > 120) {
            $errors['company'] = 'Kompaniya nomi juda uzun.';
        }
        if (mb_strlen($body) < 10) {
            $errors['body'] = 'Xabar kamida 10 belgidan iborat bo‘lsin.';
        } elseif (mb_strlen($body) > 3000) {
            $errors['body'] = 'Xabar 3000 belgidan oshmasligi kerak.';
        }

        if ($errors !== []) {
            keep_old([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'company' => $company,
                'body' => $body,
            ], $errors);
            flash('error', 'Xabarni yuborishdan oldin formadagi xatolarni tuzating.');
            redirect('/contact');
        }

        Database::pdo()
            ->prepare('INSERT INTO messages (name, email, phone, company, body) VALUES (?, ?, ?, ?, ?)')
            ->execute([
                $name,
                $email,
                $phone !== '' ? $phone : null,
                $company !== '' ? $company : null,
                $body,
            ]);

        flash('success', 'Xabaringiz yuborildi. Tez orada javob beramiz.');
        redirect('/contact');
    }
}
