ARG PHP_VERSION=8.3.37
FROM php:${PHP_VERSION}-apache
RUN apt-get update && apt-get install -y --no-install-recommends \
    libonig-dev libzip-dev unzip git curl \
    && docker-php-ext-install mbstring zip bcmath opcache \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/start.sh /usr/local/bin/greece-start
RUN chmod +x /usr/local/bin/greece-start \
    && mkdir -p /var/www/public \
    && printf '<?php require "/var/www/html/index.php";\n' > /var/www/public/index.php
WORKDIR /var/www/html
CMD ["greece-start"]
