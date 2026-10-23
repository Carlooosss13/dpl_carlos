FROM php:8.2-fpm-alpine

# Instalación de CADDY dentro del contenedor
RUN apk add --no-cache caddy

COPY . /var/www/html/

COPY Caddyfile /etc/caddy/Caddyfile

EXPOSE 8027

CMD ["sh", "-c", "php-fpm -D && caddy run --config /etc/caddy/Caddyfile --adapter caddyfile"]
