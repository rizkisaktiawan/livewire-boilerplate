# syntax=docker/dockerfile:1.7

###############################################################################
# Composer dependencies (production autoloader, no dev packages)
###############################################################################
FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install \
        --no-dev \
        --no-scripts \
        --no-autoloader \
        --prefer-dist \
        --no-interaction \
        --no-progress

COPY app ./app
COPY bootstrap ./bootstrap
COPY config ./config
COPY database ./database
COPY routes ./routes
COPY artisan ./

RUN composer dump-autoload --no-dev --optimize --no-scripts --no-interaction

###############################################################################
# Front-end assets
#
# The whole source tree (plus the Composer vendor directory) is copied because
# Tailwind scans PHP files and resources/css/app.css imports Flux's stylesheet
# straight out of vendor/livewire/flux.
###############################################################################
FROM oven/bun:1-alpine AS assets

WORKDIR /app

COPY package.json bun.lock ./
COPY .npmrc* ./
RUN bun install --frozen-lockfile

COPY . .
COPY --from=vendor /app/vendor ./vendor

RUN bun run build

###############################################################################
# Application runtime (php-fpm)
###############################################################################
FROM php:8.5-fpm-alpine AS app

RUN apk add --no-cache \
        icu-libs \
        libzip \
        oniguruma \
        mariadb-client \
        freetype \
        libjpeg-turbo \
        libpng \
    && apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        icu-dev \
        libzip-dev \
        oniguruma-dev \
        freetype-dev \
        libjpeg-turbo-dev \
        libpng-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" bcmath gd intl pcntl pdo_mysql zip \
    && apk del .build-deps

RUN { \
        echo 'opcache.enable=1'; \
        echo 'opcache.memory_consumption=256'; \
        echo 'opcache.interned_strings_buffer=16'; \
        echo 'opcache.max_accelerated_files=20000'; \
        echo 'opcache.validate_timestamps=0'; \
    } > /usr/local/etc/php/conf.d/opcache.ini \
    && { \
        echo 'expose_php=Off'; \
        echo 'memory_limit=256M'; \
        echo 'upload_max_filesize=20M'; \
        echo 'post_max_size=20M'; \
    } > /usr/local/etc/php/conf.d/app.ini

WORKDIR /var/www/html

COPY --from=vendor /app/vendor ./vendor
COPY . .
COPY --from=assets /app/public/build ./public/build

RUN mkdir -p \
        storage/app/public \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

USER www-data

EXPOSE 9000

CMD ["php-fpm"]

###############################################################################
# Web server (nginx + compiled assets)
###############################################################################
FROM nginx:1.27-alpine AS web

COPY nginx.conf /etc/nginx/conf.d/default.conf
COPY public /var/www/html/public
COPY --from=assets /app/public/build /var/www/html/public/build

RUN rm -f /var/www/html/public/storage \
    && mkdir -p /var/www/html/storage/app/public \
    && ln -s ../storage/app/public /var/www/html/public/storage

EXPOSE 80
