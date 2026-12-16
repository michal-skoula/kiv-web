# syntax=docker/dockerfile:1
#
# Production image: Apache + mod_php serving public/ only, running as www-data.
# Self-contained: `docker run -p 127.0.0.1:8080:8080 <image>` is enough, and the
# demo database is created on first start.
#
# Multi-arch: docker buildx build --platform linux/amd64,linux/arm64 .
# The asset and Composer stages produce arch-independent files, so they run on the
# build machine's own platform ($BUILDPLATFORM) and only the runtime stage is per-arch.

ARG PHP_VERSION=8.5
ARG NODE_VERSION=24

# --- 1. Front-end assets: Tailwind build and the map libraries ---------------
FROM --platform=$BUILDPLATFORM node:${NODE_VERSION}-bookworm-slim AS assets
WORKDIR /build

COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund --loglevel=error

# Tailwind scans these for class names (see the @source lines in public/styles.css).
COPY public/ public/
COPY src/Views/ src/Views/

# Same steps as `composer build`.
RUN mkdir -p public/vendor \
 && cp node_modules/leaflet/dist/leaflet.js \
       node_modules/maplibre-gl/dist/maplibre-gl.js \
       node_modules/@maplibre/maplibre-gl-leaflet/leaflet-maplibre-gl.js \
       public/vendor/ \
 && ./node_modules/.bin/tailwindcss -i public/styles.css -o public/output.css --minify


# --- 2. Composer dependencies, production only -------------------------------
# The composer image has PHP 8.5 with pdo_sqlite, sqlite3 and fileinfo but not
# pcntl. pcntl is only needed at runtime (installed in stage 3), and Composer's
# runtime platform check only looks at the PHP version, so skipping it here is safe.
FROM --platform=$BUILDPLATFORM composer:2 AS vendor

WORKDIR /build
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist \
        --no-interaction --no-progress --ignore-platform-req=ext-pcntl

COPY core/ core/
COPY src/ src/
RUN composer dump-autoload --no-dev --optimize --no-interaction


# --- 3. Runtime --------------------------------------------------------------
FROM php:${PHP_VERSION}-apache AS runtime

# pdo_sqlite, sqlite3 and fileinfo ship with the official image; pcntl doesn't.
RUN docker-php-ext-install -j"$(nproc)" pcntl

ENV APP_DIR=/var/www/app \
    DB_PATH=database/database.sqlite \
    PHP_SESSION_COOKIE_SECURE=0

# PHP settings and the Apache site. Apache listens on 8080 so it can run as www-data.
COPY docker/php.ini "$PHP_INI_DIR/conf.d/zz-app.ini"
COPY docker/apache.conf /etc/apache2/sites-available/app.conf
RUN a2dissite 000-default \
 && a2ensite app \
 && sed -i 's/^Listen 80$/Listen 8080/' /etc/apache2/ports.conf \
 && sed -i -e 's/^ServerTokens .*/ServerTokens Prod/' \
           -e 's/^ServerSignature .*/ServerSignature Off/' \
           /etc/apache2/conf-available/security.conf

WORKDIR /var/www/app

# Application code is owned by root and read-only for the web server.
COPY composer.json ./
COPY core/ core/
COPY src/ src/
COPY db/ db/
COPY --from=vendor /build/vendor/ vendor/
COPY --from=assets /build/public/ public/

# The only places www-data may write: the database directory, storage/ and the
# .env file that the entrypoint generates on each start. Named volumes mounted
# over database/ and storage/ inherit this ownership on first use.
RUN mkdir -p database storage/uploads storage/logs \
 && touch .env \
 && chown www-data:www-data database storage storage/uploads storage/logs .env

COPY --chmod=755 docker/entrypoint.sh /usr/local/bin/app-entrypoint
COPY --chmod=755 docker/app-db.sh /usr/local/bin/app-db

USER www-data
EXPOSE 8080

HEALTHCHECK --interval=30s --timeout=5s --start-period=30s --retries=3 \
    CMD php -r 'exit(@file_get_contents("http://127.0.0.1:8080/login") === false ? 1 : 0);'

ENTRYPOINT ["app-entrypoint"]
CMD ["apache2-foreground"]
