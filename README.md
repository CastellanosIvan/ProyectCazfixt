# CazFixt

E-commerce y taller de reparación de dispositivos móviles para Tuxtla Gutiérrez, Chiapas. El sistema combina un catálogo público de refacciones y herramientas con un panel privado por roles (Administrador, Empleado y Cliente), ventas, bitácoras AAA.

## Tecnologías

| Componente | Versión / detalle |
|---|---|
| PHP | 8.2 o superior (probado con 8.3.6) |
| Laravel | 11.x |
| Base de datos | MySQL 8 (también funciona con SQLite para pruebas) |
| Vistas | Blade + Bootstrap 5.3 por CDN |
| Gráficas | Chart.js 4 por CDN |
| Diagrama ER | Mermaid 10 por CDN |
| Pruebas | PHPUnit 11 |

No se usan Breeze, Jetstream, Fortify, Sanctum ni Passport. La autenticación y el registro son manuales.

## Requisitos

- PHP 8.2+ con las extensiones `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd` o `imagick` (para validar dimensiones de imágenes), `curl` y `zip`.
- Composer 2.
- MySQL 8 (o SQLite).
- Un servidor web (Apache/Nginx) o `php artisan serve`.

## Instalación rápida

```bash
composer install
# Si no existe .env, créalo desde .env.example:
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

El proyecto usa SQLite por defecto para ejecutarse sin configurar MySQL. Si necesitas MySQL, cambia `DB_CONNECTION` a `mysql` en `.env` y completa `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`.

La aplicación queda disponible en `http://127.0.0.1:8000`.

## Usuarios de demostración

Todos usan la contraseña `Password123`.

| Correo | Rol | Nombre |
|---|---|---|
| admin@cazfixt.test | Administrador | Juan López Núñez |
| empleado@cazfixt.test | Empleado | Mario Sánchez |
| cliente@cazfixt.test | Cliente | Cliente Demo |
| maria@cazfixt.test | Cliente | María Hernández |
| pedro@cazfixt.test | Cliente | Pedro Martínez |

## Roles y permisos

| Acción | Administrador | Empleado | Cliente |
|---|:---:|:---:|:---:|
| Catálogo público, contacto y páginas informativas | Sí | Sí | Sí |
| Dashboard personal (compras, productos, ventas propias) | Sí | Sí | Sí |
| Panel comercial (todas las ventas, métricas globales) | Sí | Sí | No |
| Publicar productos | Sí | Sí | No |
| Editar/eliminar producto | Todos | Solo los propios | No |
| Crear categorías | Sí | Sí | No |
| Editar/eliminar categorías | Todas | Solo las propias | No |
| Registrar ventas | Sí | Sí | No (puede comprar desde el catálogo) |
| Vender a terceros (elegir cliente) | Sí | Sí | No |
| Ver todas las ventas | Sí | Sí | Sólo sus propias compras |
| Gestionar usuarios | Sí | Solo editar clientes | No |
| Ver bitácoras AAA | Sí | No | No |

Todas las reglas viven en Policies y Gates (`app/Policies`, `app/Providers/AppServiceProvider.php`); los controladores y las vistas usan `authorize()`, `can:` y `@can`, sin condicionales por rol.

## Estructura relevante

```
app/
  Enums/Rol.php                  Roles del sistema
  Http/Controllers/              Controladores (Auth, Perfil, Dashboard, CRUD)
  Http/Requests/                 Validación con FormRequest
  Models/                        Usuario, Categoria, Producto, Venta
  Policies/                      Reglas de autorización
  Providers/AppServiceProvider   Policies, gates y paginación Bootstrap
  Support/Bitacora.php           Bitácoras AAA en canales de log
database/
  migrations/                    Esquema completo
  factories/  seeders/           Datos de demostración
resources/views/                 Blade (layouts, auth, dashboard, CRUD, páginas)
routes/web.php                   Rutas con middleware can:
lang/es/                         Mensajes de validación en español
tests/Feature/CazFixtTest.php    Pruebas de roles, ventas y validaciones
docs/GUIA_COMPLETA.md            Guía de implementación paso a paso
```

## Pruebas

```bash
php artisan test
```

La suite usa SQLite en memoria (`phpunit.xml`) y cubre páginas públicas, login, permisos por rol, publicación de productos, descuento de existencias al vender y validaciones.

## Bitácoras AAA

Los eventos se registran en canales independientes dentro de `storage/logs/`:

- `autenticacion.log`: accesos, cierres de sesión y cambios de contraseña.
- `productos.log`: altas, ediciones y bajas de productos.
- `ventas.log`: ventas registradas.
- `contacto.log`: mensajes del formulario público.

Solo el Administrador puede consultarlas desde `/bitacoras`.

## Licencia

MIT.
