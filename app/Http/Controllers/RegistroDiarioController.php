<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\AsignacionHora;
use App\Models\RegistroHora;
use App\Services\MotorNotificaciones;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Registro diario: el trabajador anota en una sola pantalla las horas
 * que cumplió en el día, repartidas en sus tareas del mes.
 */
class RegistroDiarioController extends Controller
{
    private const ZONA = 'America/Santiago';

    /** Máximo de horas que se pueden registrar en un mismo día. */
    public const MAX_HORAS_DIA = 24;

    public function index(Request $request)
    {
        $usuarioId = Auth::id();
        $hoy = Carbon::now(self::ZONA)->startOfDay();
        $fecha = $this->fechaValida($request->query('fecha'), $hoy);

        $tareas = AsignacionHora::with('actividad')
            ->where('usuario_id', $usuarioId)
            ->where('mes', $fecha->month)
            ->where('anio', $fecha->year)
            ->orderBy('fecha_limite')
            ->get();

        $registros = RegistroHora::with('asignacion.actividad')
            ->where('usuario_id', $usuarioId)
            ->whereYear('fecha', $fecha->year)
            ->whereMonth('fecha', $fecha->month)
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->get();

        $delDia = $registros->filter(fn (RegistroHora $r) => $r->fecha->isSameDay($fecha))->values();
        $horasDelDia = (float) $delDia->sum('horas');

        // Sugerencia según la agenda: horas de los bloques de ese día, por actividad.
        $sugeridas = $this->horasSegunAgenda($usuarioId, $fecha);

        $programadas = (float) $tareas->sum('horas_programadas');
        $cumplidas = (float) $tareas->sum(
            fn (AsignacionHora $t) => min((float) $t->horas_ejecutadas, (float) $t->horas_programadas)
        );

        $resumen = [
            'programadas' => $programadas,
            'cumplidas' => $cumplidas,
            'pendientes' => max(0, $programadas - $cumplidas),
            'porcentaje' => $programadas <= 0 ? 0 : ($cumplidas >= $programadas ? 100 : (int) min(99, round($cumplidas / $programadas * 100))),
            'mes_cumplido' => $programadas > 0 && $cumplidas >= $programadas,
        ];

        // Historial del mes agrupado por día.
        $historial = $registros
            ->groupBy(fn (RegistroHora $r) => $r->fecha->toDateString())
            ->map(fn ($filas, $dia) => [
                'fecha' => Carbon::parse($dia, self::ZONA),
                'horas' => (float) $filas->sum('horas'),
                'detalle' => $filas,
            ])
            ->values();

        return view('registro_diario', [
            'fecha' => $fecha,
            'hoy' => $hoy,
            'minFecha' => $hoy->copy()->startOfMonth(),
            'tareas' => $tareas,
            'delDia' => $delDia,
            'horasDelDia' => $horasDelDia,
            'disponiblesDia' => max(0, self::MAX_HORAS_DIA - $horasDelDia),
            'sugeridas' => $sugeridas,
            'resumen' => $resumen,
            'historial' => $historial,
        ]);
    }

