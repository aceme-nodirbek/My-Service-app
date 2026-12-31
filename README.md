# QALQON — xizmatlar do‘koni va admin panel (PHP)

Kiberxavfsizlik, bulut infratuzilmasi, DevOps, tarmoq va komplayens yo‘nalishlarida xizmatlar sotadigan sayt.
Mijozlar ro‘yxatdan o‘tadi, xizmatni savatga qo‘shadi va buyurtma beradi; admin panelda xizmatlar, buyurtmalar,
foydalanuvchilar va kelgan xabarlar boshqariladi.

- **Stack:** sof PHP 8.1+ (framework va Composer’siz), PDO SQLite, HTML/CSS/JS.
- **Ma’lumotlar bazasi:** `storage/database.sqlite` — birinchi so‘rovda avtomatik yaratiladi va namunaviy katalog bilan to‘ldiriladi.

## Ishga tushirish

```bash
# PHP 8.1+ va pdo_sqlite kengaytmasi kerak (Amazon Linux’da: dnf install php8.1-cli php8.1-pdo php8.1-common)
php -S 0.0.0.0:8080 -t public public/index.php
```

Brauzerda: <http://localhost:8080>

### Admin hisobi (birinchi ishga tushirishda yaratiladi)

| Email | Parol |
| --- | --- |
| `admin@qalqon.uz` | `Qalqon#Admin2026` |

Tizimga kirgach admin avtomatik `/admin` panelga tushadi. **Parolni `/account` sahifasida almashtiring** —
admin paneli standart parol o‘zgarmaguncha ogohlantirish ko‘rsatib turadi.

### Standart holatga qaytarish

```bash
rm -f storage/database.sqlite storage/database.sqlite-wal storage/database.sqlite-shm
```

Keyingi so‘rovda baza qaytadan yaratiladi (5 yo‘nalish, 15 xizmat, admin hisobi).

## Imkoniyatlar

**Mijozlar uchun**
- Bosh sahifa: yo‘nalishlar, mashhur xizmatlar, ish jarayoni, standart shartlar.
- Katalog: yo‘nalish bo‘yicha filtr va qidiruv.
- Xizmat sahifasi: tavsif, “Nimalar kiradi”, narx, muddat, savatga qo‘shish.
- Ro‘yxatdan o‘tish / kirish, savat, buyurtma tasdiqlash, buyurtma tarixi va holati, parolni almashtirish.
- Aloqa formasi (murojaatlar admin panelga tushadi).

**Admin panel (`/admin`)**
- Boshqaruv paneli: shartnomalar summasi, buyurtmalar, foydalanuvchilar, xizmatlar statistikasi.
- Xizmatlar CRUD: yaratish, tahrirlash, faollashtirish/yashirish, o‘chirish (buyurtmada ishlatilgan xizmat o‘chirilmaydi — yashiriladi).
- Buyurtmalar: holat bo‘yicha filtr, holatni o‘zgartirish (Yangi → Ko‘rib chiqilmoqda → Faol → Yakunlangan / Bekor qilingan).
- Foydalanuvchilar: ro‘yxat, buyurtmalar soni, rolni o‘zgartirish (o‘z rolini o‘zgartirib bo‘lmaydi).
- Xabarlar: ko‘rib chiqilgan deb belgilash, o‘chirish, email orqali javob yozish.

## Xavfsizlik

- Parollar `password_hash()` (bcrypt) bilan saqlanadi, kirishda `password_verify()` va zarur bo‘lsa `password_needs_rehash()`.
- Barcha POST so‘rovlarda CSRF token tekshiriladi (`hash_equals`), token sessiyaga bog‘langan.
- Sessiya cookie’si `HttpOnly`, `SameSite=Lax`, HTTPS’da `Secure`; kirishda `session_regenerate_id(true)`.
- Kirishga urinishlar cheklangan: 5 marta xato → 2 daqiqa bloklash.
- Barcha SQL so‘rovlar PDO prepared statement orqali; chiqishlar `e()` (htmlspecialchars) bilan ekranlanadi.
- Buyurtma summasi va narxlar har doim bazadan qayta hisoblanadi (savatdagi narxga ishonilmaydi).
- `APP_DEBUG=1` bo‘lmasa xatolar ekranga chiqmaydi, `storage/logs/php-error.log` ga yoziladi.
- Javob sarlavhalari: `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, `Content-Security-Policy`.

## Tuzilma

```
app/
  bootstrap.php        # konfiguratsiya, sessiya, xatolarni ushlash, xavfsizlik sarlavhalari
  helpers.php          # e(), money(), csrf, flash, old(), render() va h.k.
  Database.php         # PDO ulanish, migratsiya, seed
  seed_data.php        # 5 yo‘nalish, 15 xizmat, admin hisobi
  Router.php           # {param} qo‘llab-quvvatlovchi oddiy router
  Auth.php, Cart.php   # autentifikatsiya va sessiyadagi savat
  Controllers/         # Home, Catalog, Auth, Cart, Account, Contact, Admin
  views/               # layouts/ (app, auth, admin), partials/, pages/, admin/
  routes.php           # barcha marshrutlar
public/
  index.php            # front controller (php -S router skripti ham)
  .htaccess            # Apache uchun rewrite qoidalari
  assets/              # css/app.css, js/app.js, img/*.jpg
storage/               # sqlite baza, sessiyalar, loglar (git’ga kirmaydi)
```

## Ishlab chiqarish serveriga joylashtirish

- Hujjat ildizi (document root) `public/` papkasiga qaratilishi kerak. Apache uchun `public/.htaccess` tayyor;
  Nginx uchun barcha so‘rovlarni `public/index.php` ga yo‘naltiring.
- `storage/` papkasi PHP foydalanuvchisi uchun yozuv huquqiga ega bo‘lsin (`chmod 775 storage` yoki egaligini o‘zgartiring).
- HTTPS ostida ishlatilsa, sessiya cookie’si avtomatik `Secure` bo‘ladi (`X-Forwarded-Proto` ham hisobga olinadi).
- `storage/.gitignore` ichidagi `*` qoidasi bazani va sessiyalarni repozitoriyga tushishini bloklaydi.
