#!/bin/sh
# =============================================================
# Entrypoint for TUKANG AJA on Render
# Runs at container start before supervisord launches nginx+fpm
# =============================================================
set -e

echo "=== TUKANG AJA — container boot ==="

# ------------------------------------------------------------------
# 1. PORT — Render injects PORT; default to 8080 if not set
# ------------------------------------------------------------------
PORT="${PORT:-8080}"
echo "Using PORT: $PORT"

# Replace the NGINX_PORT placeholder in nginx.conf with the real port
sed -i "s/NGINX_PORT/$PORT/g" /etc/nginx/nginx.conf

# ------------------------------------------------------------------
# 2. PHP-FPM socket path in www.conf (use /tmp for writable tmpfs)
# ------------------------------------------------------------------
PHP_FPM_CONF=$(find /usr/local/etc/php-fpm.d -name 'www.conf' | head -1)
if [ -n "$PHP_FPM_CONF" ]; then
    # Switch to Unix socket so nginx can connect without TCP overhead
    sed -i 's|listen = .*|listen = /tmp/php-fpm.sock|' "$PHP_FPM_CONF"
    # Set socket permissions
    echo "listen.mode = 0666" >> "$PHP_FPM_CONF"
fi

# ------------------------------------------------------------------
# 3. .env — build from environment variables injected by Render
#    APP_KEY must be set in Render's Environment tab
# ------------------------------------------------------------------
if [ ! -f .env ]; then
    echo "Creating .env from environment..."
    cat > .env <<EOF
APP_NAME="${APP_NAME:-TUKANG AJA}"
APP_ENV="${APP_ENV:-production}"
APP_KEY="${APP_KEY}"
APP_DEBUG="${APP_DEBUG:-false}"
APP_URL="${APP_URL:-http://localhost}"

LOG_CHANNEL=stderr
LOG_LEVEL=error

DB_CONNECTION=sqlite
DB_DATABASE=/tmp/database.sqlite

SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_PATH=/tmp

CACHE_STORE=file
CACHE_DIR=/tmp/cache

FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync

BROADCAST_CONNECTION=log
EOF
fi

# ------------------------------------------------------------------
# 4. Ensure writable directories exist on ephemeral filesystem
# ------------------------------------------------------------------
mkdir -p /tmp/cache /tmp/sessions /tmp/views
mkdir -p /var/www/html/storage/framework/views
mkdir -p /var/www/html/storage/framework/cache/data
mkdir -p /var/www/html/storage/framework/sessions
mkdir -p /var/www/html/storage/logs
mkdir -p /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# ------------------------------------------------------------------
# 5. Laravel bootstrap
# ------------------------------------------------------------------
cd /var/www/html

echo "Clearing and caching config..."
php artisan config:clear  --no-interaction 2>/dev/null || true
php artisan route:cache   --no-interaction 2>/dev/null || true
php artisan view:cache    --no-interaction 2>/dev/null || true

# ------------------------------------------------------------------
# 6. Run migrations if DB_CONNECTION is not sqlite-in-memory
#    For this static website, migrations are skipped by default.
#    Set RUN_MIGRATIONS=true in Render env to enable.
# ------------------------------------------------------------------
if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    echo "Running migrations..."
    php artisan migrate --force --no-interaction 2>/dev/null || true
fi

echo "=== Boot complete — starting supervisord ==="
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
