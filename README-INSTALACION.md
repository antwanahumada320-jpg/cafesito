# Cafesito — Paquete MOD-01 Usuarios

> **Rediseño completo** por **Antwan Ahumada**.  
> Tema cálido de cafetería (crema, caramelo y café oscuro).

## Qué contiene

| Ruta | Para qué |
| --- | --- |
| `app/Models/Role.php`, `app/Models/User.php` | Modelos y relaciones |
| `app/Http/Controllers/` | `HomeController`, `AuthController`, `DashboardController` |
| `database/migrations/` | Tabla `roles` + ampliación de `users` |
| `database/seeders/` | `RoleSeeder`, `UserSeeder`, `DatabaseSeeder` |
| `routes/web.php` | Rutas con `guest`, `auth` y `throttle:5,1` |
| `resources/views/` | Layout, login, dashboard, home y error 429 (nuevo diseño) |
| `public/css/cafesito.css` | Tema cálido de cafetería |
| `tests/Feature/` | Pruebas automáticas de MOD-01 |
| `baseDatos.sql`, `env-cafesito.txt` | SQL de bases/usuario y valores para `.env` |

## Instalación

```bash
# 1) Base de datos: ejecuta baseDatos.sql en phpMyAdmin / Workbench

# 2) Crear el proyecto Laravel
composer create-project laravel/laravel cafesito
cd cafesito
php artisan --version

# 3) Copiar este paquete encima
cp -R /RUTA/cafesito/{app,database,resources,routes,public,tests} .
```

4. Abre `.env` y deja los valores de `env-cafesito.txt` (MySQL, `APP_LOCALE=es`, sesión en base de datos y cifrada).  
   Importante: `APP_NAME="Cafesito"`

5. Zona horaria de Colombia: en `config/app.php` cambia `'timezone' => 'UTC'` por `'timezone' => 'America/Bogota'`.

6. Migrar y sembrar:

```bash
php artisan config:clear
php artisan migrate
php artisan db:seed
php artisan serve
```

## Créditos

Diseño y desarrollo del frontend: **Antwan Ahumada**
