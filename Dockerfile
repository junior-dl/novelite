# Use an official PHP image with Composer preinstalled
FROM composer:2.7 AS build

WORKDIR /app

# Copy everything to container
COPY . .

# Install Laravel dependencies
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
RUN php artisan key:generate --force

# ---- Production runtime ----
FROM php:8.2-cli

WORKDIR /app
COPY --from=build /app /app

# Expose the port that Laravel will use
EXPOSE 8000

# Start Laravel using artisan serve
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
