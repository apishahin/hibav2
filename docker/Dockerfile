# Hiba — repeatable local environment.
#
# The XAMPP path (START-WINDOWS.bat) remains the supported one for the current
# delivery; this image exists so the project can also run on Linux/CI unchanged.
#
#   docker compose -f docker/docker-compose.yml up --build
#
# NOTE ON XAMPP USERS: you do not need this file. It is here so the project is
# not tied to one developer's machine.

FROM php:8.4-cli

# System libraries + PHP extensions Laravel needs for SQLite, images and zip.
RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip libzip-dev libpng-dev libonig-dev libsqlite3-dev \
        nodejs npm ca-certificates \
    && docker-php-ext-install pdo_sqlite mbstring gd zip pcntl \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Deterministic dependency resolution: lock files are the source of truth.
COPY composer.json composer.lock ./
RUN composer install --no-interaction --no-scripts --prefer-dist --no-progress

COPY package.json package-lock.json ./
RUN npm ci

COPY . .

RUN chmod +x docker/entrypoint.sh

EXPOSE 8000
ENTRYPOINT ["docker/entrypoint.sh"]
