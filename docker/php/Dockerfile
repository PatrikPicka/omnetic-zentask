# PHP 8.5.12 FPM on Alpine — the patch release the project is pinned to (see _documents/decisions.md).
FROM php:8.5.12-fpm-alpine AS base

RUN apk add --no-cache icu-libs libpq libzip fcgi \
 && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS icu-dev postgresql-dev libzip-dev linux-headers \
# OPcache is part of PHP itself since 8.5 (no separate extension to install).
 && docker-php-ext-install -j"$(nproc)" intl pdo_pgsql zip \
 && apk del .build-deps

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY docker/php/php.ini /usr/local/etc/php/conf.d/zz-zentask.ini
COPY docker/php/php-fpm.conf /usr/local/etc/php-fpm.d/zz-zentask.conf
COPY --chmod=755 docker/php/entrypoint.sh /usr/local/bin/zentask-entrypoint

WORKDIR /var/www/api
ENV COMPOSER_ALLOW_SUPERUSER=1 \
    DOCUMENTS_DIR=/var/www/_documents

ENTRYPOINT ["zentask-entrypoint"]
CMD ["php-fpm"]

HEALTHCHECK --interval=10s --timeout=3s --start-period=120s --retries=3 \
  CMD SCRIPT_NAME=/ping SCRIPT_FILENAME=/ping REQUEST_METHOD=GET cgi-fcgi -bind -connect 127.0.0.1:9000 || exit 1

# --- dev: sources are bind-mounted from ./api, the entrypoint installs vendors and migrates on start ----------------
FROM base AS dev

# --- prod: self-contained image, no dev dependencies, runs as www-data -------------------------------------------
FROM base AS prod
ENV APP_ENV=prod APP_DEBUG=0
# docker/php/Dockerfile.dockerignore keeps local env files, var/, vendor/ and tests out of the image.
COPY api/ /var/www/api/
COPY _documents/ /var/www/_documents/
RUN composer install --no-dev --optimize-autoloader --classmap-authoritative --no-interaction --no-scripts \
 && composer dump-env prod \
 && APP_SECRET=build-only php bin/console cache:warmup \
 && mkdir -p var/sessions \
 && chown -R www-data:www-data var
USER www-data
