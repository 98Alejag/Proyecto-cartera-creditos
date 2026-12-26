FROM php:8.3-apache

RUN apt-get update && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && sed -i 's#/var/www/html#/var/www/html/public#' /etc/apache2/sites-available/000-default.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --no-interaction \
    && chown -R www-data:www-data storage bootstrap/cache

# Crea o actualiza las tablas y luego inicia el servidor.
CMD ["sh", "-c", "php artisan migrate --force && exec apache2-foreground"]
