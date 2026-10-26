<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use App\Models\Configuracion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        Configuracion::actualizar('semaforo_umbral_amarillo', (string) $datos['semaforo_umbral_amarillo']);
        Configuracion::actualizar('semaforo_umbral_verde', (string) $datos['semaforo_umbral_verde']);

        Bitacora::registrar(
            'Configuración',
            'Parámetros',
            'Actualizó los umbrales del semáforo: amarillo ' . $datos['semaforo_umbral_amarillo']
                . '%, verde ' . $datos['semaforo_umbral_verde'] . '%'
        );

        return redirect()->route('configuracion.index')
            ->with('success', 'Umbrales del semáforo actualizados correctamente.');
    }
}
