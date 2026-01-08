FROM php:8.4-fpm

RUN apt-get update \
 && apt-get install -y git unzip librdkafka-dev \
 && pecl install rdkafka \
 && docker-php-ext-enable rdkafka \
 && docker-php-ext-install pdo pdo_mysql pcntl \
 && rm -rf /var/lib/apt/lists/*


COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
