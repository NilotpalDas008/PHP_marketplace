FROM php:8.3-apache
RUN apt-get update && apt-get install -y unzip && docker-php-ext-install pdo_mysql && a2enmod rewrite
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && composer install --no-dev --optimize-autoloader \
    && chown -R www-data:www-data storage bootstrap/cache
RUN sed -i 's!/var/www/html!/var/www/html/public!' /etc/apache2/sites-available/000-default.conf
CMD sed -i "s/80/${PORT:-10000}/" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf && php artisan migrate --seed --force && apache2-foreground