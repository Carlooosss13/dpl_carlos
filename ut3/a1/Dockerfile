FROM nginx:1.24.0-bullseye

# Configurar repositorios para versiones antiguas/archivadas de Debian Bullseye si es necesario
RUN echo "deb http://archive.debian.org/debian/ bullseye main" > /etc/apt/sources.list && \
    echo "deb http://archive.debian.org/debian-security/ bullseye-security main" >> /etc/apt/sources.list && \
    apt-get -o Acquire::Check-Valid-Until=false update && \
    apt-get install -y --allow-unauthenticated \
    build-essential \
    libpcre3 \
    libpcre3-dev \
    libmagickwand-dev \
    git \
    wget
