#!/bin/sh
set -e

# 1. Esperar a que MySQL esté listo (tarda unos segundos en arrancar la primera vez)
echo "Esperando a la base de datos..."
until php -r "new PDO('mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT'), getenv('DB_USERNAME'), getenv('DB_PASSWORD'));" 2>/dev/null; do
    sleep 2
done

# 2. La primera vez se crea el .env y la clave de la aplicación
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate --force
fi

# 3. Crear las tablas y meter los datos iniciales
#    (los seeders comprueban lo que ya existe, así que no se duplica nada)
php artisan migrate --force
php artisan db:seed --force

echo "OpoTrack listo en http://localhost:8080"
exec "$@"