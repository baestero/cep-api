FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libicu-dev \
    && docker-php-ext-install \
        zip \
        intl \
        pdo \
        pdo_mysql


RUN a2enmod rewrite


ENV APACHE_DOCUMENT_ROOT=/var/www/html/webroot

RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf


COPY . /var/www/html


COPY --from=composer:2 /usr/bin/composer /usr/bin/composer


RUN mkdir -p /var/www/html/tmp /var/www/html/logs \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/tmp /var/www/html/logs

WORKDIR /var/www/html

EXPOSE 80
