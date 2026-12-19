FROM php:8.2-apache

# Install PostgreSQL driver (for Supabase / PostgreSQL)
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

# Copy PHP backend source code
COPY . /var/www/html/

EXPOSE 80

