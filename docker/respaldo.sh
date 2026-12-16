#!/bin/sh
# Respaldo del Sistema de Inventario (Docker) para Linux/Mac
set -e
cd "$(dirname "$0")/.."
DEST="${RESPALDO_DIR:-$HOME/respaldos}/$(date +%Y%m%d_%H%M)"
mkdir -p "$DEST"
docker compose exec -T db sh -c 'mysqldump -uroot -p"$MYSQL_ROOT_PASSWORD" --single-transaction inventario' > "$DEST/inventario.sql"
docker cp inventario_app:/var/www/html/storage/app/public "$DEST/archivos"
find "${RESPALDO_DIR:-$HOME/respaldos}" -mindepth 1 -maxdepth 1 -type d -mtime +30 -exec rm -rf {} +
echo "Respaldo creado en $DEST"
