FROM composer/composer:2-bin AS composer

FROM dunglas/frankenphp:1-php8.5-bookworm AS base

RUN apt update && apt -y install \
    unzip

RUN install-php-extensions \
    opcache \
    mbstring \
    intl \
    dom \
    ctype \
    curl \
    phar \
    openssl \
    xml \
    xmlwriter \
    simplexml \
    pdo

ENV LC_ALL=C.UTF-8

#
# Development
#

FROM base AS dev
ARG USER_ID=10001
ARG GROUP_ID=10001
ARG USER_NAME=appuser
ARG GROUP_NAME=appuser

RUN install-php-extensions \
    xdebug

COPY --from=composer /composer /usr/bin/composer

# Based on https://frankenphp.dev/docs/docker/#running-as-a-non-root-user
RUN \
	groupadd --gid ${GROUP_ID} ${GROUP_NAME}; \
	useradd -m --gid ${GROUP_ID} --uid ${USER_ID} ${USER_NAME}; \
	setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp; \
	chown -R ${USER_NAME}:${GROUP_NAME} /data/caddy; \
	chown -R ${USER_NAME}:${GROUP_NAME} /config/caddy
ENV HOME=/home/${USER_NAME}
USER ${USER_NAME}

COPY docker/dev/Caddyfile /etc/frankenphp/Caddyfile

#
# Production
#

FROM node:26 AS frontend-builder

WORKDIR /app

COPY package*.json ./
RUN npm install

COPY frontend ./frontend
COPY assets ./assets
COPY vite.config.js jsconfig.json ./

RUN npm run build:spa

FROM base AS prod-builder
COPY --from=composer /composer /usr/bin/composer
COPY .. /app
RUN --mount=type=cache,target=/tmp/cache \
    composer install --no-dev --no-progress --no-interaction --classmap-authoritative && \
    rm composer.lock composer.json

FROM base AS prod
ENV APP_ENV=prod
COPY docker/Caddyfile /etc/frankenphp/Caddyfile
COPY --from=prod-builder --chown=www-data:www-data /app /app
COPY --from=frontend-builder --chown=www-data:www-data /app/assets/build/spa /app/assets/build/spa
USER www-data
