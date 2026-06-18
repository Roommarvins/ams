# HTU AMS — Deployment Checklist (XAMPP → Production)

Use this checklist when moving from local XAMPP development to a production server.

---

## 1. Server Requirements

- PHP 8.2+ with extensions: `fileinfo`, `zip`, `pdo_mysql`, `mbstring`, `openssl`, `curl`
- MySQL 8+ (or MariaDB equivalent)
- Composer 2.x
- Node.js 18+ (build assets once, not required on server if `public/build` is deployed)
- HTTPS certificate (Let's Encrypt or hosting provider)

---

## 2. Environment Configuration

Copy `.env.example` to `.env` and set production values:

| Variable | Production value |
|----------|------------------|
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://your-domain.edu.gh` |
| `APP_KEY` | Run `php artisan key:generate` once |
| `DB_*` | Production database credentials |
| `SESSION_ENCRYPT` | `true` |
| `SESSION_SECURE_COOKIE` | `true` (requires HTTPS) |
| `LOG_LEVEL` | `error` or `warning` |

Never commit `.env` to version control.

---

## 3. Install & Build

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 4. File Permissions

- `storage/` and `bootstrap/cache/` must be writable by the web server user
- `public/` is the web root (not the project root)

---

## 5. Web Server

Point the virtual host `DocumentRoot` to `public/`.

**Apache (.htaccess)** — included in `public/`.

**Nginx** — use Laravel's recommended `try_files` block for `public/index.php`.

Disable directory listing. Block access to `.env`, `vendor/`, and project root.

---

## 6. Database

- Create a dedicated MySQL user with minimal privileges (not `root`)
- Run migrations: `php artisan migrate --force`
- Seed only on first deploy if needed: `php artisan db:seed --force`
- Enable automated backups (daily minimum)

---

## 7. Security Hardening

- [ ] `APP_DEBUG=false`
- [ ] `SESSION_ENCRYPT=true` behind HTTPS
- [ ] Strong admin password (change default seeder password)
- [ ] Restrict admin panel by IP if possible (firewall / `.htaccess`)
- [ ] Keep Laravel and dependencies updated (`composer update`)
- [ ] Review `SECURITY_REVIEW.md` recommendations

---

## 8. Post-Deploy Verification

```bash
php artisan about
php artisan route:list
php artisan migrate:status
```

Manual checks:

1. Login as admin — dashboard loads
2. Register new user — pending approval flow works
3. HTTPS — no mixed-content warnings
4. Flash messages and forms work (CSRF intact)

---

## 9. XAMPP Local → Production Differences

| XAMPP (dev) | Production |
|-------------|------------|
| `php -S 127.0.0.1:8888 -t public` | Apache/Nginx virtual host |
| `APP_DEBUG=true` | `APP_DEBUG=false` |
| `DB_USERNAME=root`, empty password | Dedicated DB user |
| `SESSION_ENCRYPT=false` | `SESSION_ENCRYPT=true` |
| `vendor2/` workaround may apply locally | Standard `vendor/` via Composer |

---

## 10. Maintenance

- `php artisan down` before major migrations
- `php artisan up` after successful deploy
- Monitor `storage/logs/laravel.log`
- Review `/admin/audit-logs` periodically
