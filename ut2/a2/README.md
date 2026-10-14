# UT2-A1 - Implantación de arquitecturas web

## Descripción

En esta práctica he llevado a cabo el despliegue de una aplicación web programada en PHP, utilizando el servidor web **Caddy** y el procesador de scripts PHP-FPM.

Para el proyecto he desarrollado una calculadora interactiva que realiza los cálculos matemáticos esenciales: sumas, restas, multiplicaciones y divisiones.

He montado y verificado esta práctica en dos escenarios tecnológicos completamente distintos:

- **Entorno nativo:** He instalado Caddy y PHP-FPM directamente sobre mi sistema operativo Debian.
- **Entorno dockerizado:** He empaquetado y aislado la aplicación mediante el uso de contenedores Docker.

## Estructura del proyecto

```text
ut2/
└── a1/
    ├── calc_docker/
    │   ├── calculadora.png
    │   ├── Caddyfile
    │   ├── Dockerfile
    │   ├── index.php
    │   └── styles.css
    ├── img/
    └── README.md
```

## Entorno nativo

Para el montaje en local he utilizado una distribución Debian GNU/Linux 12, junto con el servidor web **Caddy** y la versión 8.2 de PHP-FPM.

A diferencia de otros servidores, Caddy se configura con un archivo simple llamado `Caddyfile`. Para este entorno nativo, la configuración utilizada para escuchar en el puerto 80 es la siguiente:

```text
:80 {
	root * /var/www/html
	php_fastcgi 127.0.0.1:9000
	file_server
}
```

URL: http://localhost:8000

El encabezado que he configurado en este entorno es: **Calculadora en entorno nativo**.

## Entorno dockerizado

Para esta modalidad, he configurado la aplicación para que se ejecute de forma aislada utilizando una imagen base de **Caddy** que se comunica con PHP 8.4.

Para construir la imagen del contenedor ejecuté el siguiente comando:

```bash
docker build -t calculadora_caddy .
```

Posteriormente, inicié el contenedor mapeando el puerto interno al puerto 8000 de la máquina anfitriona con la siguiente instrucción:

```bash
docker run -d --name calculadora_caddy -p 8000:80 calculadora-caddy
```

URL: http://localhost:8000

El encabezado que he configurado en este entorno es: **Calculadora en entorno dockerizado**.

## Archivos principales

- **index.php:** Aquí he programado tanto la interfaz visual de usuario como la lógica matemática de la calculadora.
- **styles.css:** Fichero donde he definido las reglas de diseño y el aspecto visual de la aplicación.
- **calculadora.png:** Es el recurso gráfico que he integrado dentro de la interfaz.
- **Caddyfile:** El archivo de configuración donde indico a Caddy cómo enrutar las peticiones web y cómo procesar los archivos PHP mediante FastCGI.
- **Dockerfile:** El script de automatización donde he definido los pasos para crear la imagen Docker, instalar PHP-FPM junto a Caddy y copiar los archivos del proyecto.

## Puertos

| Entorno | URL | Puerto |
|---|---|---:|
| Nativo | http://localhost:8000 | 8000 |
| Docker | http://localhost:8000 | 8000 |

## Resultado

He comprobado que la calculadora responde perfectamente y funciona sin errores de procesamiento de scripts tanto en mi instalación nativa de Debian con Caddy como en el contenedor que he desplegado con Docker, accediendo en ambos casos a través del puerto 8000.
