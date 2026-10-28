<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\AsignacionHora;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

    public function update(Request $request, $id)
    {
        abort_unless(
            Auth::user()?->rol === 'Administrador',
            403,
            'No tienes permiso para editar estas horas.'
        );

        $datos = $request->validate([
            'horas_programadas' => 'required|numeric|min:0|max:9999',
            'horas_ejecutadas' => 'required|numeric|min:0|max:9999',
        ]);

        $asignacion = AsignacionHora::findOrFail($id);

        $asignacion->horas_programadas = $datos['horas_programadas'];
        $asignacion->horas_ejecutadas = $datos['horas_ejecutadas'];

        $asignacion->save();

        return redirect()->back()->with(
            'success',
            'Las horas se actualizaron correctamente.'
        );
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

    public function destroy(Request $request, $id)
    {
        abort_unless(
            auth()->user()?->rol === 'Administrador',
            403
        );

        $datos = $request->validate([
            'asignacion_id' => 'required|exists:asignacion_horas,id',
        ]);

        $asignacion = AsignacionHora::where('id', $datos['asignacion_id'])
            ->where('usuario_id', $id)
            ->firstOrFail();

        $asignacion->delete();

        return back()->with('success', 'Tarea eliminada correctamente.');
    }
}
