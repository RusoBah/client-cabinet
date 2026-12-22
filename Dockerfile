FROM node:24-alpine AS ui
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN VITE_API=/api/order npm run build

FROM php:8.5-cli AS backend
RUN apt-get update && apt-get install -y unzip && docker-php-ext-install pdo_mysql
WORKDIR /app
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.* ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts
FROM backend
COPY --from=ui /app/dist ./dist
COPY bootstrap bootstrap
COPY routes routes
COPY seed.php router.php ./
RUN mkdir -p bootstrap/cache storage/framework/views storage/logs
CMD ["sh","-c","php seed.php && exec php -S 0.0.0.0:8000 -t dist router.php"]
