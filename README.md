# Sistema de Control de Programación Asistencial — DAS Talcahuano

Aplicación web para monitorear el cumplimiento de la programación asistencial de la red APS de Talcahuano: compara horas programadas versus ejecutadas por profesional y establecimiento, calcula brechas y muestra el estado mediante un semáforo.

Proyecto de práctica profesional — Ingeniería de Ejecución en Informática, IT UCSC Sede Talcahuano, semestre 2-2026.

## Stack

- **Backend:** PHP 8.2 + Laravel 12
- **Base de datos:** MySQL / MariaDB
- **Frontend:** Blade + Tailwind CSS (layout principal) + Bootstrap 5.3.3 y Bootstrap Icons (módulos heredados), servidos localmente
- **Reportes:** `barryvdh/laravel-dompdf` (PDF) y `maatwebsite/excel` (Excel)
- **Servidor objetivo:** Linux en infraestructura DAS Talcahuano

## Requisitos

- PHP >= 8.2 con `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`
- Composer
- MySQL 8 / MariaDB 10.4 o superior

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configurar la base de datos en `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

Luego:

```bash
php artisan storage:link
php artisan migrate --seed
php artisan serve
```

La aplicación queda disponible en `http://127.0.0.1:8000`.

### Cuenta administradora inicial

`php artisan db:seed` crea el catálogo de establecimientos y actividades. Para crear la primera cuenta administradora, definir en `.env`:

```env
DAS_ADMIN_NOMBRE=Administrador
DAS_ADMIN_APELLIDO=DAS
DAS_ADMIN_RUT=11111111-1
DAS_ADMIN_USUARIO=admin
DAS_ADMIN_EMAIL=admin@das.cl
DAS_ADMIN_PASSWORD=CambiarEstaClave
```

Si no se define `DAS_ADMIN_EMAIL`, el sembrado omite la cuenta y avisa por consola. Si ya existe algún administrador, no crea otro.

### Base de datos desde cero y base existente

Las migraciones versionadas reconstruyen el esquema completo en una base vacía, incluidos `establecimientos`, `consultas` y las columnas de `usuarios` que antes se creaban a mano.

- **Entorno nuevo:** `php artisan migrate --seed`.
- **Entorno existente:** restaurar el respaldo y ejecutar `php artisan migrate`; las migraciones de reconciliación detectan las tablas/columnas ya presentes y no las recrean.
- **Nunca** ejecutar `migrate:fresh` sobre una base con datos.

Los respaldos contienen datos y credenciales: no deben versionarse ni compartirse.

## Roles y acceso

| Rol | Acceso |
|---|---|
| **Administrador** | Dashboard, usuarios, roles, establecimientos, configuración, alertas, bitácora, asignación de tareas, agendas, notificaciones, exportaciones |
| **Usuario** | Mi cumplimiento, mi agenda (solo lectura), mis consultas, asignación de tareas (solo propias), notificaciones, bitácora (solo su actividad), perfil |

El ingreso es con **correo electrónico** y **RUT** como contraseña. Las cuentas desactivadas no pueden iniciar sesión y el login tiene límite de 5 intentos fallidos por minuto.

## Funcionalidad principal

