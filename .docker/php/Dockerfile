FROM php:8.4-apache
# enable mod_rewrite
RUN a2enmod rewrite
# install needed libraries
RUN apt-get update \
    && apt-get -y --no-install-recommends install libfontconfig1 libxrender1 libxext6 zlib1g-dev libpng-dev libfreetype6-dev libjpeg62-turbo-dev zip unzip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/* 
# PHP extensions
RUN docker-php-ext-install pdo_mysql exif gd
# Enable xdebug for debugging & profiling
RUN pecl install xdebug-3.4.5 && docker-php-ext-enable xdebug gd

# Get composer binary and install dependencies to workdir
RUN curl -s https://getcomposer.org/installer | php && mv composer.phar /usr/local/bin/composer
COPY ./composer.json ./composer.lock /var/www/html
RUN php --ini
RUN composer install

# Create folder for compiled smarty templates and give write access to the container PHP user
RUN mkdir -p /var/www/html/templates/templates_c && \
    chown -R www-data:www-data /var/www/html/templates/templates_c && \
    chmod -R 775 /var/www/html/templates/templates_c
