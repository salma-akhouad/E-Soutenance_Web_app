# Stage 1 - Build the frontend the first image stage
FROM node:22 AS frontend

WORKDIR /app

COPY package.json package-lock.json ./

RUN npm ci

COPY . .

RUN npm run build

# Stage 2 - Laravel application the second image stage
FROM php:8.4-apache

WORKDIR /var/www/html

# Install system tools
RUN apt-get update && apt-get install -y unzip git \
    && rm -rf /var/lib/apt/lists/*

# Enable MySQL communication
RUN docker-php-ext-install pdo_mysql

# Enable URL rewriting
RUN a2enmod rewrite

# Configure Apache's public directory
RUN sed -i 's|/var/www/html|/var/www/html/public|g' \
    /etc/apache2/sites-available/000-default.conf

# Allow Laravel's .htaccess rules
RUN printf '%s\n' \
    '<Directory /var/www/html/public>' \
    '    AllowOverride All' \
    '    Require all granted' \
    '</Directory>' \
    > /etc/apache2/conf-available/laravel.conf

RUN a2enconf laravel

# Install Composer the third image stage
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy application
COPY . .

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Retrieve compiled frontend
COPY --from=frontend /app/public/build ./public/build

# Configure Laravel permissions
RUN mkdir -p storage/framework/sessions \
    storage/framework/views \
    storage/framework/cache/data \
    storage/logs \
    storage/app/private \
    storage/app/public \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

# HTTP port
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]
