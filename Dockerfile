FROM composer:2 AS composer_source

FROM php:8.5-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libicu-dev \
    && docker-php-ext-install \
        pdo_mysql \
        intl \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer_source /usr/bin/composer /usr/local/bin/composer

WORKDIR /app

EXPOSE 8000
