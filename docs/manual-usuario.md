# Manual de usuario — Sistema de Control de Programación Asistencial

Este manual está dirigido al equipo de la DAS Talcahuano que utiliza el sistema para registrar y monitorear la programación asistencial.

## 1. Ingreso al sistema

1. Abrir la URL del sistema en el navegador.
2. Ingresar el **correo electrónico** registrado.
3. Ingresar el **RUT** como contraseña (se acepta con o sin puntos y guion).
4. Presionar **Iniciar sesión**.

Consideraciones:

- Una cuenta **desactivada** no puede ingresar; el sistema muestra un aviso y hay que contactar al administrador.
- Después de **5 intentos fallidos** en un minuto, el ingreso se bloquea temporalmente.
- Al cerrar sesión, usar el menú de usuario en la barra superior.

## 2. Perfil

En **Mi perfil** se pueden actualizar los datos personales y la foto. La foto debe ser JPG o PNG y pesar menos de 2 MB.

## 3. Dashboard (administrador)

Es la vista principal de seguimiento. Muestra:

- **Indicadores de cobertura:** establecimientos con datos y profesionales con programación sobre el total, con su porcentaje.
- **Indicadores de volumen:** horas programadas, horas ejecutadas, tareas del período y brecha total de horas.
- **Panel de atención prioritaria:** muestra hasta cinco **brechas urgentes** (tareas bajo el umbral amarillo, ordenadas de menor a mayor cumplimiento) y hasta cinco **tareas por vencer o vencidas** (pendientes con fecha límite dentro de los días de aviso configurados). Los contadores indican el total real del período.
- **Ranking por establecimiento:** tabla con profesionales, tareas, horas, brecha, porcentaje y estado por centro, ordenada de mayor a menor criticidad. Los establecimientos sin programación aparecen al final como «Sin datos».
- **Semáforo general:** estado del cumplimiento del período seleccionado.
- **Porcentaje de cumplimiento:** horas ejecutadas sobre horas programadas.
- **Tabla de tareas:** profesional, RUT, establecimiento, tarea, período, horas y estado.

Los indicadores y el ranking se recalculan con los filtros aplicados. Al hacer clic en el nombre de un establecimiento del ranking se filtra el dashboard para ese centro, manteniendo mes y año.

### Filtros

- **Establecimiento:** limita los datos a un centro.
- **Mes** y **Año:** limitan el período.
- **Filtrar:** aplica los filtros. **Limpiar:** vuelve a todos los datos.

El semáforo y los totales se recalculan según los filtros aplicados.

### Significado del semáforo

Los umbrales son configurables por el administrador:

| Color | Significado |
|---|---|
| Rojo | Cumplimiento bajo el umbral amarillo |
| Amarillo | Cumplimiento entre el umbral amarillo y el verde |
| Verde | Cumplimiento igual o superior al umbral verde |

Valores iniciales: rojo bajo 50%, amarillo entre 50% y 79%, verde desde 80%.

### Exportar

El panel **Exportar reporte** aparece justo bajo los filtros del dashboard. Los botones **Exportar Excel** y **Exportar PDF** generan el reporte con los filtros activos. El PDF replica las columnas de la tabla (usuario, RUT, establecimiento, tarea, período, horas programadas, horas ejecutadas y estado) y agrega brecha y porcentaje de cumplimiento.

## 4. Configuración de umbrales (administrador)

En **Configuración** se ajustan los umbrales del semáforo:

- **Umbral amarillo:** porcentaje desde el cual el estado deja de ser rojo.
- **Umbral verde:** porcentaje desde el cual el cumplimiento es adecuado.

El umbral verde debe ser mayor que el amarillo. Cada cambio queda registrado en la bitácora y se aplica de inmediato al dashboard y a los reportes.

## 5. Asignación de tareas (administrador)

Permite registrar la programación de un profesional para un mes y año:

- Profesional y establecimiento.
- Actividad elegida desde el catálogo, agrupada por tipo (consulta médica, prestación preventiva, procedimiento, taller, capacitación, etc.).
- Horas programadas y horas ejecutadas.
- Fecha límite.

