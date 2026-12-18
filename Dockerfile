
# Use PHP with Apache
FROM php:8.2-apache

# Install MySQL PDO support and enable Apache rewrite
RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite

# Copy the website into Apache's web directory
COPY . /var/www/html/

# Set appropriate file permissions
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
