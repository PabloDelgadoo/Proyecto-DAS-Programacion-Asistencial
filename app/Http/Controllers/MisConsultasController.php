<?php

namespace App\Http\Controllers;

use App\Models\AsignacionHora;
use App\Models\Consulta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MisConsultasController extends Controller
{
    /**
     * Muestra solo las consultas asignadas al usuario que inició sesión.
     * (Son las que el Administrador asigna desde la vista de Usuarios.)
     */
    public function index(Request $request)
    {
        $usuarioActual = Auth::user();

        $base = Consulta::where('usuario_id', $usuarioActual->id);

        $buscar = mb_substr(trim((string) $request->query('buscar', '')), 0, 100);
        $estado = (string) $request->query('estado', '');

        $consultas = (clone $base)
            ->when($buscar !== '', fn ($q) => $q->where('nombre', 'like', '%' . $buscar . '%'))
            ->when($estado === 'cumplida', fn ($q) => $q->where('meta_mensual', '>', 0)->whereColumn('realizadas', '>=', 'meta_mensual'))
            ->when($estado === 'en_curso', fn ($q) => $q->where('realizadas', '>', 0)->whereColumn('realizadas', '<', 'meta_mensual'))
            ->when($estado === 'sin_avance', fn ($q) => $q->where('realizadas', 0))
            ->orderBy('nombre')
            ->get();

        $todas = (clone $base)->get();
        $metaTotal = (int) $todas->sum('meta_mensual');
        $realizadasTotal = (int) $todas->sum('realizadas');

        $metricas = [
            'asignadas' => $todas->count(),
            'meta' => $metaTotal,
            'realizadas' => $realizadasTotal,
            'cumplimiento' => $metaTotal > 0 ? min(100, round($realizadasTotal / $metaTotal * 100)) : 0,
            'cumplidas' => $todas->filter(fn ($c) => $c->meta_mensual > 0 && $c->realizadas >= $c->meta_mensual)->count(),
        ];

        $hayFiltros = $buscar !== '' || $estado !== '';

        // Solo se cuenta lo pendiente para enlazar a Asignación de Tareas;
        // las tareas se muestran en su propia página, no aquí.
        $tareasPendientes = AsignacionHora::where('usuario_id', $usuarioActual->id)
            ->whereColumn('horas_ejecutadas', '<', 'horas_programadas')
            ->count();

        return view('misConsultas', compact('consultas', 'metricas', 'usuarioActual', 'hayFiltros', 'tareasPendientes'));
    }
}
