FROM php:8.2-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git curl libpng-dev libonig-dev libxml2-dev zip unzip nano mariadb-client

RUN apt-get update && apt-get install -y \
    librdkafka-dev \
    && pecl install rdkafka \
    && docker-php-ext-enable rdkafka

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:2.5 /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy all project files
COPY . .

# Install PHP dependencies (Laravel)
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# Copy environment file if not exists
RUN cp .env.example .env || true

# Generate Laravel app key
RUN php artisan key:generate || true

# Run migrations automatically (optional - good for dev, not prod)
RUN php artisan migrate --force || true

# Expose port
EXPOSE 8000

# Run Laravel server
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
