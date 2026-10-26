# Manual técnico — Sistema de Control de Programación Asistencial

Documentación técnica para instalación, operación y mantención del sistema de la DAS Talcahuano.

## 1. Arquitectura

- **Framework:** Laravel 12 (PHP 8.2), patrón MVC.
- **Vistas:** Blade con Bootstrap 5.3.3, Bootstrap Icons y Plus Jakarta Sans servidos localmente desde `public/vendor`.
- **Base de datos:** MySQL / MariaDB.
- **Reportes:** dompdf para PDF y maatwebsite/excel para Excel.
- **Autenticación:** sesiones de Laravel, guard `web`.
- **Autorización:** middleware `auth` + alias `admin`, reforzado con verificaciones en controladores.

No se usa Vite ni Tailwind en las vistas actuales; los assets se cargan directamente por `asset()`.

## 2. Requisitos e instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan serve
```

Variables relevantes de `.env`:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://programacion.das.local

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=usuario
DB_PASSWORD=clave

SESSION_DRIVER=database
```

En producción: `APP_DEBUG=false`, permisos de escritura sobre `storage/` y `bootstrap/cache/`, y document root del servidor apuntando a `public/`.

## 3. Rutas y autorización

Todas las rutas internas están dentro de `Route::middleware('auth')`. Las de administración están anidadas en `Route::middleware('admin')` (alias registrado en `bootstrap/app.php`).

| Ruta | Método | Acceso |
|---|---|---|
| `/` | GET | Público (login) |
| `/login` | POST | Público, con rate limit |
| `/dashboard` | GET | Autenticado (usuario es redirigido a mis consultas) |
| `/mis-consultas` | GET | Autenticado |
| `/asignacion-horas` | GET | Autenticado (admin ve todo; usuario solo lo propio) |
| `/perfil`, `/perfil/foto` | GET/PUT/POST | Autenticado |
| `/usuarios*` | GET/POST/PUT/PATCH | Administrador |
| `/roles` | GET | Administrador |
| `/configuracion` | GET/POST | Administrador |
| `/bitacora` | GET | Autenticado |
| `/exportar/pdf`, `/exportar/excel` | GET | Administrador |
| `/notificaciones*` | GET/POST | Administrador |

Defensa en profundidad: además del middleware, `UserController`, `ConsultaController`, `ExportacionController` y `ConfiguracionController` verifican el rol y responden `403` cuando corresponde.

### Login

- Credencial: correo + RUT (se prueba el valor tal cual y normalizado con `RutValido::formatear`).
- `RateLimiter`: 5 intentos fallidos por minuto, llave `email|ip`.
- Cuentas con `estado = false` no autentican, incluso con contraseña correcta.
- La contraseña inicial de un usuario nuevo es su RUT formateado (`UserController::store`).

## 4. Modelo de datos

| Tabla | Propósito |
|---|---|
| `usuarios` | Cuentas, rol (`Administrador`/`Usuario`), RUT, establecimiento, estado, foto |
| `establecimientos` | Centros de la red APS |
| `asignacion_horas` | Programación mensual: usuario, tarea, mes, año, horas programadas/ejecutadas, fecha límite |
| `consultas` | Requerimientos internos, prioridad, estado, asignación |
| `notificaciones` | Avisos por usuario, leída/no leída |
| `bitacoras` | Auditoría de acciones |
| `configuraciones` | Parámetros del sistema (clave/valor) |
| `sessions`, `cache`, `jobs` | Infraestructura Laravel |

Restricción relevante: `asignacion_horas` tiene índice único (`usuario_id`, `mes`, `anio`), por lo que hoy admite **una sola tarea por profesional y mes**. El catálogo de actividades (MI1) aún no está modelado.

### Migraciones

La base actual no se reconstruye desde cero con las migraciones versionadas: faltan las migraciones `CREATE` de `establecimientos`, `consultas` y algunas columnas de `usuarios`. Por eso:

- En un entorno existente: restaurar respaldo y luego `php artisan migrate`.
- No ejecutar `migrate:fresh` sobre una base con datos.
- Si se agrega una migración nueva, probarla primero en un entorno restaurado desde respaldo.

## 5. Semáforo y umbrales

Los umbrales se leen de `configuraciones` mediante `App\Models\Configuracion::umbrales()`:

