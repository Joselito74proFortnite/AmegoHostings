FROM php:8.2-apache

# Instalamos el driver de MySQL para que PHP pueda hablar con la BBDD
RUN docker-php-ext-install pdo pdo_mysql

# Damos permisos a la carpeta de la web
RUN chown -R www-data:www-data /var/www/html
