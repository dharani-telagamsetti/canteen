FROM php:8.0-apache
RUN docker-php-ext-install mysqli

# Copy backend and frontend into the Apache document root
COPY backend /var/www/html/backend
COPY frontend/student /var/www/html/student
COPY frontend/admin /var/www/html/admin

EXPOSE 80
