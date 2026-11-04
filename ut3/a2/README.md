# UT3-A2. Administración de un servidor web con Caddy


### 1. Situación planteada

Empresa Atlántica necesita publicar distintos contenidos desde un único servidor web. El servidor ya tiene Caddy instalado. Tu tarea consiste en configurar los sitios, las rutas, los permisos y el acceso restringido utilizando exclusivamente los contenidos y directivas trabajados en clase.


### 2. Archivos proporcionados y ubicación obligatoria

Se proporciona una carpeta `site/` con los contenidos que necesitarás: páginas HTML, hojas de estilo, documentos TXT, un CSV e imágenes SVG.

Debes copiar **todo el contenido de `site/`** (no la carpeta `site` como subdirectorio) a:

```
/home/dpl_alumno/dpl_alumno/ut3/a2
```

La estructura final debe quedar así:

```text
/home/dpl_alumno/dpl_alumno/ut3/a2/
├── www/
│   ├── index.html
│   ├── estilos.css
│   ├── noticias/                 # (no se utiliza; las noticias tienen raíz propia)
│   └── ...
├── noticias/
│   ├── index.html
├── documentacion/
│   ├── index.html
│   ├── manual1.txt
│   ├── manual2.txt
│   └── inventario.csv
├── recursos/
│   ├── software/
│   └── imagenes/
└── privado/
    ├── index.html
    └── informe.txt
```

**Importante:** la estructura real incluida en el paquete es la que debes respetar. Compruébala con `tree /home/dpl_alumno/dpl_alumno/ut3/a2`.

El fichero de configuración que debes editar es, obligatoriamente:

```text
/etc/caddy/Caddyfile
```

Antes de modificarlo, realiza una copia de seguridad:

```bash
sudo cp /etc/caddy/Caddyfile /etc/caddy/Caddyfile.backup
```

### 3. Preparación del entorno

1. Copia los contenidos proporcionados a `/home/dpl_alumno/dpl_alumno/ut3/a2`.
2. Comprueba que están todos los directorios y archivos.
3. Identifica el usuario con el que se ejecuta Caddy.
4. Comprueba los permisos de `/home`, `/home/dpl_alumno`, `/home/dpl_alumno/ut3` y del directorio de la práctica.

Caddy debe poder atravesar los directorios padre y leer los archivos publicados. Configura los permisos necesarios sin conceder permisos de escritura innecesarios. No cambies la ubicación solicitada de los archivos.

### 4. Escenario y tareas

La empresa necesita publicar los siguientes servicios:

| Nombre DNS | Puerto | Contenido |
|---|---:|---|
| `www.empresa.test` | 80 | Portal corporativo |
| `noticias.empresa.test` | 80 | Noticias |
| `documentacion.empresa.test` | 80 | Documentación |
| `privado.empresa.test` | 80 | Área privada protegida |
| `estado.empresa.test` | 8081 | Mensaje de estado |

### Apartado 1. Hosts virtuales 

Configura tres sitios independientes:

- `www.empresa.test` debe servir el contenido de `/home/dpl_alumno/dpl_alumno/ut3/a2/www`.
- `noticias.empresa.test` debe servir el contenido de `/home/dpl_alumno/dpl_alumno/ut3/a2/noticias`.
- `documentacion.empresa.test` debe servir el contenido de `/home/dpl_alumno/dpl_alumno/ut3/a2/documentacion`.

Requisitos:

1. Cada sitio debe tener su propia raíz.
2. Cada dominio debe mostrar una página diferente.
3. No debes copiar los contenidos de un sitio a otro.
4. Utiliza `root` y `file_server`.

### Apartado 2. Publicación de documentación mediante rutas 

Además del dominio propio de documentación, la empresa quiere consultar los manuales desde el portal corporativo.

Configura:

```text
http://www.empresa.test/manuales/
```

para que sirva el contenido de:

```text
/home/dpl_alumno/dpl_alumno/ut3/a2/documentacion/
```

Requisitos:

1. Utiliza `handle_path`.
2. No crees un directorio `manuales` dentro de `www`.
3. Debe mostrarse el `index.html` de documentación.
4. Deben funcionar los enlaces a `manual1.txt`, `manual2.txt` e `inventario.csv`.

### Apartado 3. Repositorio de recursos y listado de directorios 

