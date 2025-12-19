ARG NGINX_VERSION=latest

FROM nginx:${NGINX_VERSION}

ARG APP_ENV=prod
COPY .docker/nginx/nginx.conf /etc/nginx/nginx.conf
COPY .docker/nginx/${APP_ENV}.conf /etc/nginx/conf.d/default.conf

WORKDIR /app
