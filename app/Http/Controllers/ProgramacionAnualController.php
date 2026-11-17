<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\AsignacionHora;
use App\Models\Configuracion;
use App\Models\Establecimiento;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Programación anual: consulta la matriz de 12 meses por profesional y permite
 * cargar en una sola operación las horas comprometidas de cada mes (MI2).
 * La programación mensual se sigue administrando en Asignación de tareas.
 */
class ProgramacionAnualController extends Controller
{
    private const MESES = [
        1 => 'Ene', 2 => 'Feb', 3 => 'Mar', 4 => 'Abr', 5 => 'May', 6 => 'Jun',
        7 => 'Jul', 8 => 'Ago', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic',
    ];

    public function index(Request $request)
    {
        $this->soloAdministrador();

        $anios = AsignacionHora::distinct()->orderByDesc('anio')->pluck('anio');

        if ($anios->isEmpty()) {
            $anios = collect([now('America/Santiago')->year]);
        }

        $anio = (int) $request->input('anio', $anios->first());
        $establecimientoId = $request->input('establecimiento_id');

        $usuarios = Usuario::with('establecimientoAsignado')
            ->where('rol', 'Usuario')
            ->when($establecimientoId, fn ($query) => $query->where('establecimiento_id', $establecimientoId))
            ->orderBy('apellido')
            ->orderBy('nombre')
            ->get();

        $asignaciones = AsignacionHora::where('anio', $anio)
            ->when($establecimientoId, function ($query) use ($establecimientoId) {
                $query->whereHas('usuario', fn ($usuario) => $usuario->where('establecimiento_id', $establecimientoId));
            })
            ->get(['usuario_id', 'mes', 'horas_programadas', 'horas_ejecutadas']);

        $umbrales = Configuracion::umbrales();

        $filas = $usuarios
            ->map(fn ($usuario) => $this->filaAnual($usuario, $asignaciones, $umbrales))
            ->values();

        return view('programacion_anual', [
            'filas' => $filas,
            'anio' => $anio,
            'anios' => $anios,
            'meses' => self::MESES,
            'establecimientos' => Establecimiento::orderBy('nombre')->get(),
            'establecimientoId' => $establecimientoId,
            'umbralAmarillo' => $umbrales['amarillo'],
            'umbralVerde' => $umbrales['verde'],
            'tiposActividad' => TipoActividad::with([
                'actividades' => fn ($query) => $query->activas()->orderBy('nombre'),
            ])
                ->where('activo', true)
                ->orderBy('nombre')
                ->get(),
        ]);
    }

    public function guardar(Request $request)
    {
        $this->soloAdministrador();

        $datos = $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'actividad_id' => 'required|exists:actividades,id',
            'anio' => 'required|integer|min:2020|max:2100',
            'horas' => 'required|array',
            'horas.*' => 'nullable|numeric|min:0|max:9999',
        ], [
            'usuario_id.required' => 'Debes seleccionar un profesional.',
            'actividad_id.required' => 'Debes seleccionar una actividad.',
            'horas.required' => 'Ingresa las horas comprometidas por mes.',
            'horas.*.numeric' => 'Las horas de cada mes deben ser un número.',
            'horas.*.min' => 'Las horas de cada mes no pueden ser negativas.',
        ]);

        $usuario = Usuario::findOrFail($datos['usuario_id']);
        $actividad = Actividad::findOrFail($datos['actividad_id']);
        $anio = (int) $datos['anio'];

        if (!$actividad->activo) {
            throw ValidationException::withMessages([
                'actividad_id' => 'La actividad seleccionada está inactiva.',
            ]);
        }

        if (!$actividad->disponibleEn($usuario->establecimiento_id)) {
            throw ValidationException::withMessages([
                'actividad_id' => 'La actividad no está disponible para el establecimiento del profesional.',
            ]);
        }

        $creadas = 0;
        $actualizadas = 0;

        foreach ($datos['horas'] as $mes => $valor) {
            $mes = (int) $mes;
            $horas = $valor === null ? 0 : (float) $valor;

            if ($mes < 1 || $mes > 12 || $horas <= 0) {
                continue;
            }

            $asignacion = AsignacionHora::firstOrNew([
                'usuario_id' => $usuario->id,
                'actividad_id' => $actividad->id,
                'mes' => $mes,
                'anio' => $anio,
            ]);

            if ($asignacion->exists && (float) $asignacion->horas_programadas === $horas) {
                continue;
            }

            $asignacion->horas_programadas = $horas;
            $asignacion->fecha_limite = Carbon::create($anio, $mes, 1)->endOfMonth()->toDateString();
            $asignacion->save();

            $asignacion->wasRecentlyCreated ? $creadas++ : $actualizadas++;
        }

        if ($creadas + $actualizadas === 0) {
            throw ValidationException::withMessages([
                'horas' => 'Ingresa al menos un mes con horas comprometidas.',
            ]);
        }

        return redirect()
            ->route('programacion-anual.index', ['anio' => $anio])
            ->with(
                'success',
                'Programación anual guardada: ' . $creadas . ' mes(es) creado(s) y '
                    . $actualizadas . ' mes(es) actualizado(s).'
            );
    }

    private function filaAnual(Usuario $usuario, $asignaciones, array $umbrales): object
    {
        $delUsuario = $asignaciones->where('usuario_id', $usuario->id);
        $programadasPorMes = [];
        $ejecutadasPorMes = [];

        for ($mes = 1; $mes <= 12; $mes++) {
            $programadasPorMes[$mes] = (float) $delUsuario
                ->where('mes', $mes)
                ->sum('horas_programadas');
            $ejecutadasPorMes[$mes] = (float) $delUsuario
                ->where('mes', $mes)
                ->sum('horas_ejecutadas');
        }

        $programadas = array_sum($programadasPorMes);
        $ejecutadas = array_sum($ejecutadasPorMes);
        $porcentaje = $programadas > 0 ? round($ejecutadas / $programadas * 100, 1) : 0;

        if ($programadas <= 0) {
            [$estado, $clase] = ['Sin programación', 'border-slate-200 bg-slate-50 text-slate-500'];
        } elseif ($porcentaje < $umbrales['amarillo']) {
            [$estado, $clase] = ['Crítico', 'border-rose-200 bg-rose-50 text-rose-700'];
        } elseif ($porcentaje < $umbrales['verde']) {
            [$estado, $clase] = ['En seguimiento', 'border-amber-200 bg-amber-50 text-amber-700'];
        } else {
            [$estado, $clase] = ['Adecuado', 'border-emerald-200 bg-emerald-50 text-emerald-700'];
        }

        return (object) [
            'usuario' => $usuario,
            'establecimiento' => $usuario->establecimientoAsignado,
            'programadas_mes' => $programadasPorMes,
            'ejecutadas_mes' => $ejecutadasPorMes,
            'programadas' => $programadas,
            'ejecutadas' => $ejecutadas,
            'brecha' => $programadas - $ejecutadas,
            'porcentaje' => $porcentaje,
            'estado' => $estado,
            'clase_estado' => $clase,
        ];
    }

    private function soloAdministrador(): void
    {
        abort_unless(
            Auth::user()?->rol === 'Administrador',
            403,
            'No tienes permiso para administrar la programación anual.'
        );
    }
}
