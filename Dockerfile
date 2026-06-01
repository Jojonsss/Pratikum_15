FROM php:8.2-fpm

# Set working directory
WORKDIR /var/www

# Install system dependencies in stages
RUN apt-get update && apt-get install -y --no-install-recommends \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Install Composer
COPY --from=composer:2.6 /usr/bin/composer /usr/bin/composer

# Copy only composer files first for better layer caching
COPY composer.json composer.lock ./

# Install dependencies (without dev for production, remove --no-dev for dev)
RUN composer install --no-scripts --no-autoloader --prefer-dist

# Copy application files
COPY . .

# Create directories and set permissions
RUN mkdir -p /var/www/bootstrap/cache /var/www/storage && \
    chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache && \
    chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Generate autoload and run scripts
RUN composer dump-autoload --optimize

EXPOSE 9000
CMD ["php-fpm"]
