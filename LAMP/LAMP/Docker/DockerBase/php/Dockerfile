FROM php:8.2-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends cron \
    && docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

ENV TZ=Asia/Tokyo
WORKDIR /var/www/html
