# Manual técnico — Sistema de Control de Programación Asistencial

Documentación técnica para instalación, operación y mantención del sistema de la DAS Talcahuano.

## 1. Arquitectura

- **Framework:** Laravel 12 (PHP 8.2), patrón MVC.
- **Vistas:** Blade con Tailwind CSS para el layout principal (dashboard, usuarios, asignación) y Bootstrap 5.3.3 con Bootstrap Icons para los módulos heredados; assets servidos localmente.
- **Base de datos:** MySQL / MariaDB.
- **Reportes:** dompdf para PDF y maatwebsite/excel para Excel.
- **Autenticación:** sesiones de Laravel, guard `web`.
- **Autorización:** middleware `auth` + alias `admin`, reforzado con verificaciones en controladores.

Tailwind se compila a `public/css/app.css`; los assets se cargan directamente por `asset()`.

## 2. Requisitos e instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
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

DAS_ADMIN_EMAIL=admin@das.cl
DAS_ADMIN_PASSWORD=CambiarEstaClave
```

`DAS_ADMIN_*` solo se usa al ejecutar `db:seed` para crear la primera cuenta administradora; si ya existe un administrador o falta `DAS_ADMIN_EMAIL`, el seeder no crea nada.

En producción: `APP_DEBUG=false`, permisos de escritura sobre `storage/` y `bootstrap/cache/`, y document root del servidor apuntando a `public/`.

## 3. Rutas y autorización

Todas las rutas internas están dentro de `Route::middleware('auth')`. Las de administración están anidadas en `Route::middleware('admin')` (alias registrado en `bootstrap/app.php`).

| Ruta | Método | Acceso |
|---|---|---|
| `/` | GET | Público (login) |
| `/login` | POST | Público, con rate limit |
| `/dashboard` | GET | Autenticado (usuario es redirigido a mis consultas) |
| `/mis-consultas` | GET | Autenticado |
| `/mi-agenda` | GET | Autenticado (solo la agenda propia, lectura) |
| `/registro-diario` | GET/POST | Autenticado (registro diario de horas en las tareas propias) |
| `/registro-diario/{registro}` | DELETE | Autenticado (solo registros propios del mes en curso; ajeno → 404) |
| `/asignacion-horas` | GET | Autenticado (admin ve todo; usuario solo lo propio) |
| `/asignacion-horas/{asignacionHora}/registrar-horas` | POST | Autenticado (solo tareas propias; ajena → 404) |
| `/programacion-anual` | GET/POST | Administrador |
| `/agendas`, `/agendas/{agenda}` | GET/POST/DELETE | Administrador (listado, alta multi-día, borrado de un bloque) |
| `/agendas/profesional/{usuario}` | PUT | Administrador (edita todos los bloques del período en un solo envío) |
| `/agendas/exportar`, `/agendas/plantilla`, `/agendas/importar` | GET/POST | Administrador (CSV/XLSX) |
| `/agendas/importar-das` | POST | Administrador (planilla semanal de la DAS) |
| `/perfil`, `/perfil/foto` | GET/PUT/POST | Autenticado |
| `/perfil/password` | PUT | Autenticado (cambio de la contraseña propia) |
| `/usuarios/{usuario}/restablecer-password` | PATCH | Administrador (deja la contraseña igual al RUT) |
| `/usuarios*` | GET/POST/PUT/PATCH | Administrador |
| `/roles` | GET | Administrador |
| `/configuracion` | GET/POST | Administrador |
| `/bitacora` | GET | Autenticado |
| `/exportar/pdf`, `/exportar/excel` | GET | Administrador |
| `/notificaciones*` | GET/POST | Autenticado (cada usuario ve y marca solo sus avisos) |
| `/alertas` | GET | Administrador |
| `/alertas/{regla}`, `/alertas/evaluar` | PUT/POST | Administrador |

Defensa en profundidad: además del middleware, `UserController`, `ConsultaController`, `ExportacionController`, `ConfiguracionController`, `NotificacionController`, `AlertaController`, `ProgramacionAnualController` y `AgendaController` verifican el rol y responden `403` cuando corresponde.

### Login

- Credencial: correo + RUT (se prueba el valor tal cual y normalizado con `RutValido::formatear`).
- `RateLimiter`: 5 intentos fallidos por minuto, llave `email|ip`.
- Cuentas con `estado = false` no autentican, incluso con contraseña correcta.
- La contraseña inicial de un usuario nuevo es su RUT formateado (`UserController::store`); se guarda con `Hash::make`.
- `UserController::cambiarPassword` (`PUT /perfil/password`): valida la contraseña actual (acepta el RUT con o sin puntos), la nueva entre 8 y 100 caracteres con confirmación, distinta del RUT y de la actual. Los errores van al bag `password`.
- `UserController::restablecerPassword` (`PATCH /usuarios/{usuario}/restablecer-password`, solo administrador): vuelve a dejar la contraseña como el RUT. El observer de bitácora registra «Contraseña: Actualizada» sin mostrar el valor.
- El RUT se valida con la regla `RutValido` (dígito verificador) y se guarda siempre con `RutValido::formatear()` (`12345678-9`); en formularios se limita a 12 caracteres.

## 4. Modelo de datos

| Tabla | Propósito |
|---|---|
| `usuarios` | Cuentas, rol (`Administrador`/`Usuario`), RUT, establecimiento, estado, foto |
| `establecimientos` | Centros de la red APS |
| `tipos_actividad` | Clasificación del catálogo (consulta médica, prestación preventiva, capacitación, etc.) |
| `actividades` | Catálogo de actividades: tipo, código único, nombre único, establecimiento opcional y estado activo |
| `asignacion_horas` | Programación mensual: usuario, actividad del catálogo, mes, año, horas programadas/ejecutadas, fecha límite |
| `agendas` | Bloques por usuario, mes y año: actividad, día de la semana o fecha puntual, hora inicio/fin, cupos y observación opcional |
| `registros_horas` | Registro diario de horas: usuario, tarea (`asignacion_hora_id`), fecha, horas y comentario opcional. La suma de sus filas por tarea se refleja en `asignacion_horas.horas_ejecutadas` |
| `consultas` | Metas mensuales de consultas por usuario (nombre, meta, realizadas); se administran desde Usuarios y se muestran en Mis consultas. No se conecta con `asignacion_horas` |
| `notificaciones` | Avisos por usuario, leída/no leída |
| `reglas_alerta` | Reglas del motor de alertas: clave, tipo, parámetros JSON y estado activo |
| `alertas_generadas` | Historial de alertas disparadas: regla, referencia, período, valores y estado del correo |
| `bitacoras` | Auditoría de acciones |
| `configuraciones` | Parámetros del sistema (clave/valor) |
| `sessions`, `cache`, `jobs` | Infraestructura Laravel |

Restricción relevante: `asignacion_horas` tiene índice único (`usuario_id`, `actividad_id`, `mes`, `anio`), por lo que un profesional puede tener **varias actividades distintas en el mismo mes**, pero no la misma actividad duplicada. `actividad_id` es obligatorio (FK `restrictOnDelete`).

Agendas: `agendas` tiene índice único (`usuario_id`, `anio`, `mes`, `dia_semana`, `hora_inicio`) y valida en el controlador que dos bloques del mismo profesional no se superpongan (`hora_inicio`/`hora_fin`). El alta acepta varios días (`dias[]`) con actividad, horario y cupos propios por día (`horario[dia][actividad_id|hora_inicio|hora_fin|cupos]`) y crea un bloque por día en una transacción: si un día se superpone, no se guarda ninguno. La edición es **por profesional y período**: `PUT /agendas/profesional/{usuario}` recibe `anio`, `mes` y `bloques[]` (cada uno con `id` opcional, `dia_semana`, `actividad_id`, `hora_inicio`, `hora_fin` y `cupos`) y, en una transacción, actualiza los bloques con `id` propio, crea los que llegan sin `id` y elimina los del período que no vienen en el envío. La validación cubre hora de término posterior a la de inicio, solapes entre los bloques del envío (por día), actividades activas y que cada bloque pertenezca al profesional. Los cambios se aplican con `save()`/`delete()` sobre los modelos para que el observer registre la auditoría. Las horas y cupos del mes se calculan con `Agenda::ocurrenciasEnMes()`, `duracionHoras()` y `horasDelMes()`, sin guardar totales. La exportación (CSV con BOM y separador `;`) respeta los filtros de período y profesional; la importación comparte el lector de CSV/XLSX de `UserController` (`IOFactory`, `str_getcsv`, encabezados normalizados), resuelve RUT y actividad por nombre, omite bloques existentes y reporta errores con número de línea. Los cambios, exportaciones e importaciones de agenda se auditan con `BitacoraObserver` (módulo «Agendas»).

Agenda DAS: `AgendaDasController@importar` recibe `usuario_id`, `mes`, `anio`, `archivo` (XLSX/XLS/ODS) y `reemplazar`. `App\Services\PlantillaAgendaDas` lee la planilla con PhpSpreadsheet:
- busca la fila con los días de la semana;
- toma la actividad bajo cada día y la hora de la columna izquierda (fracción de día de Excel o texto `HH:MM`);
- separa jornadas por filas en blanco;
- agrupa los cupos seguidos de la misma actividad: `hora_fin` es el inicio del grupo siguiente; para el último grupo, el último intervalo con tope en 13:00 o 17:00;
- normaliza nombres (minúsculas, sin tildes) y une variantes a distancia de Levenshtein ≤ 2.

Las actividades que no existen se crean con el tipo `otra` y un código `AG-...` único. La nota de la columna derecha queda en `agendas.observacion` (migración `2026_11_26_120000_add_observacion_to_agendas_table`). Los bloques se crean semanales (`fecha` nula) en una transacción. Sin `reemplazar`, cualquier choque con la agenda existente del período cancela la carga; con `reemplazar`, se eliminan antes los bloques del período, uno por uno para que la bitácora los registre. Prueba: `tests/Feature/AgendaDasTest.php` con la planilla de ejemplo `tests/Fixtures/agenda_das_ejemplo.xlsx`.

Catálogo (MI1):
- `actividades.establecimiento_id` nulo significa que la actividad está disponible en toda la red; si tiene valor, solo se ofrece a usuarios de ese establecimiento (`Actividad::disponibleEn()`).
- `actividades.activo` oculta la actividad del formulario de asignación sin borrar el historial (`scopeActivas()`).
- `codigo` y `nombre` son únicos; `tipo_actividad_id` clasifica para reportes y filtros futuros.
- Datos iniciales: `CatalogoActividadesSeeder` (7 tipos y 11 actividades base). La migración `2026_10_27_120200_...` creó actividades a partir de los nombres libres existentes y reasignó las filas previas sin pérdida; `2026_10_27_120500_...` eliminó la columna `nombre` de `asignacion_horas`.

### Migraciones

Las migraciones reconstruyen el esquema completo en una base vacía. Las piezas que antes se creaban a mano quedaron cubiertas por migraciones de reconciliación:

- `2026_10_27_110000_create_establecimientos_table` — crea el catálogo si no existe.
- `2026_09_24_175513_create_consultas_table` — crea la tabla base si no existe (en instalaciones históricas se omite).
- `2026_10_29_120000_add_email_and_establecimiento_id_to_usuarios_table` — agrega correo y establecimiento con FK si faltan.
- `2026_10_29_120100_add_horas_to_consultas_table` — agrega horas programadas/ejecutadas si faltan.
- `2026_11_12_120000_create_agendas_table` — crea los bloques de agenda con sus claves foráneas e índices.
- `2026_11_12_130000_drop_establecimiento_from_agendas_table` — quita el establecimiento del bloque (el campo se eliminó del módulo).
- `2026_11_18_100000_create_registros_horas_table` — crea el registro diario de horas (FK a `usuarios` y `asignacion_horas` con borrado en cascada, índice `usuario_id`+`fecha`).

Reglas de operación:

- **Entorno nuevo:** `php artisan migrate --seed`.
- **Entorno existente:** restaurar respaldo y luego `php artisan migrate`; las migraciones condicionales no recrean tablas ni columnas.
- No ejecutar `migrate:fresh` sobre una base con datos.
- El sembrado crea 15 establecimientos (el KPI-2 pide 16; falta confirmar el restante con la DAS), 7 tipos de actividad, 11 actividades y, si se configura `DAS_ADMIN_EMAIL`, la cuenta administradora inicial.

## 5. Semáforo y umbrales

Los umbrales se leen de `configuraciones` mediante `App\Models\Configuracion::umbrales()`:

| Clave | Valor inicial |
|---|---|
| `semaforo_umbral_amarillo` | 50 |
| `semaforo_umbral_verde` | 80 |

Reglas: `cumplimiento < amarillo` → rojo; `< verde` → amarillo; `>= verde` → verde. `Configuracion::umbrales()` sanea los valores para que rojo < amarillo < verde.

El dashboard y los badges por tarea usan los mismos umbrales. La pantalla `/configuracion` valida rango y relación entre ambos valores, y registra el cambio en la bitácora.

Los indicadores del dashboard (`resources/views/dashboard.blade.php`) se calculan sobre las asignaciones que pasan los filtros: cobertura de establecimientos (con al menos una asignación / total), cobertura de profesionales (usuarios con rol `Usuario` con asignación / total de usuarios `Usuario`), horas programadas/ejecutadas, brecha y ranking por establecimiento. El ranking ordena primero los centros con datos, de menor a mayor cumplimiento, y deja al final los que no tienen programación en el período.

**Criterio de brecha:** `brecha = horas_programadas − horas_ejecutadas`. Un valor positivo indica horas programadas no ejecutadas (déficit); uno negativo indica ejecución por sobre lo programado. El mismo criterio se usa en dashboard, PDF, Excel y `MotorAlertas`.

El panel de atención prioritaria usa los umbrales del semáforo para listar brechas urgentes (tareas incompletas bajo el umbral amarillo) y `MotorNotificaciones::diasAviso()` para la ventana de vencimiento (regla `tarea_por_vencer`, 3 días por defecto). Muestra hasta cinco tareas por bloque y compara las fechas en la zona `America/Santiago`.

### Registro de horas del trabajador

El trabajador registra sus horas de dos formas; ambas suman en `asignacion_horas.horas_ejecutadas` y dejan una fila en `registros_horas`:

- **Por tarea:** `AsignacionHorasController@registrarHoras` (botón **Registrar horas** en Asignación de Tareas). Acepta de 0,5 a 24 h por vez, solo en tareas propias, sin superar las horas pendientes, y guarda la fila con la fecha de hoy.
- **Registro diario:** `RegistroDiarioController` (`/registro-diario`).
  - `index`: tareas del mes de la fecha elegida, resumen del mes (cada tarea cuenta como máximo lo programado), registros del día, historial del mes agrupado por día y sugerencia de horas según la agenda (`Agenda::duracionHoras()` de los bloques de ese día, por actividad).
  - `store`: recibe `fecha`, `horas[asignacion_id]` y `comentario`. Valida que la fecha no sea futura ni de un mes anterior, que las tareas sean del usuario (si no, 404), que cada tarea sea del mes de la fecha, que no se supere lo pendiente, tramos de 15 minutos y un máximo de `RegistroDiarioController::MAX_HORAS_DIA` (24) por día sumando lo ya registrado. Guarda todo en una transacción y actualiza cada tarea con `save()`, para que actúen la bitácora y el aviso de tarea completada.
  - `destroy`: quita un registro propio del mes en curso y descuenta sus horas de la tarea.

Después de registrar, ambos caminos llaman a `MotorNotificaciones::revisarMesCumplido($usuarioId, $mes, $anio)`.

El semáforo personal de **Mis consultas** (`MisConsultasController::semaforoPersonal()`) usa el mismo criterio: suma `min(horas_ejecutadas, horas_programadas)` por tarea, compara con los umbrales de `Configuracion::umbrales()` y muestra el avance esperado a la fecha (día del mes ÷ días del mes).

## 6. Exportaciones

`ExportacionController` acepta los filtros `establecimiento_id` (también `establecimiento` por compatibilidad), `mes` y `anio`. El dashboard envía esos filtros como query string en los enlaces de exportación y muestra el panel **Exportar reporte** inmediatamente bajo el formulario de filtros.

- **PDF:** `resources/views/Exportaciones/cumplimiento-pdf.blade.php`, orientación horizontal. Replica las columnas de la tabla del dashboard (usuario, RUT, establecimiento, tarea, período, horas programadas, horas ejecutadas y estado) y agrega brecha (`programadas − ejecutadas`) y porcentaje de cumplimiento. El estado se calcula con los umbrales del semáforo vigentes.
- **Excel:** `App\Exports\CumplimientoExport`, columnas usuario, establecimiento, actividad, tipo de actividad, mes, año, horas programadas/ejecutadas, brecha (`programadas − ejecutadas`) y cumplimiento.

Ambas exportaciones incluyen todas las asignaciones activas del filtro (la tarea se lee de `actividad`) y exigen rol Administrador.

## 7. Motor de alertas y notificaciones

Las alertas se definen en la tabla `reglas_alerta` y se editan desde `/alertas` (solo administrador). Cada regla tiene `clave`, `nombre`, `tipo`, `parametros` (JSON) y `activa`.

| Clave | Tipo | Parámetros | Regla |
|---|---|---|---|
| `tarea_por_vencer` | `por_vencer` | `dias` (1–30, por defecto 3) | Avisa cuando una tarea pendiente está a N días o menos de su `fecha_limite` |
| `tarea_vencida` | `vencida` | — | Avisa cuando una tarea pendiente ya pasó su `fecha_limite` |
| `brecha_mensual` | `brecha_mensual` | `umbral` (1–100, por defecto 20) | Avisa por cada profesional cuya brecha de horas del período alcanza el umbral |
| `establecimiento_bajo` | `establecimiento_bajo` | `umbral` (1–100, por defecto 50) | Avisa por cada establecimiento cuyo cumplimiento del período queda bajo el umbral |
| `sin_ejecucion` | `sin_ejecucion` | `meses` (1–12, por defecto 2) | Avisa por cada profesional con N meses cerrados con horas programadas y 0 ejecutadas |

Dos servicios se reparten la evaluación:

- **`App\Services\MotorNotificaciones`** — reglas de plazo (`por_vencer`, `vencida`) y aviso de tarea completada. Se dispara al crear/actualizar una `AsignacionHora` y al renderizar la barra superior o el menú lateral. Lee `dias` y los indicadores `activa` de `tarea_por_vencer` y `tarea_vencida`; si una regla está inactiva, no genera ese tipo.
- **Avisos al trabajador** (`MotorNotificaciones`): al dueño de la tarea le llegan `asignada` («Nueva tarea asignada», también al reasignar), `aviso_semana` («Queda una semana», 7 días o menos) y `por_vencer` («Tu tarea está por vencer», con los días de la regla `tarea_por_vencer`). Se crean con `firstOrCreate` por usuario, tipo y tarea.
- **Mes cumplido** (`MotorNotificaciones::revisarMesCumplido`): cuando la suma de `min(ejecutadas, programadas)` de las tareas del mes alcanza el total programado, crea `mes_cumplido` para el trabajador (referencia `cumplimiento_mensual`, id `AAAAMM`) y para cada administrador activo (referencia `mes_cumplido_AAAAMM`, id del trabajador). Es una sola vez por mes: quitar y volver a registrar horas no repite el aviso. Devuelve `true` solo cuando el aviso del trabajador es nuevo, para mostrar el mensaje en pantalla.
- **`App\Services\MotorAlertas`** — reglas de brecha (`brecha_mensual`, `establecimiento_bajo`, `sin_ejecucion`). Evalúa solo reglas activas y omite los tipos de plazo.
- **`App\Services\RegistroAlertas`** — deja cada alerta nueva en `alertas_generadas` y decide si corresponde enviar correo.

Período evaluado por las reglas de brecha: el mes anterior si tiene asignaciones; si no, el mes en curso desde el día 20. `sin_ejecucion` revisa los N meses cerrados anteriores al mes en curso.

Cada aviso se crea con `firstOrCreate` por administrador, tipo y referencia (`brecha_mensual_AAAA_M`, `establecimiento_bajo_AAAA_M`, `sin_ejecucion_AAAA_M`), por lo que reevaluar no duplica notificaciones. Solo se notifica a cuentas con `rol = Administrador` y `estado = true`. El historial (`alertas_generadas`) se registra una sola vez por aviso nuevo, con la referencia (`tipo#origen#id`), período, valor, umbral y estado del correo (`sin_correo`, `sin_configurar`, `sin_destinatarios`, `enviado`, `error`).

