# Build of the stylesheet with Tailwind CSS
FROM node:24-slim AS css

WORKDIR /build

COPY package.json package-lock.json ./
RUN npm ci

# Tailwind generates only the classes found in the views
COPY assets ./assets
COPY views ./views
RUN npm run build:css

FROM php:8.5-cli

# Installation of system dependencies, the PHP ZIP extension and the PostgreSQL PDO driver
RUN apt-get update && apt-get install -y \
    unzip \
    libzip-dev \
    libpq-dev \
    && docker-php-ext-install zip pdo_pgsql \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Installation of Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Copy Composer files
COPY composer.json composer.lock ./

# Installation of PHP dependencies
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# Copy the rest of the project
COPY . .

# Stylesheet built by the css stage
COPY --from=css /build/public/css/app.css public/css/app.css

# Generate the autoloader once the project classes are present
RUN composer dump-autoload --no-dev --optimize

EXPOSE 80

CMD ["php", "-S", "0.0.0.0:80", "-t", "public"]
