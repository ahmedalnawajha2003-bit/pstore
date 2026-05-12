FROM php:8.2-fpm

# تثبيت الامتدادات المطلوبة
RUN docker-php-ext-install pdo pdo_mysql

# تثبيت Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
