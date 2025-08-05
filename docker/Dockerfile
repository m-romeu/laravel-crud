FROM php:8.4-apache

RUN apt-get update && apt-get install -y \
    git unzip zip libzip-dev libpng-dev libonig-dev libxml2-dev \
    libnsl-dev libaio1 \
    && docker-php-ext-install pdo pdo_mysql zip mbstring gd

RUN a2enmod rewrite

COPY apache/vhost.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html