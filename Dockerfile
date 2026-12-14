FROM php:8.1-apache

# Enable Apache mod_rewrite and mod_headers for .htaccess and Render proxy redirects
RUN a2enmod rewrite headers

# Install system dependencies and PHP extensions (PDO MySQL, MySQLi, GD for TCPDF, Zip for SimpleXLSX)
RUN apt-get update && apt-get install -y \
    ca-certificates \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql mysqli zip gd \
    && rm -rf /var/lib/apt/lists/*

# Configure PHP for production & TCPDF/output buffering compatibility
RUN { \
    echo "output_buffering = On"; \
    echo "display_errors = Off"; \
    echo "log_errors = On"; \
    echo "error_reporting = E_ALL & ~E_DEPRECATED & ~E_NOTICE"; \
    echo "upload_max_filesize = 10M"; \
    echo "post_max_size = 12M"; \
} > /usr/local/etc/php/conf.d/app.ini

# Allow .htaccess overrides in Apache and strip internal proxy port from Location headers on HTTPS
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
    && printf '\n<IfModule mod_headers.c>\n    Header always edit Location "^http://([^:/]+):[0-9]+/(.*)$" "https://$1/$2" "expr=%%{HTTP:X-Forwarded-Proto} == '\''https'\''"\n</IfModule>\n' >> /etc/apache2/apache2.conf

# Copy application files into Apache web root and Database SQL files for auto-initialization
COPY E-Insurance/Script/ /var/www/html/
COPY E-Insurance/MySQL/Database.sql /var/www/Database.sql
COPY E-Insurance/MySQL/Database.sqlite.sql /var/www/Database.sqlite.sql

# Ensure logo upload directory is writable by Apache
RUN mkdir -p /var/www/html/assets/media/logo \
    && chown -R www-data:www-data /var/www/html/assets/media/logo

EXPOSE 80

# Bind Apache to Render's dynamic $PORT (defaults to 80 locally)
CMD ["sh", "-c", "PORT=${PORT:-80}; sed -i \"s/Listen 80/Listen ${PORT}/g\" /etc/apache2/ports.conf && sed -i \"s/:80/:${PORT}/g\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
