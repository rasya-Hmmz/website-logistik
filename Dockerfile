# syntax=docker/dockerfile:1
# Demo-grade image: PHP built-in server + SQLite, satu container.
#   docker build -t logitrans .
#   docker run -p 8000:8000 -e APP_KEY="$(php artisan key:generate --show)" logitrans
# Detail opsi deploy: lihat DEPLOY.md

FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json vite.config.js ./
RUN npm ci --ignore-scripts
COPY resources ./resources
RUN npm run build

FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-scripts --prefer-dist --ignore-platform-reqs

FROM php:8.4-cli-alpine

RUN apk add --no-cache sqlite sqlite-dev oniguruma-dev libzip-dev icu-dev \
    && docker-php-ext-install -j"$(nproc)" pdo_sqlite mbstring zip intl opcache bcmath

WORKDIR /var/www/html

COPY --from=vendor /app/vendor ./vendor
COPY . .
COPY --from=assets /app/public/build ./public/build

RUN php artisan package:discover --ansi \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

ENV APP_ENV=production \
    APP_DEBUG=false \
    DB_CONNECTION=sqlite \
    DB_DATABASE=/var/www/html/database/database.sqlite \
    LOG_CHANNEL=stack \
    LOG_STACK=single \
    LOG_LEVEL=warning \
    SESSION_DRIVER=database \
    CACHE_STORE=database \
    QUEUE_CONNECTION=sync

EXPOSE 8000

CMD ["sh", "docker/start.sh"]
