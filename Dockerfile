FROM php:8.4-cli

# Install system libraries, Node.js/npm, and PHP extensions
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    nodejs \
    npm \
    libzip-dev \
    libxml2-dev \
    libcurl4-openssl-dev \
    libonig-dev \
    && docker-php-ext-install zip xml curl mbstring pdo bcmath \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Install PHP & Frontend dependencies and build Vite assets
RUN composer install --no-dev --optimize-autoloader
RUN npm install && npm run build

# Set permissions for Laravel storage & cache
RUN mkdir -p storage/framework/{sessions,views,cache} bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8080
CMD php artisan serve --host=0.0.0.0 --port=8080