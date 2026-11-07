FROM php:8.4-apache

RUN docker-php-ext-install mysqli pdo_mysql \
    && a2enmod headers

COPY docker/php.ini /usr/local/etc/php/conf.d/project.ini
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
WORKDIR /var/www/html