- **Dashboard de cumplimiento:** filtros por establecimiento, mes y año; semáforo general, por establecimiento y por profesional; brecha de horas y brecha de prestaciones.
- **Semáforo configurable:** umbrales amarillo y verde editables en `/configuracion` (solo administrador) y almacenados en la tabla `configuraciones`.
- **Programación de horas:** registro mensual de horas programadas/ejecutadas por profesional, mes y año, más una vista anual con matriz de 12 meses y carga de horas comprometidas en una sola operación (`/programacion-anual`).
- **Agendas de profesionales:** el administrador define bloques semanales recurrentes por mes (día de la semana, hora de inicio y término) con actividad y cupos (`/agendas`). El alta es un asistente en dos pasos y permite crear varios días con actividad, horario y cupos propios para cada uno. La tabla principal agrupa una fila por profesional y ofrece **Ver** (detalle de sus bloques del período) y **Editar** (modifica, agrega o quita días y guarda todo el conjunto en una sola operación). Se puede exportar el período filtrado a CSV e importar agendas desde CSV o XLSX (omitiendo los bloques ya existentes). También se puede cargar la agenda semanal de un profesional directamente desde la planilla Excel que entrega la DAS (**Cargar agenda DAS**). El sistema rechaza bloques superpuestos del mismo profesional y calcula las horas y cupos del mes según las ocurrencias del día. El profesional ve su agenda en modo lectura en `/mi-agenda`.
- **Vista del trabajador:** Mis consultas con la agenda de hoy, el semáforo de cumplimiento personal y sus tareas asignadas; Mi agenda con el calendario del mes; registro de horas por tarea y **Registro diario** (`/registro-diario`) para anotar en un solo paso las horas cumplidas del día, con historial del mes y aviso al cumplir las horas del mes.
- **Contraseñas:** cambio de contraseña en Mi perfil y restablecimiento al RUT por el administrador desde Usuarios.
- **Exportaciones:** PDF y Excel respetando los filtros activos del dashboard.
- **Alertas configurables:** 5 reglas activas (plazos, brecha mensual, establecimiento bajo y profesional sin ejecución), evaluables desde `/alertas` o con `php artisan alertas:evaluar`. Cada alerta generada queda en el historial y, si el canal está activo, se envía por correo a los destinatarios configurados.
- **Notificaciones:** avisos de tareas completadas, por vencer, vencidas y desviaciones de cumplimiento; al trabajador le avisan las tareas nuevas, la semana previa a la fecha límite, las tareas por vencer y cuando cumple las horas del mes.
- **Bitácora:** registro de acciones relevantes del sistema.

## Estructura relevante

```
app/Http/Controllers/     Controladores (Auth, User, AsignacionHoras, Agenda, Exportacion, Configuracion…)
app/Models/               Usuario, Establecimiento, Consulta, AsignacionHora, Agenda, Notificacion, Configuracion
app/Services/             MotorNotificaciones, MotorAlertas, RegistroAlertas
app/Console/Commands/     EvaluarAlertas (php artisan alertas:evaluar)
resources/views/          Vistas Blade (dashboard, usuarios, configuración, reportes)
routes/web.php            Rutas agrupadas por auth y admin
public/vendor/            Bootstrap, Bootstrap Icons y fuente Plus Jakarta Sans locales
docs/                     Manual de usuario y manual técnico
```

## Documentación

- [Manual de usuario](docs/manual-usuario.md)
- [Manual técnico](docs/manual-tecnico.md)
- [Respaldos y restauración](docs/manual-tecnico.md#respaldos)

## Limitaciones conocidas

- El catálogo de actividades está modelado; establecimientos ya tiene mantenedor visual, pero actividades y jornadas aún no.
- La agenda usa un supuesto funcional pendiente de validar con la DAS: bloques semanales recurrentes por mes, cada uno con actividad y cupos, editables solo por el administrador (por profesional y período, con horario propio por día). Todavía no genera automáticamente las tareas de asignación ni se descuenta de las horas ejecutadas.
- El dashboard muestra el período filtrado y una serie comparativa de 12 meses móviles con gráficos.
- Las alertas se muestran en la plataforma para administradores y quedan en un historial en `/alertas`; el envío por correo es opcional y se configura en `/configuracion`. No hay notificación push.
- La evaluación automática requiere que el servidor ejecute el scheduler de Laravel (`schedule:run` vía cron).
- La brecha se calcula como **horas programadas − horas ejecutadas** (positivo = déficit) en dashboard, PDF, Excel y alertas.
- La brecha de prestaciones usa la meta mensual vigente de cada consulta, porque las consultas no guardan período histórico.
- El KPI-2 del proyecto habla de 16 establecimientos, mientras la base registra 15 (el listado del documento también suma 15). Falta confirmación de la DAS.
- No se versionan `.env`, `vendor/`, `node_modules/` ni respaldos.

## Flujo de trabajo

- Rama de trabajo: `PabloDelgado` (no se publica directamente en `main`).
- Antes de cambios de esquema, generar respaldo de base, `.env` y código.