### Historial y envío por correo

- El correo solo se envía en evaluaciones explícitas: `php artisan alertas:evaluar` o el botón **Evaluar ahora**. La revisión al abrir páginas y al crear/editar tareas registra el aviso en el sistema, pero no envía correo.
- El canal se configura en `/configuracion` con `alertas_correo_activo` y `alertas_correo_destinatarios` (direcciones separadas por comas, punto y coma o espacios; cada una se valida). Si la lista está vacía se usan los correos de las cuentas `Administrador` activas.
- El mensaje usa `App\Mail\AlertaMail` y la vista `emails.alerta`, con la configuración `MAIL_*` del `.env`. Con `MAIL_MAILER=log` queda en `storage/logs/laravel.log`.
- `/alertas` muestra el historial (últimas 25 alertas), el total generado, el estado del canal con sus destinatarios y la fecha de la última evaluación.

### Evaluación programada

```bash
php artisan alertas:evaluar
```

El comando ejecuta `MotorAlertas::evaluar('programada', true)` y `MotorNotificaciones::revisarVencimientos(true, true)`, guarda la fecha y el origen de la última evaluación e informa cuántas notificaciones nuevas creó. Está registrado en `routes/console.php` como tarea diaria a las 07:00 (`America/Santiago`). En el servidor debe existir la entrada de cron de Laravel; sin ella la evaluación diaria no ocurre:

