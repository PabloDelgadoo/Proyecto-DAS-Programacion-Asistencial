<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\AsignacionHora;
use App\Models\RegistroHora;
use App\Models\TipoActividad;
use App\Models\Usuario;
use App\Services\MotorNotificaciones;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AsignacionHorasController extends Controller
{
    public function index()
    {
        $esAdmin = auth()->check()
            && auth()->user()->rol === 'Administrador';

        $usuarios = $esAdmin
            ? Usuario::all()
            : collect();

        $asignaciones = AsignacionHora::with([
            'usuario.establecimientoAsignado',
            'actividad.tipoActividad',
        ])
            ->when(!$esAdmin, function ($query) {
                $query->where('usuario_id', Auth::id());
            })
            ->orderByDesc('anio')
            ->orderByDesc('mes')
            ->get();

        $tiposActividad = $esAdmin
            ? TipoActividad::with([
                'actividades' => fn ($query) => $query->activas()->with('establecimiento')->orderBy('nombre'),
            ])
                ->where('activo', true)
                ->orderBy('nombre')
                ->get()
            : collect();

        return view('asignacion_horas', compact(
            'usuarios',
            'asignaciones',
            'esAdmin',
            'tiposActividad'
        ));
    }

    /** Editar una tarea completa: usuario, actividad, período, fecha límite y horas. */
    public function update(Request $request, $id)
    {
        abort_unless(
            Auth::user()?->rol === 'Administrador',
            403,
            'No tienes permiso para editar esta tarea.'
        );

        $asignacion = AsignacionHora::findOrFail($id);

        $datos = $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'actividad_id' => 'required|exists:actividades,id',
            'mes' => 'required|integer|between:1,12',
            'anio' => 'required|integer|min:2020|max:2100',
            'horas_programadas' => 'required|numeric|min:0|max:9999',
            'horas_ejecutadas' => 'required|numeric|min:0|max:9999',
            'fecha_limite' => 'required|date',
        ], [], [
            'usuario_id' => 'usuario',
            'actividad_id' => 'actividad',
            'anio' => 'año',
            'horas_programadas' => 'horas programadas',
            'horas_ejecutadas' => 'horas ejecutadas',
            'fecha_limite' => 'fecha límite',
        ]);

        $usuario = Usuario::findOrFail($datos['usuario_id']);
        $actividad = Actividad::findOrFail($datos['actividad_id']);

        $cambiaActividad = (int) $asignacion->actividad_id !== (int) $actividad->id;
        $cambiaUsuario = (int) $asignacion->usuario_id !== (int) $usuario->id;

        // Una actividad inactiva solo se acepta si la tarea ya la tenía
        if ($cambiaActividad && !$actividad->activo) {
            throw ValidationException::withMessages([
                'actividad_id' => 'La actividad seleccionada está inactiva.',
            ]);
        }

        if (($cambiaActividad || $cambiaUsuario) && !$actividad->disponibleEn($usuario->establecimiento_id)) {
            throw ValidationException::withMessages([
                'actividad_id' => 'La actividad no está disponible para el establecimiento del usuario.',
            ]);
        }

        // No puede quedar repetida con otra tarea del mismo usuario en el mismo período
        $existe = AsignacionHora::where('usuario_id', $usuario->id)
            ->where('actividad_id', $actividad->id)
            ->where('mes', $datos['mes'])
            ->where('anio', $datos['anio'])
            ->where('id', '!=', $asignacion->id)
            ->exists();

        if ($existe) {
            throw ValidationException::withMessages([
                'actividad_id' => 'El usuario ya tiene esta actividad asignada en el período seleccionado.',
            ]);
        }

        $asignacion->fill($datos)->save();

        return redirect()->back()->with(
            'success',
            'La tarea se actualizó correctamente.'
        );
    }

    /**
     * El usuario registra las horas que trabajó en una de sus propias tareas.
     * Las horas se suman a las ejecutadas, sin pasarse de las programadas.
     */
    public function registrarHoras(Request $request, $id)
    {
        // Solo puede registrar horas en una tarea que sea suya
        $asignacion = AsignacionHora::with('actividad')
            ->where('id', $id)
            ->where('usuario_id', Auth::id())
            ->firstOrFail();

        $datos = $request->validate([
            'horas' => 'required|numeric|min:0.5|max:24',
        ], [
            'horas.required' => 'Ingresa las horas que trabajaste.',
            'horas.numeric' => 'Las horas deben ser un número.',
            'horas.min' => 'Debes registrar al menos 0,5 horas.',
            'horas.max' => 'No puedes registrar más de 24 horas de una vez.',
        ]);

        $pendientes = max(0, (float) $asignacion->horas_programadas - (float) $asignacion->horas_ejecutadas);
        $horas = (float) $datos['horas'];

        if ($pendientes <= 0) {
            throw ValidationException::withMessages([
                'horas' => 'Esta tarea ya tiene todas sus horas registradas.',
            ]);
        }

        if ($horas > $pendientes) {
            throw ValidationException::withMessages([
                'horas' => 'Solo quedan ' . number_format($pendientes, 2, ',', '.') . ' h pendientes en esta tarea.',
            ]);
        }

        $hoy = now('America/Santiago')->toDateString();

        if (RegistroHora::where('usuario_id', Auth::id())->whereDate('fecha', $hoy)->sum('horas') + $horas > RegistroDiarioController::MAX_HORAS_DIA) {
            throw ValidationException::withMessages([
                'horas' => 'En un día no puedes registrar más de ' . RegistroDiarioController::MAX_HORAS_DIA . ' horas.',
            ]);
        }

        DB::transaction(function () use ($asignacion, $horas, $hoy) {
            // Queda también en el registro diario, con la fecha de hoy
            RegistroHora::create([
                'usuario_id' => Auth::id(),
                'asignacion_hora_id' => $asignacion->id,
                'fecha' => $hoy,
                'horas' => $horas,
            ]);

            $asignacion->horas_ejecutadas = (float) $asignacion->horas_ejecutadas + $horas;
            $asignacion->save();
        });

        $tarea = $asignacion->actividad?->nombre ?? 'la tarea';
        $mensaje = 'Registraste ' . number_format($horas, 2, ',', '.') . ' h en «' . $tarea . '».';

        if (MotorNotificaciones::revisarMesCumplido((int) Auth::id(), (int) $asignacion->mes, (int) $asignacion->anio)) {
            $mensaje .= ' ¡Con esto cumpliste todas tus horas del mes!';
        }

        return back()->with('success', $mensaje);
    }

    public function store(Request $request)
    {
        abort_unless(
            Auth::user()?->rol === 'Administrador',
            403
        );

        $datos = $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'actividad_id' => 'required|exists:actividades,id',
            'mes' => 'required|integer|between:1,12',
            'anio' => 'required|integer|min:2020|max:2100',
            'horas_programadas' => 'required|numeric|min:0',
            'fecha_limite' => 'required|date',
        ]);

        $usuario = Usuario::findOrFail($datos['usuario_id']);
        $actividad = Actividad::findOrFail($datos['actividad_id']);

        if (!$actividad->activo) {
            throw ValidationException::withMessages([
                'actividad_id' => 'La actividad seleccionada está inactiva.',
            ]);
        }

        if (!$actividad->disponibleEn($usuario->establecimiento_id)) {
            throw ValidationException::withMessages([
                'actividad_id' => 'La actividad no está disponible para el establecimiento del usuario.',
            ]);
        }

        $existe = AsignacionHora::where('usuario_id', $usuario->id)
            ->where('actividad_id', $actividad->id)
            ->where('mes', $datos['mes'])
            ->where('anio', $datos['anio'])
            ->exists();

        if ($existe) {
            throw ValidationException::withMessages([
                'actividad_id' => 'El usuario ya tiene esta actividad asignada en el período seleccionado.',
            ]);
        }

        $datos['horas_ejecutadas'] = 0;

        AsignacionHora::create($datos);

        return redirect()
            ->back()
            ->with('success', 'Tarea asignada correctamente.');
    }

    public function destroy(Request $request, Usuario $usuario)
    {
        abort_unless(
            auth()->user()?->rol === 'Administrador',
            403
        );

        $datos = $request->validate([
            'asignacion_id' => 'required|integer|exists:asignacion_horas,id',
        ]);

        $asignacion = $usuario->asignacionesHoras()->findOrFail($datos['asignacion_id']);
        $asignacion->delete();

        return back()->with('success', 'Tarea eliminada correctamente.');
    }
}
