# OpoTrack

<!-- Escribe aquí 2 o 3 frases con tus palabras: qué es OpoTrack y para quién es. -->
OpoTrack básicamente es una aplicación que sirve para ver tu progreso real en la oposición que te estés preparando. Va a servir para ver tus resultados de aprendizaje en los test y ver tus resultados en las pruebas físicas, y ver si vas evolucionando. Está dirigida a opositores.

Proyecto final del CFGS de Desarrollo de Aplicaciones Web (Ilerna, 1S2627).
Autor: David Del Coto Ramón.

## Tecnologías

- PHP 8.4 y Laravel 13
- MySQL 8
- Blade, Bootstrap 5 y Chart.js (compilados con Vite)
- JavaScript (fetch / AJAX)
- Docker y Docker Compose

## Instalación con Docker (recomendada)

Requisitos: Docker Desktop.

```bash
docker compose up --build
```

La primera vez tarda unos minutos. Cuando en la terminal aparezca
`OpoTrack listo en http://localhost:8080`, abre esa dirección en el navegador.

El contenedor crea solo las tablas y los datos iniciales (roles, preguntas,
pruebas físicas con sus baremos, administrador y usuario de demostración).

- Parar: `docker compose down`
- Parar y borrar la base de datos: `docker compose down -v`

## Instalación sin Docker

Requisitos: PHP 8.4, Composer, Node.js y MySQL.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

En el `.env`, configura la base de datos:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=opotrack
DB_USERNAME=root
DB_PASSWORD=tu_contraseña
APP_LOCALE=es
```

Crea la base de datos `opotrack` en MySQL y después:

```bash
php artisan migrate --seed
npm run dev
php artisan serve
```

La aplicación queda en `http://127.0.0.1:8000`.

## Usuarios de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@opotrack.test | admin1234 |
| Opositor (con datos de demostración) | demo@opotrack.test | demo1234 |

## Estructura principal

- `app/Http/Controllers`: controladores (los del administrador, en `Admin/`)
- `app/Models`: modelos Eloquent
- `database/migrations`: estructura de la base de datos
- `database/seeders`: datos iniciales y de demostración
- `resources/views`: vistas Blade
- `routes/web.php`: rutas de la aplicación
- `docker/` y `Dockerfile`: despliegue con Docker