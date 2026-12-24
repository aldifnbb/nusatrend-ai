FROM php:8.4-apache
RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev unzip ca-certificates \
    && docker-php-ext-install -j2 pdo_pgsql opcache \
    && a2enmod rewrite \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/html/public>\nAllowOverride All\nRequire all granted\n</Directory>\n' > /etc/apache2/conf-enabled/nusatrend.conf \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
COPY composer.* ./
RUN composer install --prefer-dist --no-dev --no-scripts --no-autoloader --no-interaction
COPY . .
RUN if [ -d app/Http/Controllers/API ] && [ ! -d app/Http/Controllers/Api ]; then mv app/Http/Controllers/API app/Http/Controllers/Api; fi
RUN test -f app/Http/Controllers/Api/AuthController.php && composer dump-autoload --no-dev --optimize --no-interaction \
    && chown -R www-data:www-data storage bootstrap/cache
ENTRYPOINT ["sh","/var/www/html/entrypoint.sh"]
CMD ["apache2-foreground"]
