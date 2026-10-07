# UT2-A1 - Implantación de arquitecturas web

## Descripción

En esta práctica he llevado a cabo el despliegue de una aplicación web programada en PHP, utilizando el servidor web Nginx y el procesador de scripts PHP-FPM.

Para el proyecto he desarrollado una calculadora interactiva que realiza los cálculos matemáticos esenciales: sumas, restas, multiplicaciones y divisiones.

He montado y verificado esta práctica en dos escenarios tecnológicos completamente distintos:

- Entorno nativo: He instalado Nginx y PHP-FPM directamente sobre mi sistema operativo Debian.
- Entorno dockerizado: He empaquetado y aislado la aplicación mediante el uso de contenedores Docker.

## Estructura del proyecto

```text
ut2/
└── a1/
    ├── calc_docker/
    │   ├── calculadora.png
    │   ├── Dockerfile
    │   ├── index.php
    │   └── styles.css
    ├── img/
    └── README.md
```

## Entorno nativo

Para el montaje en local he utilizado una distribución Debian GNU/Linux 12, junto con el servidor Nginx y la versión 8.4 de PHP-FPM.

URL: http://localhost

El encabezado que he configurado en este entorno es: **Calculadora en entorno nativo**.

## Entorno dockerizado

Para esta modalidad, he configurado la aplicación para que se ejecute de forma aislada dentro de un contenedor Docker que combina PHP 8.4 y Nginx.

Para construir la imagen del contenedor ejecuté el siguiente comando:

```bash
docker build -t calculadora-docker .
```

Posteriormente, inicié el contenedor con la siguiente instrucción:

```bash
docker run -d --name calculadora-docker -p 8026:80 calculadora-docker
```

URL: http://localhost:8026

El encabezado que he configurado en este entorno es: **Calculadora en entorno dockerizado**.

## Archivos principales

- **index.php:** Aquí he programado tanto la interfaz visual de usuario como la lógica matemática de la calculadora.
- **styles.css:** Fichero donde he definido las reglas de diseño y el aspecto visual de la aplicación.
- **calculadora.png:** Es el recurso gráfico que he integrado dentro de la interfaz.
- **Dockerfile:** El script de automatización donde he definido los pasos para crear la imagen Docker y acoplar Nginx con PHP-FPM.

## Puertos

| Entorno | URL | Puerto |
|---|---|---:|
| Nativo | http://localhost | 80 |
| Docker | http://localhost:8026 | 8026 |

## Resultado

He comprobado que la calculadora responde perfectamente y funciona sin errores tanto en mi instalación nativa de Debian como en el contenedor que he desplegado con Docker.
