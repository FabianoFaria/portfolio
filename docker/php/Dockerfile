FROM laravelsail/php83-composer:latest

WORKDIR /var/www/backend

# Copy dependency manifests first — better layer caching
COPY composer.json composer.lock ./

# Install PHP dependencies without dev packages
RUN composer install --optimize-autoloader --no-dev --no-scripts

# Copy the rest of the application (after composer install, env is excluded via .dockerignore)
COPY . .

# Run post-install scripts now that full source is present
RUN composer run-script post-autoload-dump

# Set correct ownership on writable directories only
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Drop to non-root user for all subsequent commands and runtime
USER www-data

EXPOSE 9000
CMD ["php-fpm"]
