# Manual de usuario — Sistema de Control de Programación Asistencial

Este manual está dirigido al equipo de la DAS Talcahuano que utiliza el sistema para registrar y monitorear la programación asistencial.

## 1. Ingreso al sistema

1. Abrir la URL del sistema en el navegador.
2. Ingresar el **correo electrónico** registrado.
3. Ingresar la **contraseña**. En el primer ingreso la contraseña es el **RUT** (se acepta con o sin puntos y guion); después cada persona puede cambiarla en **Mi perfil**.
4. Presionar **Iniciar sesión**.

Consideraciones:

- Una cuenta **desactivada** no puede ingresar; el sistema muestra un aviso y hay que contactar al administrador.
- Después de **5 intentos fallidos** en un minuto, el ingreso se bloquea temporalmente.
- Al cerrar sesión, usar el menú de usuario en la barra superior.
- Si una persona olvida su contraseña, el administrador puede dejarla de nuevo como su RUT desde **Usuarios → Restablecer contraseña**.

## 2. Perfil

En **Mi perfil** se pueden actualizar los datos personales y la foto. La foto debe ser JPG o PNG y pesar menos de 2 MB.

### Cambiar contraseña

La tarjeta **Cambiar contraseña** pide la contraseña actual, la nueva y su confirmación. La nueva contraseña:

- Debe tener entre 8 y 100 caracteres.
- No puede ser el RUT ni igual a la contraseña actual.
- Debe escribirse igual en el campo de confirmación.

Si es el primer cambio, la contraseña actual es el RUT (con o sin puntos). El valor de la contraseña nunca se muestra en la bitácora; solo queda registrado que se actualizó.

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

Las tareas se crean con el botón **Crear tarea** y se modifican con **Editar tarea**, que permite cambiar el profesional, la actividad, las horas, el mes, el año y la fecha límite. Si una tarea se reasigna a otro profesional, la persona nueva recibe el aviso de tarea asignada.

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

### Cargar agenda DAS

El botón **Cargar agenda DAS** carga de una vez la agenda semanal de un profesional desde la planilla Excel que entrega la DAS, sin cambiarle el formato. Se elige el **profesional**, el **mes**, el **año** y el archivo.

- La planilla trae una fila con los días (Lunes, Martes, ...). Bajo cada día va la actividad de cada cupo y, a su izquierda, la hora en que empieza.
- Los cupos seguidos de la misma actividad se juntan en un bloque. Por ejemplo, Morbilidad a las 08:00, 08:20 y 08:40 queda como un bloque de 08:00 a 09:00 con 3 cupos.
- Una fila en blanco separa la mañana de la tarde. El último bloque de cada jornada termina a las 13:00 o a las 17:00.
- Los nombres se comparan sin importar mayúsculas ni tildes ("PSCV" y "Pscv" son la misma actividad) y se corrigen errores de tipeo de una o dos letras.
- Las actividades que no están en el catálogo se agregan solas, con el tipo «Otra actividad»; el mensaje final indica cuáles se agregaron.
- Una nota escrita a la derecha de un cupo queda como **observación** del bloque, y el profesional la ve en **Mi agenda**.
- Si el profesional ya tiene agenda en ese mes, hay que marcar **Reemplazar la agenda del mes**; si no, el sistema avisa del choque y no carga nada.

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

El **trabajador** (rol Usuario) recibe en su campana los avisos de sus propias tareas:

- **Nueva tarea asignada:** cuando el administrador le asigna una tarea o se la reasigna.
- **Queda una semana:** cuando falta una semana o menos para la fecha límite.
- **Tu tarea está por vencer:** cuando faltan los mismos días que usa la regla «Tarea por vencer».
- **¡Cumpliste tus horas del mes!:** cuando completa todas las horas programadas de sus tareas del mes. Llega una sola vez por mes.

Al administrador, además de los avisos anteriores, le llega **Profesional cumplió sus horas del mes** cuando un trabajador completa sus horas del mes.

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
- **Restablecer contraseña:** deja la contraseña del usuario nuevamente como su RUT (pide confirmación). Sirve cuando la persona olvidó la contraseña que había elegido.
- Quitar una tarea asignada, indicando el período.

La asignación de tareas se realiza desde el módulo **Asignación de Tareas**.

La tabla muestra una columna **Asignaciones** con las tareas (nombre y período mes/año) y las consultas de cada usuario.

Las cuentas desactivadas conservan su historial pero no pueden iniciar sesión.

## 11. Usuario estándar

Un usuario con rol **Usuario**:

