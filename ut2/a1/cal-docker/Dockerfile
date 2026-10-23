FROM php:8.2-fpm-alpine

# Instalación de Nginx dentro del contenedor
RUN apk add --no-cache nginx

COPY . /var/www/html/

# Configuración básica de Nginx para PHP-FPM
RUN cat << 'EOF' > /etc/nginx/http.d/default.conf
	server { 
    listen 8027;
    root /var/www/html;
    index index.php index.html;
    location / { 
        try_files $uri $uri/ /index.php?$query_string;
    }
    location ~ \.php$ {
        fastcgi_pass 127.0.0.1:9000; # PONER LA DE CLASE
        fastcgi_index index.php; 
        include fastcgi_params; 
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
EOF

ENV ENTORNO_DOCKER=true


EXPOSE 8027

CMD ["sh", "-c", "php-fpm -D && nginx -g 'daemon off;'"]
