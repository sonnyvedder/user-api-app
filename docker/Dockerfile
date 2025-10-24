FROM dunglas/frankenphp:php8.4

ENV SERVER_NAME=":80"

WORKDIR /var/www/html

COPY . /var/www/html

# add additional extensions here:
    RUN install-php-extensions \
	gd \
	intl \
    imap \
    bcmath \
    redis \
    curl \
    exif \
    hash \
    iconv \
    json \
    rdkafka \
    mbstring \
    mysqlnd \
    opcache \
    pdo_pgsql \
    pgsql \
    pcntl \
    pcre \
    sodium \
    xdebug \
    xml \
    libxml \
    zlib \
	zip

RUN apt update && apt install -y supervisor

RUN apt-get update \
    && DEBIAN_FRONTEND=noninteractive apt-get install -y --no-install-recommends \
    git \
    unzip \
    curl \
    librabbitmq-dev \
    libpq-dev

# Install Laravel dependencies using Composer.
# RUN curl -sS https://getcomposer.org/installer -o composer-setup.php && \
#     php composer-setup.php --install-dir=/usr/local/bin --filename=composer && \
#     rm composer-setup.php

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN git config --global --add safe.directory /var/www/html
RUN composer install --no-dev --optimize-autoloader

# Run migrations and seed the database
# Ensure the database is accessible at this point (e.g., via a 'depends_on' in docker-compose.yml)
RUN php artisan migrate --force
RUN php artisan db:seed --force

# Install L5 Swagger package & generate docs automatically
RUN composer require "l5-swagger/l5-swagger" && \
    php artisan vendor:publish --provider="L5Swagger\\L5SwaggerServiceProvider" --force && \
    php artisan l5-swagger:generate

RUN php artisan key:generate


COPY ./docker/php.ini /usr/local/etc/php/
COPY ./docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

EXPOSE 80

CMD ["supervisord", "-n", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
