FROM php:8.5-cli

# Installation of system dependencies and the PHP ZIP extension
RUN apt-get update && apt-get install -y \
    unzip \
    libzip-dev \
    && docker-php-ext-install zip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Installation of Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Copy Composer files
COPY composer.json composer.lock ./

# Installation of PHP dependencies
RUN composer install --no-dev --no-scripts --prefer-dist --optimize-autoloader

# Copy the rest of the project
COPY . .

EXPOSE 80

CMD ["php", "-S", "0.0.0.0:80", "-t", "."]