Publica el directorio de recursos en:

```text
http://www.empresa.test/descargas/
```

La ruta física será:

```text
/home/dpl_alumno/dpl_alumno/ut3/a2/recursos/
```

Requisitos:

1. Utiliza `file_server browse`.
2. Deben aparecer los directorios `software` e `imagenes`.
3. Se debe poder navegar por ambos directorios y descargar sus archivos.
4. No crees una página HTML que enumere manualmente los archivos.

### Apartado 4. Equivalencia de `alias` 

La empresa quiere acceder directamente a las imágenes mediante:

```text
http://www.empresa.test/imagenes/
```

El contenido debe obtenerse de:

```text
/home/dpl_alumno/dpl_alumno/ut3/a2/recursos/imagenes/
```

Requisitos:

1. Utiliza `handle_path`.
2. No modifiques la estructura de directorios proporcionada.
3. Comprueba el acceso a `imagen1.svg` y `imagen2.svg`.
4. Explica brevemente por qué se utiliza `handle_path` en lugar de `handle`.

### Apartado 5. Protección del área privada 

Publica el directorio:

```text
/home/dpl_alumno/dpl_alumno/ut3/a2/privado/
```

mediante:

```text
http://privado.empresa.test
```

Requisitos:

1. Protege el sitio mediante autenticación básica.
2. El usuario debe llamarse `empleado`.
3. Genera el hash de la contraseña mediante `caddy hash-password`.
4. No escribas la contraseña en texto plano en el `Caddyfile`.
5. Comprueba que sin credenciales no se accede al contenido.
6. Comprueba que con credenciales correctas se muestra `index.html` y se puede consultar `informe.txt`.

Para las pruebas puedes utilizar una contraseña de laboratorio. No reutilices contraseñas personales.

### Apartado 6. Cambio del puerto de escucha

Configura un sitio para:

```text
http://estado.empresa.test:8081
```

Al acceder debe mostrarse exactamente el mensaje:

```text
Servidor de información de la empresa operativo
```

Requisitos:

1. Define el puerto en la dirección del site block.
2. Comprueba que responde en el puerto 8081.
3. Comprueba que no se sirve este mensaje en el puerto 80.

### 5. Configuración de nombres en el cliente

Para resolver los nombres de dominio en el laboratorio, añade en el archivo `/etc/hosts` del equipo cliente las entradas correspondientes a la dirección IP del servidor Debian.

Debes incluir:

- `www.empresa.test`
- `noticias.empresa.test`
- `documentacion.empresa.test`
- `privado.empresa.test`
- `estado.empresa.test`

No es necesario instalar ni configurar un servidor DNS.

Si realizas las pruebas desde la propia máquina Debian, puedes utilizar `curl` y las opciones adecuadas para enviar el encabezado `Host` o resolver cada nombre contra la IP local.

### 6. Validación y aplicación de cambios

Cada vez que modifiques el `Caddyfile`, sigue este procedimiento:

1. Formatea el fichero con `caddy fmt`.
2. Valida la configuración con `caddy validate`.
3. Si la validación es correcta, recarga Caddy con `systemctl reload`.

No reinicies el servicio sin necesidad. Si la validación falla, corrige el error antes de recargar.

### 7. Pruebas finales obligatorias

Realiza y documenta estas comprobaciones:

| Prueba | Resultado esperado |
|---|---|
| `www.empresa.test` | Portal corporativo |
| `noticias.empresa.test` | Página de noticias |
| `documentacion.empresa.test` | Página de documentación |
| `www.empresa.test/manuales/` | Índice de documentación |
| `www.empresa.test/descargas/` | Listado de recursos |
| `www.empresa.test/imagenes/imagen1.svg` | Imagen SVG |
| `privado.empresa.test` sin credenciales | Acceso no autorizado |
| `privado.empresa.test` con credenciales | Área privada visible |
| `estado.empresa.test:8081` | Mensaje de estado |

### 8. Entrega

Entrega en la tarea de Moodle:

1. El fichero `/etc/caddy/Caddyfile`.
2. Las capturas de las pruebas solicitadas en un archivo `README.md`

**No se evaluará únicamente que las páginas funcionen.** Debes ser capaz de explicar las directivas utilizadas, la relación entre las rutas URL y las rutas físicas, y los permisos que necesita el proceso Caddy.
