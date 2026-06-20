# Deploy HTU AMS on Vercel

This project includes a Vercel bridge at `api/index.php` and static asset routes in `vercel.json`. Laravel runs as a serverless PHP function (`vercel-php@0.6.2`, PHP 8.2).

## Quick start

1. Push the repo to GitHub and import it in [Vercel](https://vercel.com/new).
2. Set the environment variables below in **Project → Settings → Environment Variables**.
3. Deploy. Vercel runs `composer install`, `npm ci`, and `npm run build` automatically.
4. Run migrations against your external MySQL database (see **Database**).
5. Open the deployment URL and sign in.

## Required environment variables

| Variable | Example / notes |
|----------|-----------------|
| `APP_KEY` | `base64:...` from `php artisan key:generate --show` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://your-project.vercel.app` (no trailing slash) |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | External host (e.g. PlanetScale, Railway, Aiven) |
| `DB_PORT` | `3306` |
| `DB_DATABASE` | Database name |
| `DB_USERNAME` | Database user |
| `DB_PASSWORD` | Database password |
| `SESSION_DRIVER` | `cookie` or `array` (demo); not `database` unless you accept extra setup |
| `QUEUE_CONNECTION` | `sync` |
| `LOG_CHANNEL` | `stderr` |
| `CACHE_STORE` | `array` (recommended on serverless) |

### Recommended Vercel / serverless paths

Set these so Laravel can write compiled views and config caches to `/tmp`:

| Variable | Value |
|----------|-------|
| `VIEW_COMPILED_PATH` | `/tmp/views` |
| `APP_CONFIG_CACHE` | `/tmp/config.php` |
| `APP_EVENTS_CACHE` | `/tmp/events.php` |
| `APP_PACKAGES_CACHE` | `/tmp/packages.php` |
| `APP_ROUTES_CACHE` | `/tmp/routes.php` |
| `APP_SERVICES_CACHE` | `/tmp/services.php` |

Optional: `SESSION_SECURE_COOKIE=true` when using HTTPS (Vercel provides TLS).

Copy Paystack and mail settings from `.env.example` if you use those features.

## Database

Vercel functions are stateless. **You must use an external MySQL** (or compatible) database reachable from the public internet.

Migrations are **not** run during deploy. Run them manually after each schema change:

```bash
# From your machine (with DB network access) or a one-off CI job:
php artisan migrate --force
```

Use the same `DB_*` values as in Vercel.

## Local XAMPP vs Vercel

- Local development is unchanged: point the web root at `public/` as usual.
- `api/index.php` and `vercel.json` are only used on Vercel.
- When `VERCEL=1` (set automatically by Vercel), the app trusts reverse-proxy headers for correct HTTPS URLs.

## Limitations

Be honest about what serverless Vercel cannot do out of the box:

- **No persistent local disk** — user uploads (avatars, files) stored on the function filesystem are lost between invocations. Use S3 or similar for production file storage.
- **No queue workers** — set `QUEUE_CONNECTION=sync` or use an external queue (Redis + worker elsewhere). Mail and jobs will not run in the background on Vercel alone.
- **No long-running processes** — `php artisan queue:work`, schedulers, and WebSockets are not supported on the platform.
- **Cold starts** — first request after idle can be slower.
- **Session storage** — prefer `cookie` or `array` for demos; database sessions require the external DB and are fine if configured.
- **Build time** — `vendor/` is installed at build; function bundle size and build duration matter for large dependencies.

## Troubleshooting

- **500 / blank page** — check Vercel function logs; confirm `APP_KEY` and `DB_*` are set.
- **Assets 404** — ensure `npm run build` succeeded and `/build/`, `/css/`, `/js/`, `/images/` routes exist in `vercel.json`.
- **Wrong URL in redirects** — set `APP_URL` to the exact Vercel deployment URL.
- **CSRF / session issues** — use `SESSION_DRIVER=cookie`, set `APP_URL` correctly, and enable secure cookies on HTTPS.
