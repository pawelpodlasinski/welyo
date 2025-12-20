ARG PHP_VERSION=8.3-fpm-alpine

FROM php:${PHP_VERSION} AS base

RUN apk add --no-cache icu-dev \
    && docker-php-ext-install intl

RUN mkdir -m 0777 -p /app/var/

WORKDIR /app

STOPSIGNAL SIGQUIT
EXPOSE 9000


FROM base AS builder

## Install composer
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer


FROM builder AS prod

COPY . /app
RUN composer install

ARG HELLO_MESSAGE='Hello world'
ENV HELLO_MESSAGE=${HELLO_MESSAGE}

## Remove composer binary
RUN rm /usr/local/bin/composer


FROM builder AS dev
## Install testing extensions, Xdebug or/and pcov
# RUN ...

##
ARG USER_ID
# Create group and user with specified IDs
RUN adduser -u ${USER_ID} -G www-data -D app-user
RUN chown -R app-user:www-data /app

USER app-user