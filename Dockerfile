
FROM composer:2 AS dependencias

WORKDIR /app

COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

COPY . .

RUN composer dump-autoload \
    --no-dev \
    --optimize \
    --classmap-authoritative


FROM node:24-alpine AS frontend

WORKDIR /app

COPY package.json package-lock.json ./

RUN npm ci

COPY resources ./resources
COPY public ./public
COPY vite.config.js ./
COPY tailwind.config.js ./
COPY postcss.config.js ./

RUN npm run build


FROM php:8.2-fpm-alpine AS aplicacion

WORKDIR /var/www/html

RUN apk add --no-cache \
        libpng \
        libjpeg-turbo \
        freetype \
        icu-libs \
        oniguruma \
        libzip \
        mysql-client \
    && apk add --no-cache --virtual .dependencias-compilacion \
        $PHPIZE_DEPS \
        freetype-dev \
        libjpeg-turbo-dev \
        libpng-dev \
        icu-dev \
        oniguruma-dev \
        libzip-dev \
    && docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
    && docker-php-ext-install \
        pdo_mysql \
        mbstring \
        intl \
        zip \
        gd \
        opcache \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del .dependencias-compilacion

COPY --from=dependencias /app /var/www/html
COPY --from=frontend /app/public/build /var/www/html/public/build

RUN mkdir -p \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
        public/imagenes/productos \
    && chown -R www-data:www-data \
        storage \
        bootstrap/cache \
        public/imagenes/productos \
    && chmod -R 775 \
        storage \
        bootstrap/cache \
    && chmod -R u+rwX,go+rX,go-w \
        public/imagenes/productos

USER www-data

EXPOSE 9000

CMD ["php-fpm"]
