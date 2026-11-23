<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use App\Models\Configuracion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ConfiguracionController extends Controller
{
    private function soloAdministrador(): void
    {
        abort_unless(
            Auth::user()?->rol === 'Administrador',
            403,
            'No tienes permiso para modificar la configuración.'
        );
    }

    public function index()
    {
        $this->soloAdministrador();

        $valores = Configuracion::pluck('valor', 'clave');

        return view('configuracion', compact('valores'));
    }

    public function update(Request $request)
    {
        $this->soloAdministrador();

        $datos = $request->validate([
            'semaforo_umbral_amarillo' => ['required', 'integer', 'min:1', 'max:99'],
            'semaforo_umbral_verde' => ['required', 'integer', 'min:2', 'max:100', 'gt:semaforo_umbral_amarillo'],
            'alertas_correo_activo' => ['nullable', 'boolean'],
            'alertas_correo_destinatarios' => ['nullable', 'string', 'max:500'],
        ], [
            'semaforo_umbral_amarillo.required' => 'Debes indicar el umbral amarillo.',
            'semaforo_umbral_amarillo.integer' => 'El umbral amarillo debe ser un número entero.',
            'semaforo_umbral_amarillo.min' => 'El umbral amarillo debe ser al menos 1%.',
            'semaforo_umbral_amarillo.max' => 'El umbral amarillo no puede superar 99%.',
            'semaforo_umbral_verde.required' => 'Debes indicar el umbral verde.',
            'semaforo_umbral_verde.integer' => 'El umbral verde debe ser un número entero.',
            'semaforo_umbral_verde.min' => 'El umbral verde debe ser al menos 2%.',
            'semaforo_umbral_verde.max' => 'El umbral verde no puede superar 100%.',
            'semaforo_umbral_verde.gt' => 'El umbral verde debe ser mayor que el umbral amarillo.',
        ]);

        $correos = collect(preg_split('/[,;\s]+/', (string) ($datos['alertas_correo_destinatarios'] ?? '')))
            ->map(fn ($correo) => trim((string) $correo))
            ->filter()
            ->unique()
            ->values();

        $invalidos = $correos->reject(fn ($correo) => filter_var($correo, FILTER_VALIDATE_EMAIL));

        if ($invalidos->isNotEmpty()) {
            throw ValidationException::withMessages([
                'alertas_correo_destinatarios' => 'Revisa estos correos: ' . $invalidos->implode(', ') . '.',
            ]);
        }

        $correoActivo = $request->boolean('alertas_correo_activo');

        Configuracion::actualizar('semaforo_umbral_amarillo', (string) $datos['semaforo_umbral_amarillo']);
        Configuracion::actualizar('semaforo_umbral_verde', (string) $datos['semaforo_umbral_verde']);
        Configuracion::actualizar('alertas_correo_activo', $correoActivo ? '1' : '0');
        Configuracion::actualizar('alertas_correo_destinatarios', $correos->implode(', '));

        Bitacora::registrar(
            'Configuración',
            'Parámetros',
            'Actualizó los umbrales del semáforo: amarillo ' . $datos['semaforo_umbral_amarillo']
                . '%, verde ' . $datos['semaforo_umbral_verde'] . '%. Alertas por correo: '
                . ($correoActivo ? 'activas' : 'desactivadas')
                . ($correos->isEmpty() ? ' (sin destinatarios fijos)' : ' (' . $correos->count() . ' destinatario(s))')
        );

        return redirect()->route('configuracion.index')
            ->with('success', 'Configuración actualizada correctamente.');
    }
}