El catálogo solo muestra actividades activas y disponibles para el establecimiento del profesional (las actividades sin establecimiento aplican a toda la red). **Un profesional puede tener varias actividades distintas en el mismo mes**; el sistema bloquea únicamente la repetición de la misma actividad en el mismo período, con el mensaje «El usuario ya tiene esta actividad asignada en el período seleccionado».

El sistema calcula la brecha y el porcentaje de cumplimiento. Las tareas se pueden editar (horas) o quitar desde el listado y desde **Usuarios**. Las actividades se mantienen en el catálogo: si deja de usarse una, conviene desactivarla en lugar de eliminarla para no perder el historial.

## 6. Consultas (administrador)

Permite crear y gestionar consultas o requerimientos internos, asignarlos a un usuario y cambiar su estado y prioridad. Los cambios quedan en la bitácora.

## 7. Notificaciones

La campana de la barra superior muestra avisos de:

- Tarea completada.
- Tarea por vencer (según los días configurados en la regla).
- Tarea vencida.
- Brecha mensual alta por profesional.
- Establecimiento bajo el umbral de cumplimiento.
- Profesional sin horas ejecutadas durante varios meses.

Se pueden marcar como leídas individualmente o todas a la vez.

### Reglas de alerta (administrador)

En **Alertas** se administran las 5 reglas activas del sistema:

| Regla | Parámetro |
|---|---|
| Tarea por vencer | Días de aviso antes de la fecha límite (1 a 30) |
| Tarea vencida | Sin parámetros |
| Brecha mensual por profesional | Umbral de brecha (1% a 100%) |
| Establecimiento bajo el umbral | Umbral de cumplimiento (1% a 100%) |
| Profesional sin horas ejecutadas | Meses cerrados consecutivos (1 a 12) |

Cada regla se puede activar o desactivar y guardar por separado. El botón **Evaluar ahora** revisa las reglas de inmediato y genera las notificaciones nuevas; el sistema también las evalúa al abrir Notificaciones y mediante una tarea programada diaria.

Las reglas de brecha evalúan el mes anterior cuando tiene datos; si no, el mes en curso desde el día 20. Cada alerta se genera una sola vez por período.

## 8. Bitácora (administrador)

Registra automáticamente las acciones relevantes: creación, modificación y eliminación de usuarios, consultas, asignaciones y establecimientos, además de exportaciones y cambios de configuración.

## 9. Usuarios (administrador)

Desde **Usuarios** se concentra toda la gestión de cuentas:

- Crear cuentas (la contraseña inicial es el RUT del usuario).
- Editar datos, rol y establecimiento.
- Activar o desactivar cuentas.
- Quitar una tarea asignada, indicando el período.

La asignación de tareas se realiza desde el módulo **Asignación de Tareas**.

La tabla muestra una columna **Asignaciones** con las tareas (nombre y período mes/año) y las consultas de cada usuario.

Las cuentas desactivadas conservan su historial pero no pueden iniciar sesión.

## 10. Usuario estándar

Un usuario con rol **Usuario**:

- Ingresa directamente a **Mis consultas**.
- Puede revisar sus consultas asignadas.
- Puede ver y actualizar sus horas ejecutadas en **Asignación de Tareas**.
- No accede a usuarios, configuración, bitácora ni exportaciones.

## 11. Problemas frecuentes

| Mensaje | Causa | Solución |
|---|---|---|
| “Tu cuenta está desactivada” | La cuenta fue desactivada | Contactar al administrador |
| “Demasiados intentos fallidos” | 5 intentos en un minuto | Esperar un minuto e intentar de nuevo |
| “Correo electrónico o contraseña incorrectos” | Datos mal ingresados o RUT distinto al registrado | Verificar el correo y el RUT registrado |
| No aparecen datos en el dashboard | No hay registros para los filtros | Limpiar filtros o cargar la programación del período |

## 12. Recomendaciones de uso

- Cargar la programación mensual antes del cierre del mes.
- Revisar el dashboard al menos una vez por semana para detectar brechas a tiempo.
- Exportar el reporte PDF antes de reuniones de dirección.
- No compartir credenciales; cada usuario debe usar su propia cuenta.
