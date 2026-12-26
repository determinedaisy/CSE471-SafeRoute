# ---------- Stage 1: build the CSS and JavaScript ----------
FROM node:24-bookworm-slim AS frontend

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY . .
RUN npm run build

# ---------- Stage 2: PHP + Apache, the part that runs online ----------
FROM php:8.5-apache

WORKDIR /var/www/html

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libicu-dev libonig-dev \
    && docker-php-ext-install pdo_mysql mbstring intl zip bcmath pcntl \
    && a2enmod rewrite proxy proxy_http proxy_wstunnel \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY . .

RUN composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction

COPY --from=frontend /app/public/build /var/www/html/public/build

RUN mkdir -p storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

# Website on port 80. Live tracking (/app) is passed to Reverb inside the container.
RUN printf '%s\n' \
    '<VirtualHost *:80>' \
    '    DocumentRoot /var/www/html/public' \
    '    ProxyPass /app/ ws://127.0.0.1:8080/app/' \
    '    <Directory /var/www/html/public>' \
    '        AllowOverride All' \
    '        Require all granted' \
    '    </Directory>' \
    '</VirtualHost>' \
    > /etc/apache2/sites-available/000-default.conf

# Few Apache workers, so everything fits in the free 512 MB of memory.
RUN printf '%s\n' \
    '<IfModule mpm_prefork_module>' \
    '    StartServers 2' \
    '    MinSpareServers 1' \
    '    MaxSpareServers 3' \
    '    MaxRequestWorkers 8' \
    '</IfModule>' \
    > /etc/apache2/conf-enabled/small-memory.conf

# Start script: database tables, then the background programs, then the website.
RUN printf '%s\n' \
    '#!/bin/sh' \
    'set -e' \
    'php artisan config:cache' \
    'php artisan migrate --force' \
    'if [ "$SEED_DEMO" = "true" ]; then' \
    '    php artisan db:seed --force' \
    '    php artisan db:seed --class=SafetyDemoSeeder --force' \
    'fi' \
    'if [ -n "$ADMIN_EMAIL" ]; then' \
    '    php artisan tinker --execute="App\\Models\\User::where([[\"email\", getenv(\"ADMIN_EMAIL\")]])->update([\"role\" => \"admin\"]);" || true' \
    'fi' \
    'chown -R www-data:www-data storage bootstrap/cache' \
    'keep_running() {' \
    '    while true; do "$@" || true; sleep 5; done' \
    '}' \
    'keep_running php artisan schedule:work &' \
    'if [ -n "$TELEGRAM_BOT_TOKEN" ]; then keep_running php artisan telegram:poll & fi' \
    'if [ "$BROADCAST_CONNECTION" = "reverb" ]; then keep_running php artisan reverb:start --host=127.0.0.1 --port=8080 & fi' \
    'exec apache2-foreground' \
    > /usr/local/bin/start-saferoute \
    && chmod +x /usr/local/bin/start-saferoute

EXPOSE 80

CMD ["start-saferoute"]