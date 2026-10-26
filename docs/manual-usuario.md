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

- **Semáforo general:** estado del cumplimiento del período seleccionado.
- **Porcentaje de cumplimiento:** horas ejecutadas sobre horas programadas.
- **Horas ejecutadas y programadas** del período.
- **Tabla de tareas:** profesional, RUT, establecimiento, tarea, período, horas y estado.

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

Los botones **Exportar Excel** y **Exportar PDF** generan el reporte con los filtros activos. El PDF incluye tarea, usuario, establecimiento, horas programadas, horas ejecutadas, brecha y porcentaje de cumplimiento.

## 4. Configuración de umbrales (administrador)

En **Configuración** se ajustan los umbrales del semáforo:

- **Umbral amarillo:** porcentaje desde el cual el estado deja de ser rojo.
- **Umbral verde:** porcentaje desde el cual el cumplimiento es adecuado.

El umbral verde debe ser mayor que el amarillo. Cada cambio queda registrado en la bitácora y se aplica de inmediato al dashboard y a los reportes.

## 5. Asignación de horas (administrador)

Permite registrar la programación de un profesional para un mes y año:

- Profesional y establecimiento.
- Nombre de la tarea o actividad.
- Horas programadas y horas ejecutadas.
- Fecha límite.

El sistema calcula la brecha y el porcentaje de cumplimiento. Las tareas se pueden editar o eliminar desde el listado.

## 6. Consultas (administrador)

Permite crear y gestionar consultas o requerimientos internos, asignarlos a un usuario y cambiar su estado y prioridad. Los cambios quedan en la bitácora.

## 7. Notificaciones

La campana de la barra superior muestra avisos de:

- Tarea completada.
- Tarea por vencer (3 días o menos).
- Tarea vencida.

Se pueden marcar como leídas individualmente o todas a la vez.

## 8. Bitácora (administrador)

Registra automáticamente las acciones relevantes: creación, modificación y eliminación de usuarios, consultas, asignaciones y establecimientos, además de exportaciones y cambios de configuración.

## 9. Usuarios (administrador)

Desde **Usuarios** se puede:

- Crear cuentas (la contraseña inicial es el RUT del usuario).
- Editar datos y establecimiento.
- Activar o desactivar cuentas.

Las cuentas desactivadas conservan su historial pero no pueden iniciar sesión.

## 10. Usuario estándar

Un usuario con rol **Usuario**:

- Ingresa directamente a **Mis consultas**.
- Puede revisar sus consultas asignadas.
- Puede ver y actualizar sus horas ejecutadas en **Asignación de horas**.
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
