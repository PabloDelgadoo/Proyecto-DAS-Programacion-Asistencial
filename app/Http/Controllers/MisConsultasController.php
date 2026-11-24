<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\AsignacionHora;
use App\Models\Configuracion;
use App\Models\Consulta;
use Carbon\Carbon;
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

        // Semáforo de cumplimiento personal del mes en curso.
        $tareas = AsignacionHora::where('usuario_id', $usuarioActual->id)->get();
        $semaforo = $this->semaforoPersonal($tareas);

        // Lo que el profesional tiene que hacer hoy según su agenda.
        $agendaHoy = $this->agendaDeHoy((int) $usuarioActual->id);

        return view('misConsultas', compact(
            'consultas', 'metricas', 'usuarioActual', 'hayFiltros', 'tareasPendientes', 'semaforo', 'agendaHoy'
        ));
    }

    /**
     * Bloques de la agenda del profesional que corresponden al día de hoy.
     */
    private function agendaDeHoy(int $usuarioId): array
    {
        $hoy = Carbon::now('America/Santiago');

        $dias = [1 => 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado', 'domingo'];
        $meses = [1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
            'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

        try {
            $bloques = Agenda::with('actividad')
                ->delUsuario($usuarioId)
                ->delPeriodo($hoy->year, $hoy->month)
                ->where('dia_semana', $hoy->isoWeekday())
                // bloques semanales o de la fecha de hoy
                ->where(fn ($q) => $q->whereNull('fecha')->orWhereDate('fecha', $hoy->toDateString()))
                ->orderBy('hora_inicio')
                ->get();
        } catch (\Throwable $e) {
            report($e); // si falta la tabla, la página igual carga
            $bloques = collect();
        }

        $horaActual = $hoy->format('H:i:s');

        return [
            'fecha' => ucfirst($dias[$hoy->isoWeekday()]) . ' ' . $hoy->day . ' de ' . $meses[$hoy->month],
            'bloques' => $bloques->map(fn (Agenda $bloque) => [
                'inicio' => substr((string) $bloque->hora_inicio, 0, 5),
                'fin' => substr((string) $bloque->hora_fin, 0, 5),
                'actividad' => $bloque->actividad?->nombre ?? 'Sin actividad',
                'cupos' => (int) $bloque->cupos,
                'horas' => $bloque->duracionHoras(),
                'estado' => $horaActual >= (string) $bloque->hora_fin ? 'terminado'
                    : ($horaActual >= (string) $bloque->hora_inicio ? 'en_curso' : 'pendiente'),
            ]),
            'horas' => round($bloques->sum(fn (Agenda $bloque) => $bloque->duracionHoras()), 2),
            'cupos' => (int) $bloques->sum('cupos'),
        ];
    }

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
        // Las horas que superan lo programado no suman: una tarea con horas de más
        // no debe compensar a otra atrasada.
        $ejecutadas = (float) $delMes->sum(fn ($t) => min((float) $t->horas_ejecutadas, (float) $t->horas_programadas));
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
