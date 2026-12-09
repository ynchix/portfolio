FROM php:8.4-apache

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
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Point Apache document root to Laravel's public folder
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Install dependencies and build frontend assets
RUN composer install --no-dev --optimize-autoloader
RUN npm install && npm run build

# Set permissions for Apache user (www-data)
RUN mkdir -p storage/framework/{sessions,views,cache} bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 80