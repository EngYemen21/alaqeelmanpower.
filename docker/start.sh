#!/usr/bin/env bash
set -e

cd /var/www/html

# Ensure PORT is set (Render defaults to 10000)
export PORT="${PORT:-10000}"

# Automatically set APP_URL from Render's external URL if not provided
if [ -z "${APP_URL:-}" ] && [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="${RENDER_EXTERNAL_URL}"
fi

# Normalize APP_KEY into a valid 32-byte Laravel base64 key if Render generated a raw secret
if [ -n "${APP_KEY:-}" ] && [[ "${APP_KEY}" != base64:* ]] && [ "${#APP_KEY}" -ne 32 ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(hash("sha256", getenv("APP_KEY"), true));')"
fi

# Render Nginx site config with active PORT (no extra gettext dependency needed)
sed "s/\${PORT}/${PORT}/g" /etc/nginx/templates/default.conf.template > /etc/nginx/sites-available/default
rm -f /etc/nginx/sites-enabled/default
ln -s /etc/nginx/sites-available/default /etc/nginx/sites-enabled/default

# Ensure storage link exists
php artisan storage:link --force || true

# Run database migrations
php artisan migrate --force

# Seed initial data if core tables are empty (idempotent via updateOrCreate)
NEEDS_SEED=$(php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
try {
    echo (App\Models\Country::count() === 0 || App\Models\RecruitmentStep::count() === 0 || App\Models\WhyUsItem::count() === 0) ? "1" : "0";
} catch (Throwable $e) { echo "1"; }
')

if [ "${NEEDS_SEED}" = "1" ]; then
    echo "Seeding initial website data..."
    php artisan db:seed --force
fi

# Warm caches for fast Laravel & Filament responses
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan icons:cache || true
php artisan filament:cache-components || true

# Ensure www-data owns storage and bootstrap/cache after artisan commands
chown -R www-data:www-data storage bootstrap/cache

# Start PHP-FPM in background and Nginx in foreground
php-fpm -D
exec nginx -g "daemon off;"
