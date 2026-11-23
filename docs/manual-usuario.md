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
- **Panel de atención prioritaria:** muestra hasta cinco **brechas urgentes** (tareas bajo el umbral amarillo, ordenadas de menor a mayor cumplimiento), hasta cinco **tareas por vencer o vencidas** (pendientes con fecha límite dentro de los días de aviso configurados) y la **brecha de prestaciones** (meta mensual declarada vs. prestaciones realizadas). Los contadores indican el total real del período.
- **Ranking por establecimiento:** tabla con profesionales, tareas, horas, brecha, porcentaje y estado por centro, ordenada de mayor a menor criticidad. Los establecimientos sin programación aparecen al final como «Sin datos».
- **Ranking por profesional:** la misma tabla, pero por persona, para identificar quién requiere apoyo. Muestra solo a los profesionales con programación en el período filtrado.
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

El mismo formulario incluye **Alertas por correo**: un interruptor para activar el envío y un campo con los destinatarios separados por comas. Si se deja vacío, se usan los correos de los administradores activos. Las direcciones inválidas se rechazan al guardar.

## 5. Asignación de tareas (administrador)

Permite registrar la programación de un profesional para un mes y año:

- Profesional y establecimiento.
- Actividad elegida desde el catálogo, agrupada por tipo (consulta médica, prestación preventiva, procedimiento, taller, capacitación, etc.).
- Horas programadas y horas ejecutadas.
- Fecha límite.

El catálogo solo muestra actividades activas y disponibles para el establecimiento del profesional (las actividades sin establecimiento aplican a toda la red). **Un profesional puede tener varias actividades distintas en el mismo mes**; el sistema bloquea únicamente la repetición de la misma actividad en el mismo período, con el mensaje «El usuario ya tiene esta actividad asignada en el período seleccionado».

El sistema calcula la brecha y el porcentaje de cumplimiento. Las tareas se pueden editar (horas) o quitar desde el listado y desde **Usuarios**. Las actividades se mantienen en el catálogo: si deja de usarse una, conviene desactivarla en lugar de eliminarla para no perder el historial.

### Programación anual (12 meses)

El menú **Programación anual** muestra una matriz con las horas comprometidas de cada profesional en los 12 meses del año seleccionado, con total anual, horas ejecutadas, brecha, porcentaje y semáforo. Se puede filtrar por establecimiento y año, y exportar el detalle a Excel con los mismos filtros.

El botón **Cargar programación anual** permite definir en una sola operación las horas de un profesional en una actividad para varios meses. Los meses que se dejan en blanco o en cero no se crean; los meses que ya existían se actualizan y conservan sus horas ejecutadas. Cada alta o cambio queda registrado en la bitácora.

## 6. Agendas (administrador)

El menú **Agendas** permite definir la agenda semanal de cada profesional para un mes y año. Cada bloque de agenda representa una atención recurrente:

- Profesional y actividad.
- Día de la semana, hora de inicio y hora de término.
- Cupos ofrecidos en cada ocurrencia del bloque.

**Nuevo bloque** abre un asistente en dos pasos. Primero se elige el profesional; al pulsar **Continuar** aparecen los siete días de la semana. Cada día funciona como una pestaña: al pulsar uno se muestra solo el panel de ese día con su **actividad, hora de inicio, hora de término y cupos**, y al pulsar otro día se muestra solo el de ese, conservando los valores ya escritos en cada uno. Así cada día puede tener una actividad y un horario distintos (por ejemplo, lunes de 08:00 a 10:00 con una actividad y martes de 13:00 a 17:00 con otra). El mes y el año son comunes a todos los días seleccionados. El botón indica cuántos bloques se van a crear y un día se elimina volviendo a pulsarlo o con **Quitar**. Si un día se superpone con otro bloque del profesional, no se crea ninguno.

El botón **Editar** de una fila abre la agenda completa de ese profesional para el período: el nombre queda fijo y se listan todos sus bloques, cada uno con su día, actividad, hora de inicio, hora de término y cupos. Se puede cambiar cualquier valor, quitar un día con el botón de la fila y agregar uno nuevo con **Agregar día** (sugiere el primer día de la semana que aún no está en la lista). Al guardar se aplica todo el conjunto: lo modificado se actualiza, lo nuevo se crea y los bloques que ya no están en la lista se eliminan del período. Los otros meses del profesional no se tocan.

El bloque se repite todas las semanas del mes; por ejemplo, un bloque de jueves de 08:00 a 12:00 con 6 cupos genera 5 ocurrencias y 20 horas en enero de 2026. La pantalla muestra los indicadores del período (profesionales con agenda, bloques semanales, horas del mes y cupos del mes) y una tabla de carga por profesional que compara las horas semanales de agenda con las horas de contrato registradas.

