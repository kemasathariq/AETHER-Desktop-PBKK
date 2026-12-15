# AETHER Inventory (aplikasi Laravel)

Situs produksi: https://aether-inventory-pbkk.vercel.app

Petunjuk lengkap menjalankan, memakai Supabase dan deploy ke Vercel ada di `../../README.md`.

Ringkas:

```bash
composer install && cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed
php artisan serve
php artisan test
```

Struktur: `app/Http/Controllers` (controller), `app/Models` (Eloquent), `app/Services/PriorityService.php` (aturan prioritas), `app/Http/Middleware/RoleMiddleware.php` (role), `database/migrations`, `database/seeders`, `resources/views` (Blade), `routes/web.php`, `tests/Feature/AetherTest.php`.
