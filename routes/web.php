<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BitacoraController;
use App\Models\Usuario;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\AsignacionHorasController;
use App\Models\AsignacionHora;
use Illuminate\Support\Facades\Auth;
use App\Models\Consulta;
use App\Http\Controllers\ExportacionController;
use App\Http\Controllers\MisConsultasController;
use App\Http\Controllers\NotificacionController;
// Rutas de Autenticación
Route::get('/', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');

// Rutas protegidas por autenticación
Route::middleware('auth')->group(function () {

     
    // Dashboard
Route::get('/dashboard', [UserController::class, 'dashboard'])->middleware('auth')->name('dashboard');
    // Bitácora
    Route::get('/bitacora', [BitacoraController::class, 'index']);

    Route::put('/asignacion-horas/{asignacionHora}', [AsignacionHorasController::class,'update'])->name('asignacion-horas.update');


Route::middleware('auth')->group(function () {
Route::get('/asignacion-horas', [AsignacionHorasController::class,'index'])->name('asignacion-horas.index');

Route::get('/usuarios', [UserController::class, 'index'])
    ->name('usuarios');
    Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');
    Route::put('/usuarios/{id}', [UserController::class, 'actualizar'])->name('usuarios.actualizar');
    Route::get('/exportar/pdf', [ExportacionController::class, 'pdf'])->name('exportar.pdf');
    Route::get('/exportar/excel', [ExportacionController::class, 'excel'])
    ->name('exportar.excel');
    Route::patch('/usuarios/{usuario}/estado', [UserController::class,'cambiarEstado'])->name('usuarios.estado');

    Route::get('/perfil', function () {return view('perfil');})->name('perfil');

    Route::put('/perfil', [UserController::class, 'actualizarPerfil'])->name('perfil.actualizar');
    Route::post('/perfil/foto', [UserController::class, 'subirFoto'])->name('perfil.foto');
    Route::get('/bitacora', [BitacoraController::class, 'index'])->name('bitacora');

    Route::get('/roles', function () {return view('roles');})->name('roles');

    Route::post('/usuarios/{usuario}/consulta',[UserController::class, 'guardarConsulta'])->name('usuarios.consulta')->middleware('auth');

    Route::post('/consultas', [ConsultaController::class, 'store'])->name('consultas.store');
    Route::delete('/usuarios/{usuario}/consultas', [App\Http\Controllers\ConsultaController::class,'quitar'])->name('consultas.quitar');
    Route::post('/consultas/{consulta}/aumentar', [ConsultaController::class, 'aumentar'])->name('consultas.aumentar');

    Route::put('/consultas/{consulta}', [ConsultaController::class, 'actualizar'])->name('consultas.actualizar');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/asignacion-horas', [AsignacionHorasController::class,'index'])->name('asignacion-horas.index');

    Route::post('/asignacion-horas', [AsignacionHorasController::class,'store'])->name('asignacion-horas.store');
    Route::get('/asignacion-horas',[AsignacionHorasController::class,'index'])->name('asignacion-horas.index');
    Route::get('/dashboard/exportar/pdf', [ExportacionController::class,'exportarPdf'])->name('dashboard.exportar.pdf');
    Route::get('/dashboard/exportar/excel', [ExportacionController::class,'exportarExcel'])->name('dashboard.exportar.excel');
    Route::get('/exportar/pdf', [ExportacionController::class, 'exportarPdf'])->name('exportar.pdf');
    Route::get('/exportar/excel', [ExportacionController::class, 'exportarExcel'])->name('exportar.excel');

    Route::get('/mis-consultas', [MisConsultasController::class, 'index'])->name('mis-consultas');

    // Notificaciones del administrador
    Route::get('/notificaciones', [NotificacionController::class, 'index'])->name('notificaciones.index');
    Route::post('/notificaciones/leer-todas', [NotificacionController::class, 'leerTodas'])->name('notificaciones.leer-todas');
    Route::post('/notificaciones/{notificacion}/leer', [NotificacionController::class, 'leer'])->name('notificaciones.leer');
    Route::delete('/asignacion-horas/{asignacionHora}',[AsignacionHorasController::class, 'destroy'])->name('asignacion-horas.destroy');
});

    // Crear usuario
    Route::get('/usuarios/create', [UserController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');

});
 

