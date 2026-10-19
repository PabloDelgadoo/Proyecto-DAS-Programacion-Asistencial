<?php

namespace App\Providers;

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
