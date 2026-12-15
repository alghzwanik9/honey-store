FROM php:8.4-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    libicu-dev \
    nginx \
    supervisor \
    nodejs \
    npm \
    jpegoptim \
    optipng \
    pngquant \
    gifsicle \
    webp

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip calendar

# Configure and install intl
RUN docker-php-ext-configure intl \
    && docker-php-ext-install intl

# Get Composer 2 and pnpm
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN npm install -g pnpm@12.6.0

# Set working directory
WORKDIR /var/www

# Copy existing application directory contents with www-data ownership
COPY --chown=www-data:www-data . /var/www

# Install composer dependencies and publish Filament assets
RUN composer install --no-interaction --optimize-autoloader --no-dev \
    && php artisan filament:assets

# Install JS dependencies with pnpm & Build Assets
RUN pnpm install --frozen-lockfile && pnpm run build

# PHP, Nginx & Supervisor Configuration
COPY .docker/php.ini /usr/local/etc/php/conf.d/custom.ini
COPY .docker/nginx.conf /etc/nginx/sites-available/default
COPY .docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Create startup script
COPY start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

# Expose port
EXPOSE 8080

# Start command
CMD ["/usr/local/bin/start.sh"]
