FROM php:8.4-cli

RUN apt-get update && apt-get install -y --no-install-recommends \
        git \
        unzip \
        curl \
        ca-certificates \
        libcurl4-openssl-dev \
        libonig-dev \
        libxml2-dev \
        libzip-dev \
        default-mysql-client \
    && update-ca-certificates \
    && for ext in pdo_mysql mbstring xml bcmath ctype fileinfo zip curl; do \
        php -m | grep -qi "^${ext}$" || docker-php-ext-install -j"$(nproc)" "${ext}"; \
    done \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

ENV COMPOSER_ALLOW_SUPERUSER=1 \
    MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt

COPY maize-ai/ .

RUN mkdir -p storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && rm -f bootstrap/cache/*.php \
    && composer install --no-dev --optimize-autoloader --no-interaction \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8080

CMD sh -c "php artisan migrate --force && php -S 0.0.0.0:${PORT:-8080} -t public"
