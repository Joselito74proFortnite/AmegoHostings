FROM php:8.2-apache

RUN docker-php-ext-install mysqli pdo_mysql && docker-php-ext-enable mysqli pdo_mysql

# Instalamos Node.js y NPM
RUN curl -sL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# Configuramos el directorio de trabajo
WORKDIR /var/www/html/Proyecto-DAW/frontend

# Exponemos el puerto de Vite
EXPOSE 5173
