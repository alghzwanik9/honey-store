FROM node:22-bookworm-slim AS node

FROM php:8.2-fpm-bookworm

# Install system dependencies
RUN apt-get update && apt-get install -y --no-install-recommends \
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
    jpegoptim \
    optipng \
    pngquant \
    gifsicle \
    webp \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-configure intl \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip intl

# Copy Composer and Node.js 22 runtime
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY --from=node /usr/local/bin /usr/local/bin
COPY --from=node /usr/local/lib/node_modules /usr/local/lib/node_modules

WORKDIR /var/www

# Copy application source
COPY --chown=www-data:www-data . /var/www

# Install PHP dependencies (production)
RUN composer install --no-interaction --optimize-autoloader --no-dev

# Build frontend assets with Node 22 + Vite 8 + Tailwind v4, then drop node_modules
RUN npm ci && npm run build && rm -rf node_modules

# Ensure runtime ownership for built assets and writable dirs
RUN chown -R www-data:www-data /var/www/public/build /var/www/storage /var/www/bootstrap/cache

# Nginx configuration
COPY .docker/nginx.conf /etc/nginx/sites-available/default

# Startup script
COPY start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

EXPOSE 8080

CMD ["/usr/local/bin/start.sh"]