- Ingresa directamente a **Mi cumplimiento** (horas, brecha, semáforo y evolución de 12 meses).
- En **Mis consultas** ve:
  - **Hoy en tu agenda:** los bloques de atención del día con su horario, actividad, cupos y estado (terminado, en curso o pendiente), y los botones **Registrar mis horas de hoy** y **Ver mi agenda del mes**.
  - **Mi semáforo de cumplimiento:** el porcentaje de horas ejecutadas sobre las programadas del mes, el avance esperado a la fecha y la cantidad de tareas en verde, amarillo y rojo. Cada tarea cuenta como máximo sus horas programadas, para que una tarea con horas de más no oculte el atraso de otra.
  - Sus tareas asignadas, con avance, fecha límite y estado, y sus consultas asignadas.
- En **Mi agenda** ve el calendario del mes completo, de lunes a domingo, con el día de hoy destacado y los bloques de cada día con su horario y actividad (solo lectura). En el celular se muestra como lista día por día.
- Registra las horas trabajadas en **Registro diario** (ver sección 12) o, tarea por tarea, con el botón **Registrar horas** de **Asignación de Tareas**. En ambos casos no se puede registrar más de lo pendiente de cada tarea.
- Recibe **Notificaciones** y puede revisar **Bitácora** con su propia actividad.
- No accede a usuarios, establecimientos, configuración, roles, alertas ni exportaciones.

## 12. Registro diario de horas (usuario)

El menú **Registro diario** (también el botón **Registrar mis horas de hoy** de Mis consultas) permite anotar en un solo paso las horas cumplidas en el día, repartidas en las tareas del mes.

1. Arriba se muestra el avance del mes: horas programadas, cumplidas, pendientes y porcentaje.
2. En **Día** se elige la fecha. Por defecto es hoy; se puede elegir otro día del mes en curso, pero no un día futuro ni de meses anteriores.
3. En la tabla aparecen todas las tareas del mes con su avance y sus horas pendientes. En la columna **Horas del día** se escriben las horas trabajadas en cada tarea, en tramos de 15 minutos (por ejemplo 1,25 o 2,5). Las tareas completas aparecen bloqueadas.
4. Si la agenda tiene bloques ese día para la misma actividad, el botón **Usar X h** llena el casillero con esas horas.
5. Opcionalmente se agrega un **comentario** y se pulsa **Guardar horas del día**.

Reglas:

- En cada tarea no se puede registrar más de lo pendiente.
- En un mismo día no se pueden registrar más de 24 horas en total.
- Si se ingresó un valor por error, en **Lo registrado el día** se puede **Quitar** el registro; las horas se descuentan de la tarea.
- Al final, **Historial** muestra lo registrado cada día del mes; al pulsar un día se abre ese día.

Cuando con el registro se completan todas las horas programadas del mes, el sistema lo informa en pantalla y envía la notificación **¡Cumpliste tus horas del mes!**. Las horas registradas desde **Asignación de Tareas** también quedan en el registro diario con la fecha del día.

## 13. Problemas frecuentes

| Mensaje | Causa | Solución |
|---|---|---|
| “Tu cuenta está desactivada” | La cuenta fue desactivada | Contactar al administrador |
| “Demasiados intentos fallidos” | 5 intentos en un minuto | Esperar un minuto e intentar de nuevo |
| “Correo electrónico o contraseña incorrectos” | Datos mal ingresados o RUT distinto al registrado | Verificar el correo y el RUT registrado |
| No aparecen datos en el dashboard | No hay registros para los filtros | Limpiar filtros o cargar la programación del período |
| “La contraseña actual no es correcta” | Al cambiar la contraseña se escribió mal la actual | Escribir la contraseña actual (en el primer cambio, el RUT) o pedir al administrador que la restablezca |
| “En «tarea» solo quedan X h pendientes” | Se intentó registrar más horas que las pendientes de la tarea | Registrar como máximo las horas pendientes; si la tarea necesita más horas, el administrador debe editarla |
| “No puedes registrar horas de un día que todavía no llega” | Se eligió una fecha futura en el Registro diario | Elegir el día de hoy o un día anterior del mes |
| “En un día no puedes registrar más de 24 h” | La suma de lo registrado ese día supera 24 horas | Revisar los registros del día y quitar el que esté de más |

## 14. Recomendaciones de uso

- Cargar la programación mensual antes del cierre del mes.
- Revisar el dashboard al menos una vez por semana para detectar brechas a tiempo.
- Exportar el reporte PDF antes de reuniones de dirección.
- Registrar las horas al terminar cada jornada en **Registro diario**, para que el semáforo y los avisos reflejen el avance real.
- Cambiar la contraseña inicial (RUT) en el primer ingreso.
- No compartir credenciales; cada usuario debe usar su propia cuenta.
