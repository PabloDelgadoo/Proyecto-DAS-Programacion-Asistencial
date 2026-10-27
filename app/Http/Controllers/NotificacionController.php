<?php

namespace App\Http\Controllers;

use App\Models\Notificacion;
use App\Services\MotorAlertas;
use App\Services\MotorNotificaciones;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificacionController extends Controller
{
    /** Página con todas las notificaciones del administrador. */
    public function index(Request $request)
    {
        $this->soloAdministrador();

        MotorNotificaciones::revisarVencimientos();

        try {
            MotorAlertas::evaluar();
        } catch (\Throwable $e) {
            report($e);
        }

        $soloNoLeidas = $request->query('ver') === 'no_leidas';

        $notificaciones = Notificacion::where('usuario_id', Auth::id())
            ->when($soloNoLeidas, fn ($q) => $q->noLeidas())
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $totalNoLeidas = Notificacion::where('usuario_id', Auth::id())->noLeidas()->count();
        $diasAviso = MotorNotificaciones::diasAviso();

        return view('notificaciones', compact('notificaciones', 'soloNoLeidas', 'totalNoLeidas', 'diasAviso'));
    }

    /** Marca una notificación como leída y lleva a la página relacionada. */
    public function leer(Notificacion $notificacion)
    {
        $this->soloAdministrador();
        abort_unless((int) $notificacion->usuario_id === (int) Auth::id(), 403);

        if (!$notificacion->leida_at) {
            $notificacion->update(['leida_at' => now()]);
        }

        return redirect($notificacion->url ?: route('notificaciones.index'));
    }

    /** Marca todas como leídas. */
    public function leerTodas()
    {
        $this->soloAdministrador();

        Notificacion::where('usuario_id', Auth::id())
            ->noLeidas()
            ->update(['leida_at' => now()]);

        return back()->with('success', 'Todas las notificaciones quedaron como leídas.');
    }

    private function soloAdministrador(): void
    {
        abort_unless(Auth::user()?->rol === 'Administrador', 403, 'Las notificaciones son solo para el administrador.');
    }
}