    public function store(Request $request)
    {
        $usuarioId = Auth::id();
        $hoy = Carbon::now(self::ZONA)->startOfDay();

        $datos = $request->validate([
            'fecha' => 'required|date',
            'horas' => 'required|array',
            'horas.*' => 'nullable|numeric|min:0|max:24',
            'comentario' => 'nullable|string|max:255',
        ], [
            'fecha.required' => 'Indica el día que vas a registrar.',
            'fecha.date' => 'La fecha no es válida.',
            'horas.required' => 'Ingresa las horas de al menos una tarea.',
            'horas.*.numeric' => 'Las horas deben ser un número.',
            'horas.*.min' => 'Las horas no pueden ser negativas.',
            'horas.*.max' => 'No puedes registrar más de 24 horas en una tarea.',
            'comentario.max' => 'El comentario puede tener hasta 255 caracteres.',
        ]);

        $fecha = Carbon::parse($datos['fecha'], self::ZONA)->startOfDay();

        if ($fecha->gt($hoy)) {
            throw ValidationException::withMessages(['fecha' => 'No puedes registrar horas de un día que todavía no llega.']);
        }

        if ($fecha->lt($hoy->copy()->startOfMonth())) {
            throw ValidationException::withMessages(['fecha' => 'Solo puedes registrar días del mes en curso.']);
        }

        // Solo las tareas con horas mayores a 0
        $ingresadas = collect($datos['horas'])
            ->map(fn ($valor) => round((float) str_replace(',', '.', (string) $valor), 2))
            ->filter(fn ($valor) => $valor > 0);

        if ($ingresadas->isEmpty()) {
            throw ValidationException::withMessages(['horas' => 'Ingresa las horas de al menos una tarea.']);
        }

        if ($ingresadas->contains(fn ($valor) => abs(round($valor * 4) - $valor * 4) > 0.0001)) {
            throw ValidationException::withMessages(['horas' => 'Registra las horas en tramos de 15 minutos (por ejemplo 1,25 o 2,5).']);
        }

        $tareas = AsignacionHora::with('actividad')
            ->where('usuario_id', $usuarioId)
            ->whereIn('id', $ingresadas->keys())
            ->get()
            ->keyBy('id');

        // Si alguna tarea no es del trabajador, se rechaza todo
        if ($tareas->count() !== $ingresadas->count()) {
            abort(404);
        }

        $errores = [];

        foreach ($ingresadas as $id => $horas) {
            $tarea = $tareas[$id];
            $nombre = $tarea->actividad?->nombre ?? 'la tarea';

            if ((int) $tarea->mes !== $fecha->month || (int) $tarea->anio !== $fecha->year) {
                $errores["horas.$id"] = "«{$nombre}» no es una tarea de este mes.";
                continue;
            }

            $pendientes = max(0, (float) $tarea->horas_programadas - (float) $tarea->horas_ejecutadas);

            if ($horas > $pendientes) {
                $errores["horas.$id"] = $pendientes > 0
                    ? "En «{$nombre}» solo quedan " . $this->formato($pendientes) . ' pendientes.'
                    : "«{$nombre}» ya tiene todas sus horas registradas.";
            }
        }

        $yaRegistradas = (float) RegistroHora::where('usuario_id', $usuarioId)
            ->whereDate('fecha', $fecha->toDateString())
            ->sum('horas');

        if ($yaRegistradas + $ingresadas->sum() > self::MAX_HORAS_DIA) {
            $errores['horas'] = 'En un día no puedes registrar más de ' . self::MAX_HORAS_DIA . ' h. Ese día ya tienes '
                . $this->formato($yaRegistradas) . '.';
        }

        if ($errores) {
            throw ValidationException::withMessages($errores);
        }

        DB::transaction(function () use ($ingresadas, $tareas, $usuarioId, $fecha, $datos) {
            foreach ($ingresadas as $id => $horas) {
                RegistroHora::create([
                    'usuario_id' => $usuarioId,
                    'asignacion_hora_id' => $id,
                    'fecha' => $fecha->toDateString(),
                    'horas' => $horas,
                    'comentario' => $datos['comentario'] ?? null,
                ]);

                $tarea = $tareas[$id];
                $tarea->horas_ejecutadas = (float) $tarea->horas_ejecutadas + $horas;
                $tarea->save(); // dispara la bitácora y el aviso de tarea completada
            }
        });

        $mensaje = 'Registraste ' . $this->formato($ingresadas->sum()) . ' del ' . $fecha->format('d/m/Y')
            . ' en ' . $ingresadas->count() . ($ingresadas->count() === 1 ? ' tarea.' : ' tareas.');

        if (MotorNotificaciones::revisarMesCumplido($usuarioId, $fecha->month, $fecha->year)) {
            $mensaje .= ' ¡Con esto cumpliste todas tus horas del mes!';
        }

        return redirect()
            ->route('registro-diario.index', ['fecha' => $fecha->toDateString()])
            ->with('success', $mensaje);
    }

    /** Quita un registro del día (por si el trabajador se equivocó) y descuenta sus horas. */
    public function destroy(RegistroHora $registro)
    {
        if ((int) $registro->usuario_id !== (int) Auth::id()) {
            abort(404);
        }

        $hoy = Carbon::now(self::ZONA)->startOfDay();

        if ($registro->fecha->lt($hoy->copy()->startOfMonth())) {
            return back()->with('error', 'Solo puedes quitar registros del mes en curso.');
        }

        $fecha = $registro->fecha->toDateString();

        DB::transaction(function () use ($registro) {
            $tarea = AsignacionHora::find($registro->asignacion_hora_id);

            if ($tarea) {
                $tarea->horas_ejecutadas = max(0, (float) $tarea->horas_ejecutadas - (float) $registro->horas);
                $tarea->save();
            }

            $registro->delete();
        });

        return redirect()
            ->route('registro-diario.index', ['fecha' => $fecha])
            ->with('success', 'Se quitó el registro de ' . $this->formato($registro->horas) . '.');
    }

    /** Fecha pedida, limitada al mes en curso y sin pasar de hoy. */
    private function fechaValida($valor, Carbon $hoy): Carbon
    {
        try {
            $fecha = $valor ? Carbon::parse($valor, self::ZONA)->startOfDay() : $hoy->copy();
        } catch (\Throwable $e) {
            $fecha = $hoy->copy();
        }

        if ($fecha->gt($hoy) || $fecha->lt($hoy->copy()->startOfMonth())) {
            return $hoy->copy();
        }

        return $fecha;
    }

    /** Horas de agenda de ese día, por actividad (sirve de sugerencia). */
    private function horasSegunAgenda(int $usuarioId, Carbon $fecha): array
    {
        try {
            return Agenda::delUsuario($usuarioId)
                ->delPeriodo($fecha->year, $fecha->month)
                ->where('dia_semana', $fecha->isoWeekday())
                // bloques semanales o de esta fecha puntual
                ->where(fn ($q) => $q->whereNull('fecha')->orWhereDate('fecha', $fecha->toDateString()))
                ->get()
                ->groupBy('actividad_id')
                ->map(fn ($bloques) => round($bloques->sum(fn (Agenda $b) => $b->duracionHoras()), 2))
                ->all();
        } catch (\Throwable $e) {
            report($e);

            return [];
        }
    }

    private function formato($valor): string
    {
        return rtrim(rtrim(number_format((float) $valor, 2, ',', '.'), '0'), ',') . ' h';
    }
}
