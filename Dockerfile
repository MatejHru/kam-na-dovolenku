FROM composer:2 AS composer

FROM php:8.4-apache
RUN apt-get update && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer /usr/bin/composer /usr/local/bin/composer
WORKDIR /app
ENV COMPOSER_ALLOW_SUPERUSER=1
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader
COPY . .
RUN mkdir -p bootstrap/cache storage/framework/cache/data storage/framework/sessions storage/framework/views \
    && composer dump-autoload --no-dev --optimize \
    && install -d -o www-data -g www-data /var/lib/travel \
    && chown -R www-data:www-data bootstrap/cache storage
USER www-data
EXPOSE 8000
CMD ["sh", "/app/docker/start.sh"]
