<?php

namespace App\Http\Controllers;

use App\Models\AlertaGenerada;
use App\Models\Bitacora;
use App\Models\Configuracion;
use App\Models\ReglaAlerta;
use App\Services\MotorAlertas;
use App\Services\MotorNotificaciones;
use App\Services\RegistroAlertas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlertaController extends Controller
{
    public function index()
    {
        $this->soloAdministrador();

        $reglas = ReglaAlerta::orderBy('id')->get();

        $historial = AlertaGenerada::with('regla')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(25)
            ->get();

        $totalAlertas = AlertaGenerada::count();

        return view('alertas', [
            'reglas' => $reglas,
            'historial' => $historial,
            'totalAlertas' => $totalAlertas,
            'correoActivo' => RegistroAlertas::correoActivo(),
            'destinatarios' => RegistroAlertas::destinatarios(),
            'ultimaEvaluacion' => Configuracion::obtener('alertas_ultima_evaluacion'),
            'ultimaEvaluacionOrigen' => Configuracion::obtener('alertas_ultima_evaluacion_origen'),
        ]);
    }

    public function update(Request $request, ReglaAlerta $regla)
    {
        $this->soloAdministrador();

        $parametros = $regla->parametros ?? [];

        if ($regla->tipo === 'por_vencer') {
            $datos = $request->validate([
                'dias' => ['required', 'integer', 'min:1', 'max:30'],
            ], [
                'dias.required' => 'Debes indicar los días de aviso.',
                'dias.integer' => 'Los días de aviso deben ser un número entero.',
                'dias.min' => 'Los días de aviso deben ser al menos 1.',
                'dias.max' => 'Los días de aviso no pueden superar 30.',
            ]);

            $parametros = ['dias' => (int) $datos['dias']];
        } elseif ($regla->tipo === 'brecha_mensual' || $regla->tipo === 'establecimiento_bajo') {
            $datos = $request->validate([
                'umbral' => ['required', 'numeric', 'min:1', 'max:100'],
            ], [
                'umbral.required' => 'Debes indicar el umbral.',
                'umbral.numeric' => 'El umbral debe ser un número.',
                'umbral.min' => 'El umbral debe ser al menos 1%.',
                'umbral.max' => 'El umbral no puede superar 100%.',
            ]);

            $parametros = ['umbral' => round((float) $datos['umbral'], 1)];
        } elseif ($regla->tipo === 'sin_ejecucion') {
            $datos = $request->validate([
                'meses' => ['required', 'integer', 'min:1', 'max:12'],
            ], [
                'meses.required' => 'Debes indicar la cantidad de meses.',
                'meses.integer' => 'La cantidad de meses debe ser un número entero.',
                'meses.min' => 'La cantidad de meses debe ser al menos 1.',
                'meses.max' => 'La cantidad de meses no puede superar 12.',
            ]);

            $parametros = ['meses' => (int) $datos['meses']];
        }

        $regla->update([
            'activa' => $request->boolean('activa'),
            'parametros' => $parametros,
        ]);

        Bitacora::registrar(
            'Alerta',
            'Reglas',
            'Actualizó la regla «' . $regla->nombre . '» (' . ($regla->activa ? 'activa' : 'inactiva') . ')'
        );

        return redirect()->route('alertas.index')
            ->with('success', 'Regla «' . $regla->nombre . '» actualizada correctamente.');
    }

    public function evaluar()
    {
        $this->soloAdministrador();

        $creadas = MotorAlertas::evaluar('manual', true);
        MotorNotificaciones::revisarVencimientos(true, true);

        Bitacora::registrar(
            'Alerta',
            'Reglas',
            'Evaluó las reglas de alerta: ' . $creadas . ' notificación(es) nueva(s)'
        );

        $enviados = AlertaGenerada::whereBetween('created_at', [
            now('America/Santiago')->startOfDay()->utc(),
            now('America/Santiago')->endOfDay()->utc(),
        ])
            ->where('correo_estado', 'enviado')
            ->count();

        $mensaje = $creadas > 0
            ? 'Se generaron ' . $creadas . ' notificación(es) nueva(s).'
            : 'No hubo alertas nuevas para el período evaluado.';

        if ($enviados > 0) {
            $mensaje .= ' Se enviaron ' . $enviados . ' correo(s) de aviso.';
        }

        return redirect()->route('alertas.index')->with('success', $mensaje);
    }

    private function soloAdministrador(): void
    {
        abort_unless(
            Auth::user()?->rol === 'Administrador',
            403,
            'No tienes permiso para administrar las alertas.'
        );
    }
}
