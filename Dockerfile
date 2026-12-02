# ============================================================
# Dockerfile — TUKANG AJA (Laravel 13 + PHP 8.4)
# Target platform: Render (Free tier, Docker deploy)
# ============================================================

# ---- Stage 1: Composer dependencies ----
FROM composer:2.8 AS composer_stage

WORKDIR /app

# Copy only files needed for dependency resolution first (layer caching)
COPY composer.json composer.lock ./

# Install PHP dependencies — no dev, optimised autoloader
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

# ---- Stage 2: Final runtime image ----
FROM php:8.4-fpm-alpine AS runtime

# --- System packages ---
RUN apk add --no-cache \
    nginx \
    supervisor \
    curl \
    libpng-dev \
    libzip-dev \
    oniguruma-dev \
    icu-dev \
    && docker-php-ext-install \
        pdo \
        pdo_mysql \
        mbstring \
        zip \
        bcmath \
        opcache \
    && apk add --no-cache sqlite-dev \
    && docker-php-ext-install pdo_sqlite

# --- PHP configuration ---
COPY docker/php.ini /usr/local/etc/php/conf.d/app.ini
COPY docker/opcache.ini /usr/local/etc/php/conf.d/opcache.ini

# --- Nginx configuration ---
COPY docker/nginx.conf /etc/nginx/nginx.conf

# --- Supervisor configuration ---
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# --- App directory ---
WORKDIR /var/www/html

# Copy vendor from composer stage
COPY --from=composer_stage /app/vendor ./vendor

# Copy application code
COPY . .

# Remove development files not needed in production
RUN rm -f .env.example AGENTS.md CLAUDE.md docker-compose* \
    && rm -rf tests/ node_modules/

# --- Permissions ---
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage \
    && chmod -R 755 /var/www/html/bootstrap/cache

# --- Entrypoint script ---
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

# Render injects PORT env var — nginx listens on it
EXPOSE 8080

ENTRYPOINT ["/entrypoint.sh"]
