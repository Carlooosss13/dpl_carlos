FROM php:8.2-fpm-alpine

# Instalación de CADDY dentro del contenedor
RUN apk add --no-cache caddy

COPY . /var/www/html/

# Configuración básica de Caddy para PHP-FPM
RUN cat << 'EOF' > /etc/caddy/Caddyfile
	:8000 {
  root * /var/www/html
  php_fastcgi 127.0.0.1:9000
  file_server
}
EOF

ENV ENTORNO_DOCKER=true


EXPOSE 8000

CMD ["sh", "-c", "php-fpm -D && caddy run --config /etc/caddy/Caddyfile --adapter caddyfile"]
