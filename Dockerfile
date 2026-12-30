FROM php:8.4-cli

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libjpeg62-turbo-dev \
    libwebp-dev libonig-dev libxml2-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install pdo_mysql mbstring zip exif pcntl bcmath gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction

RUN mkdir -p storage/framework/sessions storage/framework/views \
    storage/framework/cache/data storage/app/public \
    storage/app/private storage/app/backups bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

CMD ["sh", "-c", "mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/app/public storage/app/private storage/app/backups && chmod -R 775 storage bootstrap/cache && ([ -L public/storage ] || php artisan storage:link || true) && php artisan config:clear && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-8000}"]