| Clave | Valor inicial |
|---|---|
| `semaforo_umbral_amarillo` | 50 |
| `semaforo_umbral_verde` | 80 |

Reglas: `cumplimiento < amarillo` → rojo; `< verde` → amarillo; `>= verde` → verde. `Configuracion::umbrales()` sanea los valores para que rojo < amarillo < verde.

El dashboard y los badges por tarea usan los mismos umbrales. La pantalla `/configuracion` valida rango y relación entre ambos valores, y registra el cambio en la bitácora.

## 6. Exportaciones

`ExportacionController` acepta los filtros `establecimiento_id` (también `establecimiento` por compatibilidad), `mes` y `anio`. El dashboard envía esos filtros como query string en los enlaces de exportación.

- **PDF:** `resources/views/Exportaciones/cumplimiento-pdf.blade.php`, orientación horizontal, con tarea, usuario, establecimiento, horas, brecha y cumplimiento.
- **Excel:** `App\Exports\CumplimientoExport`, mismas columnas más período.

Ambas exportaciones exigen rol Administrador.

## 7. Notificaciones

`App\Services\MotorNotificaciones` genera tres tipos: tarea completada, por vencer y vencida. Se dispara:

- Al crear una asignación (`AsignacionHora::created`).
- Al actualizarla (`AsignacionHora::updated`).
- Al renderizar la barra superior o el menú lateral (`revisarVencimientos()`).

`DIAS_AVISO = 3` está fijado en el servicio. No hay envío de correo ni tarea programada; si se requiere evaluación diaria sin tráfico, agregar un comando y registrarlo en el scheduler.

## 8. Assets locales

| Recurso | Ubicación |
|---|---|
| Bootstrap CSS/JS | `public/vendor/bootstrap/` |
| Bootstrap Icons + fuentes | `public/vendor/bootstrap-icons/` |
| Plus Jakarta Sans | `public/vendor/fonts/` |

Las vistas referencian estos archivos con `asset('vendor/...')`. Al actualizar versiones, reemplazar los archivos y mantener las rutas relativas de las fuentes.

## 9. Respaldos

Antes de cambios de esquema o despliegues:

```bash
cd /ruta/al/proyecto
mkdir -p backups

mysqldump -u root -p laravel > "backups/das-db-$(date +%Y%m%d-%H%M%S).sql"
tar -czf "backups/das-proyecto-$(date +%Y%m%d-%H%M%S).tar.gz" \
  --exclude=vendor --exclude=node_modules --exclude=backups .
```

Restauración:

```bash
mysql -u root -p laravel < backups/das-db-AAAAMMDD-HHMMSS.sql
tar -xzf backups/das-proyecto-AAAAMMDD-HHMMSS.tar.gz
composer install
php artisan migrate
php artisan storage:link
```

Los respaldos incluyen `.env` y datos personales: almacenarlos fuera del repositorio y con acceso restringido.

## 10. Despliegue en Linux (DAS)

1. Copiar el proyecto y ejecutar `composer install --no-dev --optimize-autoloader`.
2. Configurar `.env` con credenciales de producción y `APP_DEBUG=false`.
3. Apuntar el virtual host a `public/`.
4. Permisos: `storage/` y `bootstrap/cache/` escribibles por el usuario del servidor web.
5. Ejecutar `php artisan storage:link`, `php artisan config:cache` y `php artisan route:cache`.
6. Verificar que `public/vendor/` esté presente (no depende de CDN).
7. Programar respaldos periódicos de base y `.env`.

## 11. Verificación y pruebas

```bash
php -l app/Http/Controllers/ExportacionController.php
php artisan route:list -v
php artisan test
```

Las pruebas automáticas actuales son las de ejemplo de Laravel. Para pruebas de acceso con base de datos, usar MySQL restaurado desde respaldo; la configuración de PHPUnit con SQLite no reconstruye el esquema completo.

## 12. Problemas conocidos

- `migrate:fresh` no genera la base completa (ver sección 4).
- Una tarea por profesional y mes (índice único).
- Sin serie histórica de 12 meses ni gráficos en el dashboard.
- Alertas de brecha (MI5) aún no configurables; solo reglas de plazo.
- KPI-2: 15 establecimientos registrados frente a 16 mencionados en el documento del proyecto.
- `app/Models/ExportacionController.php` es un archivo duplicado sin uso; se puede eliminar en una limpieza posterior.
