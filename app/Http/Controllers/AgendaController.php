<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Agenda;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AgendaController extends Controller
{
    private function soloAdministrador(): void
    {
        abort_unless(
            Auth::user()?->rol === 'Administrador',
            403,
            'No tienes permiso para administrar agendas.'
        );
    }

    public function index(Request $request)
    {
        $this->soloAdministrador();

        [$anio, $mes] = $this->periodo($request);
        $usuarioId = $this->enteroPositivo($request->query('usuario_id'));

        $agendas = Agenda::with([
            'usuario.establecimientoAsignado',
            'actividad.tipoActividad',
        ])
            ->delPeriodo($anio, $mes)
            ->when($usuarioId, fn ($query) => $query->where('usuario_id', $usuarioId))
            ->orderBy('dia_semana')
            ->orderBy('hora_inicio')
            ->orderBy('usuario_id')
            ->get();

        $usuarios = Usuario::with('establecimientoAsignado')
            ->where('rol', 'Usuario')
            ->orderBy('apellido')
            ->orderBy('nombre')
            ->get();

        $tiposActividad = TipoActividad::with([
            'actividades' => fn ($query) => $query->activas()
                ->with('establecimiento')
                ->orderBy('nombre'),
        ])
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        $resumen = $agendas
            ->groupBy('usuario_id')
            ->map(function ($bloques) {
                $usuario = $bloques->first()->usuario;
                $semanal = $bloques->sum(fn (Agenda $bloque) => $bloque->duracionHoras());
                $mensual = $bloques->sum(fn (Agenda $bloque) => $bloque->horasDelMes());
                $cupos = $bloques->sum(
                    fn (Agenda $bloque) => $bloque->cupos * count($bloque->ocurrenciasEnMes())
                );

                return (object) [
                    'usuario' => $usuario,
                    'bloques' => $bloques->count(),
                    'horas_semana' => round($semanal, 2),
                    'horas_mes' => round($mensual, 2),
                    'cupos_mes' => $cupos,
                    'contrato' => $usuario?->horas_semana,
                ];
            })
            ->sortBy(fn ($fila) => mb_strtolower(
                trim(($fila->usuario?->apellido ?? '') . ' ' . ($fila->usuario?->nombre ?? ''))
            ))
            ->values();

        $totales = [
            'profesionales' => $agendas->pluck('usuario_id')->unique()->count(),
            'bloques' => $agendas->count(),
            'horas_semana' => round($agendas->sum(fn (Agenda $bloque) => $bloque->duracionHoras()), 2),
            'horas_mes' => round($agendas->sum(fn (Agenda $bloque) => $bloque->horasDelMes()), 2),
            'cupos_mes' => $agendas->sum(
                fn (Agenda $bloque) => $bloque->cupos * count($bloque->ocurrenciasEnMes())
            ),
        ];

        $hayFiltros = $usuarioId !== null;

        return view('agendas', compact(
            'agendas',
            'usuarios',
            'tiposActividad',
            'resumen',
            'totales',
            'anio',
            'mes',
            'usuarioId',
            'hayFiltros'
        ));
    }

    public function store(Request $request)
    {
        $this->soloAdministrador();

        $datos = $this->validar($request);
        $datos['hora_inicio'] = $this->normalizarHora($datos['hora_inicio']);
        $datos['hora_fin'] = $this->normalizarHora($datos['hora_fin']);

        $this->verificarSolape($datos);

        Agenda::create($datos);

        return redirect()
            ->back()
            ->with('success', 'Bloque de agenda creado correctamente.');
    }

    public function update(Request $request, Agenda $agenda)
    {
        $this->soloAdministrador();

        $datos = $this->validar($request);
        $datos['hora_inicio'] = $this->normalizarHora($datos['hora_inicio']);
        $datos['hora_fin'] = $this->normalizarHora($datos['hora_fin']);

        $this->verificarSolape($datos, $agenda->id);

        $agenda->update($datos);

        return redirect()
            ->back()
            ->with('success', 'Bloque de agenda actualizado correctamente.');
    }

    public function destroy(Agenda $agenda)
    {
        $this->soloAdministrador();

        $agenda->delete();

        return redirect()
            ->back()
            ->with('success', 'Bloque de agenda eliminado correctamente.');
    }

    /** Agenda del profesional autenticado, en modo solo lectura. */
    public function miAgenda(Request $request)
    {
        [$anio, $mes] = $this->periodo($request);

        $agendas = Agenda::with(['actividad.tipoActividad'])
            ->delUsuario(Auth::id())
            ->delPeriodo($anio, $mes)
            ->orderBy('dia_semana')
            ->orderBy('hora_inicio')
            ->get();

        $totales = [
            'bloques' => $agendas->count(),
            'horas_semana' => round($agendas->sum(fn (Agenda $bloque) => $bloque->duracionHoras()), 2),
            'horas_mes' => round($agendas->sum(fn (Agenda $bloque) => $bloque->horasDelMes()), 2),
            'cupos_mes' => $agendas->sum(
                fn (Agenda $bloque) => $bloque->cupos * count($bloque->ocurrenciasEnMes())
            ),
        ];

        $porDia = $agendas->groupBy('dia_semana');

        // Calendario del mes: semanas de lunes a domingo con los bloques de cada día.
        $hoy = Carbon::now('America/Santiago')->startOfDay();
        $primero = Carbon::create($anio, $mes, 1, 0, 0, 0, 'America/Santiago');
        $inicio = $primero->copy()->startOfWeek(Carbon::MONDAY);
        $fin = $primero->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $semanas = [];
        for ($fecha = $inicio->copy(); $fecha->lte($fin); $fecha->addDay()) {
            $delMes = $fecha->month === $mes;
            $bloques = $delMes ? $porDia->get($fecha->isoWeekday(), collect()) : collect();

            $semanas[$fecha->copy()->startOfWeek(Carbon::MONDAY)->toDateString()][] = [
                'fecha' => $fecha->copy(),
                'del_mes' => $delMes,
                'es_hoy' => $fecha->isSameDay($hoy),
                'fin_de_semana' => $fecha->isoWeekday() >= 6,
                'bloques' => $bloques,
                'horas' => round($bloques->sum(fn (Agenda $bloque) => $bloque->duracionHoras()), 2),
            ];
        }
        $semanas = array_values($semanas);

        $diasConAtencion = collect($semanas)->flatten(1)
            ->filter(fn ($dia) => $dia['del_mes'] && $dia['bloques']->isNotEmpty())
            ->count();

        return view('mi_agenda', compact('agendas', 'porDia', 'totales', 'anio', 'mes', 'semanas', 'diasConAtencion'));
    }

    private function validar(Request $request): array
    {
        $datos = $request->validate([
            'usuario_id' => 'required|integer|exists:usuarios,id',
            'actividad_id' => 'required|integer|exists:actividades,id',
            'anio' => 'required|integer|min:2020|max:2100',
            'mes' => 'required|integer|between:1,12',
            'dia_semana' => 'required|integer|between:1,7',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
            'cupos' => 'required|integer|min:1|max:999',
        ], [
            'hora_fin.after' => 'La hora de término debe ser posterior a la hora de inicio.',
            'dia_semana.between' => 'Selecciona un día de la semana válido.',
            'cupos.min' => 'Cada bloque debe tener al menos un cupo.',
        ], [
            'usuario_id' => 'profesional',
            'actividad_id' => 'actividad',
            'anio' => 'año',
            'hora_inicio' => 'hora de inicio',
            'hora_fin' => 'hora de término',
            'dia_semana' => 'día de la semana',
        ]);

        $actividad = Actividad::findOrFail($datos['actividad_id']);

        if (!$actividad->activo) {
            throw ValidationException::withMessages([
                'actividad_id' => 'La actividad seleccionada está inactiva.',
            ]);
        }

        return $datos;
    }

    private function verificarSolape(array $datos, ?int $ignorarId = null): void
    {
        $choque = Agenda::where('usuario_id', $datos['usuario_id'])
            ->where('anio', $datos['anio'])
            ->where('mes', $datos['mes'])
            ->where('dia_semana', $datos['dia_semana'])
            ->when($ignorarId, fn ($query) => $query->where('id', '!=', $ignorarId))
            ->where('hora_inicio', '<', $datos['hora_fin'])
            ->where('hora_fin', '>', $datos['hora_inicio'])
            ->first();

        if ($choque) {
            throw ValidationException::withMessages([
                'hora_inicio' => 'El profesional ya tiene un bloque de '
                    . mb_strtolower($choque->nombreDia())
                    . ' de ' . substr($choque->hora_inicio, 0, 5)
                    . ' a ' . substr($choque->hora_fin, 0, 5)
                    . ' h en ese período.',
            ]);
        }
    }

    private function periodo(Request $request): array
    {
        $ahora = Carbon::now('America/Santiago');

        $anio = (int) $request->query('anio', $ahora->year);
        if ($anio < 2020 || $anio > 2100) {
            $anio = $ahora->year;
        }

        $mes = (int) $request->query('mes', $ahora->month);
        if ($mes < 1 || $mes > 12) {
            $mes = $ahora->month;
        }

        return [$anio, $mes];
    }

    private function enteroPositivo($valor): ?int
    {
        return is_numeric($valor) && (int) $valor > 0 ? (int) $valor : null;
    }

    private function normalizarHora(string $hora): string
    {
        return Carbon::createFromFormat('H:i', $hora)->format('H:i:s');
    }
}
