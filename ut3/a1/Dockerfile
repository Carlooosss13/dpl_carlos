FROM nginx:latest

# Instalar dependencias para compilar y procesar imágenes dentro del contenedor
RUN apt-get update && apt-get install -y \
    build-essential \
    libpcre3 \
    libpcre3-dev \
    libmagickwand-dev \
    git \
    wget

# Compilar el módulo (puedes copiar los fuentes o repetir el proceso de compilación aquí)
# O alternativamente, compilar en local y copiar el archivo .so compilado directamente:
# COPY objs/ngx_small_light_module.so /etc/nginx/modules/

# Copiar configuración de NGINX, certificados y la aplicación web
COPY nginx.conf /etc/nginx/nginx.conf
COPY . /usr/share/nginx/html/
