<?php

namespace App\Http\Controllers;

use App\Models\AsignacionHora;
use App\Models\Configuracion;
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

        // Semáforo personal: avance de horas de las tareas del mes actual.
        $semaforo = $this->semaforoPersonal(
            AsignacionHora::where('usuario_id', $usuarioActual->id)->get()
        );

        return view('misConsultas', compact('consultas', 'metricas', 'usuarioActual', 'hayFiltros', 'tareasPendientes', 'semaforo'));
    }

    /**
     * Semáforo de cumplimiento personal: compara las horas ejecutadas con las
     * programadas en las tareas del mes actual, con los mismos umbrales del dashboard.
     */
    private function semaforoPersonal($tareas): array
    {
        try {
            $umbrales = Configuracion::umbrales();
        } catch (\Throwable $e) {
            $umbrales = ['amarillo' => 50, 'verde' => 80];
        }

        $hoy = now('America/Santiago');
        $delMes = $tareas->filter(fn ($t) => (int) $t->mes === $hoy->month && (int) $t->anio === $hoy->year);

        $programadas = (float) $delMes->sum('horas_programadas');
        $ejecutadas = (float) $delMes->sum('horas_ejecutadas');
        $porcentaje = $programadas > 0 ? (int) min(100, round($ejecutadas / $programadas * 100)) : 0;

        $color = fn (int $pct) => $pct >= $umbrales['verde'] ? 'verde' : ($pct >= $umbrales['amarillo'] ? 'amarillo' : 'rojo');

        // Cuántas tareas del mes van en cada color
        $conteo = ['verde' => 0, 'amarillo' => 0, 'rojo' => 0];
        foreach ($delMes as $t) {
            $p = (float) $t->horas_programadas;
            $pct = $p > 0 ? (int) min(100, round((float) $t->horas_ejecutadas / $p * 100)) : 0;
            $conteo[$color($pct)]++;
        }

        // Avance que debería llevar a esta altura del mes, como referencia
        $esperado = (int) round($hoy->day / $hoy->daysInMonth * 100);

        $estado = $delMes->isEmpty() ? 'sin' : $color($porcentaje);

        $mensajes = [
            'verde' => '¡Vas muy bien! Ya cumpliste la mayor parte de tus horas del mes.',
            'amarillo' => 'Vas a medio camino. Sigue registrando tus horas para llegar a la meta.',
            'rojo' => 'Atención: llevas pocas horas registradas. Revisa tus tareas pendientes.',
            'sin' => 'No tienes tareas asignadas para este mes.',
        ];

        $meses = [1 => 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio',
            'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

        return [
            'estado' => $estado,
            'porcentaje' => $porcentaje,
            'programadas' => $programadas,
            'ejecutadas' => $ejecutadas,
            'esperado' => $esperado,
            'conteo' => $conteo,
            'tareas' => $delMes->count(),
            'mensaje' => $mensajes[$estado],
            'periodo' => $meses[$hoy->month] . ' ' . $hoy->year,
            'umbrales' => $umbrales,
        ];
    }
}
