FROM php:8.4-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
    ffmpeg \
    libpng-dev \
    libjpeg62-turbo-dev \
    libwebp-dev \
    && docker-php-ext-install \
        mysqli \
        pdo \
        pdo_mysql \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Configure Apache document root
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

# Enable Apache URL rewriting
RUN a2enmod rewrite

# Create upload directories
RUN mkdir -p \
    /var/www/html/public/uploads/profile-pictures \
    /var/www/html/public/uploads/thumbnails \
    /var/www/html/public/uploads/uploads

# Copy default images
COPY app/public/uploads/profile-pictures/default.png /var/www/html/public/uploads/profile-pictures/
COPY app/public/uploads/thumbnails/default.png /var/www/html/public/uploads/thumbnails/

# Set ownership and permissions
RUN chown -R www-data:www-data /var/www/html/public/uploads \
    && chmod -R 775 /var/www/html/public/uploads
