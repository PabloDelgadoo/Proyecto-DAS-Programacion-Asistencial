<?php

namespace App\Providers;

use App\Models\Actividad;
use App\Models\Agenda;
use App\Models\AsignacionHora;
use App\Models\Bitacora;
use App\Models\Consulta;
use App\Models\Establecimiento;
use App\Models\Usuario;
use App\Observers\BitacoraObserver;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use App\Models\Notificacion;
use App\Services\MotorNotificaciones;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Bitácora: registra automáticamente todo lo que se crea, modifica o elimina.
        Usuario::observe(BitacoraObserver::class);
        Consulta::observe(BitacoraObserver::class);
        AsignacionHora::observe(BitacoraObserver::class);
        Establecimiento::observe(BitacoraObserver::class);
        Actividad::observe(BitacoraObserver::class);
        Agenda::observe(BitacoraObserver::class);

        // Notificaciones: avisar cuando una tarea asignada se completa.
        AsignacionHora::updated(function (AsignacionHora $asignacion) {
            MotorNotificaciones::alActualizarAsignacion($asignacion);
            MotorNotificaciones::revisarAsignacion($asignacion);
        });

        // Notificaciones: al crear una tarea se avisa al trabajador, y si la fecha límite
        // está cerca o ya pasó, se avisa al tiro.
        AsignacionHora::created(function (AsignacionHora $asignacion) {
            MotorNotificaciones::alCrearAsignacion($asignacion);
            MotorNotificaciones::revisarAsignacion($asignacion);
        });

        // Notificaciones: datos para la campana (barra superior) y el menú lateral.
        View::composer(['partials.das-navbar', 'partials.das-sidebar', 'partials.app-navbar', 'partials.app-sidebar'], function ($view) {
            $noLeidas = 0;
            $recientes = collect();

            // Administrador y Usuario tienen su propia campana (cada uno ve solo lo suyo)
            if (Auth::check()) {
                try {
                    MotorNotificaciones::revisarVencimientos();

                    $noLeidas = Notificacion::where('usuario_id', Auth::id())->noLeidas()->count();
                    $recientes = Notificacion::where('usuario_id', Auth::id())
                        ->orderByDesc('created_at')
                        ->orderByDesc('id')
                        ->limit(6)
                        ->get();
                } catch (\Throwable $e) {
                    report($e); // si falta la tabla, la página igual carga
                }
            }

            $view->with('notifNoLeidas', $noLeidas)->with('notifRecientes', $recientes);
        });

        // Bitácora: inicios y cierres de sesión.
        Event::listen(Login::class, function (Login $evento) {
            Bitacora::registrar(
                'Inicio de sesión',
                'Sesión',
                'Inició sesión en el sistema',
                null,
                (int) $evento->user->getAuthIdentifier()
            );
        });

        Event::listen(Logout::class, function (Logout $evento) {
            if ($evento->user) {
                Bitacora::registrar(
                    'Cierre de sesión',
                    'Sesión',
                    'Cerró sesión',
                    null,
                    (int) $evento->user->getAuthIdentifier()
                );
            }
        });

        Event::listen(Failed::class, function (Failed $evento) {
            $correo = $evento->credentials['email'] ?? 'sin correo';

            Bitacora::registrar(
                'Intento fallido',
                'Sesión',
                'Intento de inicio de sesión fallido con el correo ' . $correo,
                null,
                $evento->user ? (int) $evento->user->getAuthIdentifier() : null
            );
        });
    }
}