```cron
* * * * * cd /ruta/al/proyecto && php artisan schedule:run >> /dev/null 2>&1
```

El botón **Evaluar ahora** de `/alertas` hace lo mismo con origen `manual` y muestra cuántos correos salieron. La carga de `/notificaciones` y de los menús también revisa vencimientos, pero sin enviar correo. No hay notificación push.

### Zona horaria

La base de datos guarda los timestamps en **UTC** (`config/app.php`); la hora de Chile se aplica al mostrar datos, al calcular vencimientos y al programar tareas (`America/Santiago`). No cambies `app.timezone` sin migrar los registros existentes.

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
8. Agregar al cron del servidor `* * * * * cd /ruta/al/proyecto && php artisan schedule:run >> /dev/null 2>&1` para la evaluación diaria de alertas. Comprobar con `php artisan schedule:list`.
9. Tras desplegar, ejecutar `php artisan migrate` (crea las tablas y siembra las 5 reglas iniciales). Usar `php artisan db:seed` solo para cargar el catálogo base o la cuenta administradora inicial.

## 11. Verificación y pruebas

```bash
php -l app/Http/Controllers/ExportacionController.php
php -l app/Services/MotorAlertas.php
php artisan route:list -v
php artisan schedule:list
php artisan alertas:evaluar
php artisan test
```

