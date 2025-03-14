FROM php:8.2-apache
RUN apt-get update && apt-get install -y git zip
RUN docker-php-ext-install pdo pdo_mysql
COPY ./script /var/www/html
WORKDIR /var/www/html/Config
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer update && composer install
WORKDIR ../
ARG USER
ARG PASSWORD
ARG DATABASE
ARG HOST
ENV USER=$USER \
    PASSWORD=$PASSWORD \
    DATABASE=$DATABASE \
    HOST=$HOST
RUN a2enmod rewrite
RUN a2enmod actions
RUN service apache2 restart
EXPOSE 8383
ENTRYPOINT ["php","-S","0.0.0.0:8383","index.php"]
