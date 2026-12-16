FROM php:8.2-fpm-alpine

# Instalar Caddy dentro de la imagen de PHP
RUN apk add --no-cache caddy

# Copiar los archivos de la calculadora a la ruta /srv del contenedor
COPY index.php /srv/index.php
COPY style.css /srv/style.css
COPY calculadora.png /srv/calculadora.png
COPY Caddyfile /etc/caddy/Caddyfile

# Exponer el puerto de tu puesto de trabajo
EXPOSE 8027

# Arrancar PHP-FPM en segundo plano y Caddy en primer plano
CMD php-fpm -D && caddy run --config /etc/caddy/Caddyfile --adapter caddyfile
