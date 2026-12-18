# Štíhlý vývojový obraz: PHP 8.5 CLI (obsahuje pdo_sqlite) + Composer
FROM php:8.5-cli-alpine

RUN apk add --no-cache git unzip sqlite

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ENV COMPOSER_HOME=/tmp/composer

WORKDIR /app

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
