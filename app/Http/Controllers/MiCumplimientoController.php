<?php

namespace App\Http\Controllers;

use App\Models\AsignacionHora;
use App\Models\Configuracion;
use App\Services\SerieCumplimiento;
use Illuminate\Support\Facades\Auth;

class MiCumplimientoController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();

        $asignaciones = AsignacionHora::with('actividad.tipoActividad')
            ->where('usuario_id', $usuario->id)
            ->orderByDesc('anio')
            ->orderByDesc('mes')
            ->get();

        $umbrales = Configuracion::umbrales();

        $serie = SerieCumplimiento::construir($asignaciones, $umbrales);

        // Período destacado: el mes actual si tiene datos; si no, el último con datos.
        $periodo = collect($serie)->last(fn ($mes) => $mes->tiene_datos);

        // Historial: solo meses con datos, del más reciente al más antiguo.
        $historial = collect($serie)
            ->filter(fn ($mes) => $mes->tiene_datos)
            ->reverse()
            ->values();

        $tareasPeriodo = $periodo
            ? $asignaciones->filter(
                fn ($asignacion) => (int) $asignacion->anio === $periodo->anio
                    && (int) $asignacion->mes === $periodo->mes
            )
            : collect();

        $tareasPendientes = $tareasPeriodo
            ->filter(fn ($asignacion) => (float) $asignacion->horas_ejecutadas < (float) $asignacion->horas_programadas)
            ->count();

        $esPeriodoActual = $periodo
            && $periodo->clave === now('America/Santiago')->format('Y-m');

        return view('mi_cumplimiento', compact(
            'usuario',
            'serie',
            'historial',
            'periodo',
            'tareasPeriodo',
            'tareasPendientes',
            'esPeriodoActual',
            'umbrales'
        ));
    }
}
