# Documentación — Sistema de Control de Inventario

| Documento | Para qué sirve |
| --- | --- |
| [Manual_Instalacion_Docker.pdf](Manual_Instalacion_Docker.pdf) | **Instalación recomendada.** Instala todo el sistema con Docker (app, MySQL y HTTPS) en pocos comandos. |
| [Manual_Instalacion_Laragon.docx](Manual_Instalacion_Laragon.docx) | Instalación alternativa en Windows con Laragon (sin Docker). |

## Resumen rápido (Docker)

Requisitos: Windows 10/11 con [Docker Desktop](https://www.docker.com/products/docker-desktop), [mkcert](https://github.com/FiloSottile/mkcert) y la IP fija del servidor. El detalle completo, con capturas de configuración, HTTPS para celulares, respaldos y solución de problemas, está en el manual en PDF.

```bash
git clone -b CambiosDT https://github.com/ChrisraaaLopez/Sistema_Inventario_SS.git
cd Sistema_Inventario_SS

copy .env.docker.example .env.docker      # en Linux/Mac: cp
# editar .env.docker: APP_URL, SERVER_NAME, contraseñas y RUN_SEED=true (solo la primera vez)

docker compose build
docker compose run --rm --no-deps --entrypoint php app artisan key:generate --show
# pegar la clave en APP_KEY dentro de .env.docker

# generar el certificado con mkcert y copiarlo a docker/certs/
#   inventario.pem  e  inventario-key.pem   (ver sección 6 del manual)

docker compose up -d
```

Después del primer arranque, poner `RUN_SEED=false` en `.env.docker` y ejecutar `docker compose up -d`.

## Archivos de Docker en la raíz del proyecto

| Archivo | Función |
| --- | --- |
| `Dockerfile` | Imagen de la aplicación (Apache + PHP 8.3 + Laravel) |
| `docker-compose.yml` | Contenedores `app`, `db` (MySQL 8) y `proxy` (Caddy/HTTPS) |
| `.env.docker.example` | Plantilla de configuración (copiar a `.env.docker`, que **no** se sube a Git) |
| `.dockerignore` | Archivos que no entran a la imagen |
| `docker/entrypoint.sh` | Migraciones, `storage:link` y optimización al arrancar |
| `docker/apache.conf`, `docker/php.ini` | Ajustes de Apache y PHP (subida de PDF de hasta 8 MB) |
| `docker/Caddyfile` | Configuración del proxy HTTPS |
| `docker/certs/` | Certificados de mkcert (**no** se suben a Git) |
| `docker/respaldo.bat`, `docker/respaldo.sh` | Respaldo de la base de datos y los archivos subidos |
