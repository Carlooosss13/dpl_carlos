# UT2-A1 - Implantación de arquitecturas web

## Descripción

Proyecto práctico centrado en el despliegue de un sitio web en PHP combinando las tecnologías de Nginx junto con PHP-FPM.

El sistema programado es una calculadora digital diseñada para procesar operaciones aritméticas estándar: adición, sustracción, producto y cociente.

La infraestructura se ha montado e implementado bajo dos metodologías independientes:

- Entorno nativo: Instalación directa de Nginx y PHP-FPM sobre el sistema operativo Debian.
- Entorno dockerizado: Empaquetado y aislamiento de la aplicación mediante contenedores Docker.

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

Para la configuración local se ha empleado la distribución Debian GNU/Linux 12, coordinada con Nginx y la versión 8.4 de PHP-FPM.

URL: http://localhost

El encabezado visible en pantalla es: **Calculadora en entorno nativo**.

## Entorno dockerizado

El servicio se levanta a través de una instancia de Docker configurada con PHP 8.4 y el servidor Nginx.

Generación de la imagen:

```bash
docker build -t calculadora-docker .
```

Puesta en marcha del contenedor:

```bash
docker run -d --name calculadora-docker -p 8026:80 calculadora-docker
```

URL: http://localhost:8026

El encabezado visible en pantalla es: **Calculadora en entorno dockerizado**.

## Archivos principales

- **index.php:** Almacena la maquetación visual y el código lógico para los cálculos.
- **styles.css:** Define la apariencia, colores y diseño de la interfaz gráfica.
- **calculadora.png:** Elemento visual utilizado como recurso en la aplicación.
- **Dockerfile:** Fichero de instrucciones para crear la imagen e integrar Nginx con PHP-FPM.

## Puertos

| Entorno | URL | Puerto |
|---|---|---:|
| Nativo | http://localhost | 80 |
| Docker | http://localhost:8026 | 8026 |

## Resultado

El software responde de manera óptima y sin errores tanto en el servidor Debian local como dentro del contenedor Docker.