La tabla principal muestra una fila por profesional con la cantidad de bloques. **Ver** abre el detalle de todos sus bloques del período (día, horario, actividad, cupos y horas del mes), donde también se puede eliminar un bloque; desde ese detalle, **Editar agenda** abre el editor completo.

**Exportar** descarga en CSV la agenda del período y profesional filtrados, y **Importar** carga bloques desde un archivo CSV o XLSX con las mismas columnas de la plantilla (RUT, actividad, día, horas, cupos, mes y año; día y mes aceptan nombre o número). La importación omite los bloques que ya existen, informa las filas con problemas indicando el número de línea y no modifica nada si el archivo tiene errores de formato. La plantilla se descarga desde el mismo cuadro de importación.

El sistema rechaza dos bloques del mismo profesional que se superpongan en el mismo día y período, y valida que la actividad esté activa. Los cambios quedan en la bitácora y el profesional ve su agenda en modo lectura en **Mi agenda**.

> **Supuesto funcional:** la agenda se implementó con bloques semanales recurrentes por mes; todavía no genera automáticamente tareas de asignación ni descuenta horas ejecutadas. Debe validarse con la contraparte DAS.

## 7. Consultas (administrador)

Las consultas son metas mensuales de atenciones que el Administrador asigna a un usuario desde **Usuarios → Consultas**. Cada consulta tiene un nombre, una meta mensual y un avance de realizadas; no representan tareas ni horas, que se administran en Asignación de tareas.

En la ventana **Consultas** de cada usuario se puede agregar una consulta nueva, editar su nombre, meta y realizadas, sumar una realizada con **+1 realizada** o quitarla. El usuario ve el resultado en **Mis consultas**, con su avance y estado (cumplida, en curso o sin avance). Los cambios quedan en la bitácora.

## 8. Notificaciones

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

**Historial:** debajo de las reglas, la tabla **Historial de alertas generadas** muestra las últimas 25 alertas con fecha, regla, detalle, período y estado del correo (enviado, error, sin destinatarios o sin configuración). El encabezado indica cuántas alertas hay en total y cuándo fue la última evaluación.

**Correo:** el envío se configura en **Configuración → Alertas por correo**. Se puede activar o desactivar y definir una lista de destinatarios separados por comas; si la lista queda vacía se usan los correos de los administradores activos. Con el correo desactivado, las alertas solo quedan como notificación en el sistema.

## 9. Bitácora

Registra automáticamente las acciones relevantes: creación, modificación y eliminación de usuarios, consultas, asignaciones y establecimientos, además de exportaciones y cambios de configuración. El Administrador ve toda la actividad; un Usuario ve únicamente la propia.

## 10. Usuarios (administrador)

Desde **Usuarios** se concentra toda la gestión de cuentas:

- Crear cuentas (la contraseña inicial es el RUT del usuario).
- Editar datos, rol y establecimiento.
- Activar o desactivar cuentas.
- Quitar una tarea asignada, indicando el período.

La asignación de tareas se realiza desde el módulo **Asignación de Tareas**.

La tabla muestra una columna **Asignaciones** con las tareas (nombre y período mes/año) y las consultas de cada usuario.

Las cuentas desactivadas conservan su historial pero no pueden iniciar sesión.

## 11. Usuario estándar

Un usuario con rol **Usuario**:

- Ingresa directamente a **Mi cumplimiento** (horas, brecha, semáforo y evolución de 12 meses).
- Puede revisar su agenda mensual de atención en **Mi agenda** (solo lectura).
- Puede revisar sus consultas asignadas en **Mis consultas**.
- Puede ver y actualizar sus horas ejecutadas en **Asignación de Tareas**.
- Recibe **Notificaciones** y puede revisar **Bitácora** con su propia actividad.
- No accede a usuarios, establecimientos, configuración, roles, alertas ni exportaciones.

## 12. Problemas frecuentes

| Mensaje | Causa | Solución |
|---|---|---|
| “Tu cuenta está desactivada” | La cuenta fue desactivada | Contactar al administrador |
| “Demasiados intentos fallidos” | 5 intentos en un minuto | Esperar un minuto e intentar de nuevo |
| “Correo electrónico o contraseña incorrectos” | Datos mal ingresados o RUT distinto al registrado | Verificar el correo y el RUT registrado |
| No aparecen datos en el dashboard | No hay registros para los filtros | Limpiar filtros o cargar la programación del período |

## 13. Recomendaciones de uso

- Cargar la programación mensual antes del cierre del mes.
- Revisar el dashboard al menos una vez por semana para detectar brechas a tiempo.
- Exportar el reporte PDF antes de reuniones de dirección.
- No compartir credenciales; cada usuario debe usar su propia cuenta.
