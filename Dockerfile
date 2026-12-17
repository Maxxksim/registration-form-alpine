FROM node:24-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json ./

RUN npm ci

COPY . .

RUN npm run build

FROM dunglas/frankenphp:1-php8.4

WORKDIR /app

RUN install-php-extensions zip pdo_mysql gd intl

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./

RUN composer install --no-dev --no-scripts --no-autoloader

COPY . .

COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --optimize