FROM node:24-slim AS css

WORKDIR /build

COPY package.json package-lock.json ./
RUN npm ci --ignore-scripts

COPY assets ./assets
COPY views ./views
RUN npm run build:css

FROM php:8.5-cli

# System dependencies, PHP ZIP extension and PostgreSQL PDO driver
RUN apt-get update && apt-get install -y --no-install-recommends \
    unzip \
    libzip-dev \
    libpq-dev \
    && docker-php-ext-install zip pdo_pgsql \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY composer.json composer.lock ./

# Installation of PHP dependencies
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY . .

# Stylesheet built by the css stage
COPY --from=css /build/public/css/app.css public/css/app.css

RUN composer dump-autoload --no-dev --optimize

# Run as an unprivileged user
USER www-data
EXPOSE 8080
CMD ["php", "-S", "0.0.0.0:8080", "-t", "public"]