`alertas:evaluar` es idempotente: la segunda ejecución seguida debe informar 0 notificaciones nuevas. Para probar el acceso, entrar como administrador a `/alertas` (200) y como usuario estándar (403).

Las pruebas automáticas incluyen `tests/Feature/CharterVerificacionTest.php`, que cubre la matriz anual de programación, la carga de 12 meses y los bloques de semáforo por profesional y brecha de prestaciones del dashboard; `tests/Feature/RegistroDiarioTest.php`, que cubre la vista del registro diario, el registro en varias tareas, el rechazo de horas sobre lo pendiente y de días futuros, tareas y registros ajenos (404), el aviso de mes cumplido (trabajador y administrador, una sola vez) y que el registro por tarea quede también en el diario; y `tests/Feature/AgendaTest.php`, que cubre alta multi-día con horario propio por día, rechazo total cuando un día se superpone, horas inválidas de un día, edición completa por profesional (actualizar un día, agregar otro y eliminar el que no viene en el envío, sin tocar otros períodos), rechazo de solapes sin guardar, borrado de un bloque, permisos, disponibilidad de la actividad, cálculo de horas por ocurrencias, exportación CSV, plantilla e importación con omisión de bloques existentes y reporte de filas inválidas. Usan SQLite en memoria (`phpunit.xml`), por lo que no tocan la base operativa.

## 12. Problemas conocidos

- La agenda usa un supuesto funcional pendiente de validar con la DAS: bloques semanales recurrentes por mes con actividad y cupos. No genera automáticamente tareas en `asignacion_horas` ni descuenta horas ejecutadas; el cálculo de horas del mes incluye todos los días de la semana del período, sin descontar feriados.
- Una tarea por profesional, actividad y mes (índice único).
- Dos bloques de agenda del mismo profesional no pueden superponerse el mismo día; el control se hace en el controlador y se refuerza con un índice único por hora de inicio.
- El envío de alertas por correo es opcional y depende de la configuración `MAIL_*`; no hay notificación push. La evaluación diaria requiere cron con `schedule:run`.
- KPI-2: 15 establecimientos registrados frente a 16 mencionados en el documento del proyecto. Falta que la contraparte DAS confirme el establecimiento restante; no se debe inventar para no distorsionar los indicadores.
- La brecha de prestaciones usa la meta mensual vigente de cada consulta, porque las consultas no guardan período histórico.
