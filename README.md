# Mi Blog — Blog en PHP y MySQL

Blog personal hecho desde cero: listado de entradas, página de detalle y un pequeño panel de administración con login para crear, editar y eliminar posts.

## Stack

- **PHP 5.6** + PDO (sin framework)
- **MySQL 5.6**
- **Bootstrap 3.3** + Font Awesome 4 (CDN)
- **jQuery 1.11**
- **Docker** (opcional, para correrlo hoy)

## Estructura

```
├── app/
│   ├── config.php       # Configuración y credenciales (desde .env)
│   ├── db.php           # Conexión PDO
│   ├── env.php          # Carga del archivo .env
│   ├── helpers.php      # escape, slugs, fechas
│   └── models/          # Post y User
├── admin/               # Panel: login + CRUD de entradas
├── views/               # header y footer compartidos
├── assets/              # CSS propio
├── blog.sql             # Dump de la base de datos (con datos de ejemplo)
├── index.php            # Listado de entradas
└── post.php             # Detalle de una entrada
```

## Configuración

```bash
cp .env.example .env
```

```env
DB_HOST=db
DB_NAME=blogdb
DB_USER=root
DB_PASS=
```

> Sin Docker usa `DB_HOST=127.0.0.1`. El dump `blog.sql` sí va en el repo.

## Correr con Docker

```bash
docker compose up -d --build
```

| Servicio   | URL                    |
|------------|------------------------|
| Blog       | http://localhost:8102/ |
| Admin      | http://localhost:8102/admin/ |
| phpMyAdmin | http://localhost:8103/ |
| MySQL      | localhost:3320         |

## Acceso al admin

- **Usuario:** `admin@blog.dev`
- **Contraseña:** `admin123`
