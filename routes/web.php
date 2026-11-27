<?php

use App\Http\Controllers\ActividadController;
use App\Http\Controllers\AlertaController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AgendaDasController;
use App\Http\Controllers\AsignacionHorasController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BitacoraController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\ExportacionController;
use App\Http\Controllers\EstablecimientoController;
use App\Http\Controllers\MiCumplimientoController;
use App\Http\Controllers\MisConsultasController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\ProgramacionAnualController;
use App\Http\Controllers\RegistroDiarioController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Autenticación
Route::get('/', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas por autenticación
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/bitacora', [BitacoraController::class, 'index'])->name('bitacora');
    Route::get('/mis-consultas', [MisConsultasController::class, 'index'])->name('mis-consultas');

    // Cumplimiento propio del usuario: horas, brecha y evolución de 12 meses.
    Route::get('/mi-cumplimiento', [MiCumplimientoController::class, 'index'])->name('mi-cumplimiento');

    // Agenda propia del profesional: bloques semanales del mes, solo lectura.
    Route::get('/mi-agenda', [AgendaController::class, 'miAgenda'])->name('mi-agenda');

    // Registro diario de horas del trabajador
    Route::get('/registro-diario', [RegistroDiarioController::class, 'index'])->name('registro-diario.index');
    Route::post('/registro-diario', [RegistroDiarioController::class, 'store'])->name('registro-diario.store');
    Route::delete('/registro-diario/{registro}', [RegistroDiarioController::class, 'destroy'])->name('registro-diario.destroy');

    Route::get('/perfil', fn () => view('perfil'))->name('perfil');
    Route::put('/perfil', [UserController::class, 'actualizarPerfil'])->name('perfil.actualizar');
    Route::post('/perfil/foto', [UserController::class, 'subirFoto'])->name('perfil.foto');
    Route::put('/perfil/password', [UserController::class, 'cambiarPassword'])->name('perfil.password');

    // El administrador ve todas las asignaciones; el usuario, solo las suyas.
    Route::get('/asignacion-horas', [AsignacionHorasController::class, 'index'])->name('asignacion-horas.index');

    // El usuario registra las horas que trabajó en una de sus propias tareas.
    Route::post('/asignacion-horas/{asignacionHora}/registrar-horas', [AsignacionHorasController::class, 'registrarHoras'])->name('asignacion-horas.registrar');

    // Notificaciones: cada usuario (administrador o trabajador) ve solo las suyas.
    Route::get('/notificaciones', [NotificacionController::class, 'index'])->name('notificaciones.index');
    Route::post('/notificaciones/leer-todas', [NotificacionController::class, 'leerTodas'])->name('notificaciones.leer-todas');
    Route::post('/notificaciones/{notificacion}/leer', [NotificacionController::class, 'leer'])->name('notificaciones.leer');

    // Rutas exclusivas del administrador
    Route::middleware('admin')->group(function () {
        Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios');
        Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');
        Route::get('/usuarios/exportar', [UserController::class, 'exportarCatalogo'])->name('usuarios.exportar');
        Route::post('/usuarios/importar', [UserController::class, 'importarCatalogo'])->name('usuarios.importar');
        Route::put('/usuarios/{id}', [UserController::class, 'actualizar'])->name('usuarios.actualizar');
        Route::patch('/usuarios/{usuario}/estado', [UserController::class, 'cambiarEstado'])->name('usuarios.estado');
        Route::patch('/usuarios/{usuario}/restablecer-password', [UserController::class, 'restablecerPassword'])->name('usuarios.restablecer-password');
        Route::get('/roles', [UserController::class, 'roles'])->name('roles');
        Route::patch('/roles/{usuario}', [UserController::class, 'actualizarRol'])->name('roles.actualizar');

        Route::get('/establecimientos', [EstablecimientoController::class, 'index'])->name('establecimientos');
        Route::post('/establecimientos', [EstablecimientoController::class, 'store'])->name('establecimientos.store');
        Route::put('/establecimientos/{establecimiento}', [EstablecimientoController::class, 'actualizar'])->name('establecimientos.actualizar');

        // Catálogo de actividades asistenciales: se ofrecen en agendas y programación.
        Route::get('/actividades', [ActividadController::class, 'index'])->name('actividades');
        Route::post('/actividades', [ActividadController::class, 'store'])->name('actividades.store');
        Route::put('/actividades/{actividad}', [ActividadController::class, 'actualizar'])->name('actividades.actualizar');
        Route::patch('/actividades/{actividad}/estado', [ActividadController::class, 'estado'])->name('actividades.estado');

        Route::get('/configuracion', [ConfiguracionController::class, 'index'])->name('configuracion.index');
        Route::post('/configuracion', [ConfiguracionController::class, 'update'])->name('configuracion.update');
        Route::post('/configuracion/tipos', [ConfiguracionController::class, 'storeTipo'])->name('configuracion.tipos.store');
        Route::patch('/configuracion/tipos/{tipo}/estado', [ConfiguracionController::class, 'cambiarEstadoTipo'])->name('configuracion.tipos.estado');
        Route::post('/configuracion/probar-correo', [ConfiguracionController::class, 'probarCorreo'])->name('configuracion.probar-correo');

        Route::get('/alertas', [AlertaController::class, 'index'])->name('alertas.index');
        Route::put('/alertas/{regla}', [AlertaController::class, 'update'])->name('alertas.update');
        Route::post('/alertas/evaluar', [AlertaController::class, 'evaluar'])->name('alertas.evaluar');

        // Programación anual: matriz de 12 meses y carga de horas comprometidas.
        Route::get('/programacion-anual', [ProgramacionAnualController::class, 'index'])->name('programacion-anual.index');
        Route::post('/programacion-anual', [ProgramacionAnualController::class, 'guardar'])->name('programacion-anual.guardar');

        // Agendas: bloques semanales por profesional, mes y año.
        Route::get('/agendas', [AgendaController::class, 'index'])->name('agendas.index');
        Route::post('/agendas', [AgendaController::class, 'store'])->name('agendas.store');
        Route::get('/agendas/exportar', [AgendaController::class, 'exportar'])->name('agendas.exportar');
        Route::get('/agendas/plantilla', [AgendaController::class, 'plantilla'])->name('agendas.plantilla');
        Route::post('/agendas/importar', [AgendaController::class, 'importar'])->name('agendas.importar');
        Route::post('/agendas/importar-das', [AgendaDasController::class, 'importar'])->name('agendas.importar-das');
        Route::put('/agendas/profesional/{usuario}', [AgendaController::class, 'updateProfesional'])->name('agendas.profesional.update');
        Route::delete('/agendas/{agenda}', [AgendaController::class, 'destroy'])->name('agendas.destroy');

        Route::post('/asignacion-horas', [AsignacionHorasController::class, 'store'])->name('asignacion-horas.store');
        Route::put('/asignacion-horas/{asignacionHora}', [AsignacionHorasController::class, 'update'])->name('asignacion-horas.update');
        Route::delete('/usuarios/{usuario}/asignaciones', [AsignacionHorasController::class, 'destroy'])->name('asignacion-horas.destroy');

        Route::post('/consultas', [ConsultaController::class, 'store'])->name('consultas.store');
        Route::put('/consultas/{consulta}', [ConsultaController::class, 'actualizar'])->name('consultas.actualizar');
        Route::post('/consultas/{consulta}/aumentar', [ConsultaController::class, 'aumentar'])->name('consultas.aumentar');
        Route::delete('/usuarios/{usuario}/consultas', [ConsultaController::class, 'quitar'])->name('consultas.quitar');

        Route::get('/exportar/pdf', [ExportacionController::class, 'exportarPdf'])->name('exportar.pdf');
        Route::get('/exportar/excel', [ExportacionController::class, 'exportarExcel'])->name('exportar.excel');
        Route::get('/dashboard/exportar/pdf', [ExportacionController::class, 'exportarPdf'])->name('dashboard.exportar.pdf');
        Route::get('/dashboard/exportar/excel', [ExportacionController::class, 'exportarExcel'])->name('dashboard.exportar.excel');
    });
});
