<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Establecimiento;
use App\Models\TipoActividad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ActividadController extends Controller
{
    private function soloAdministrador(): void
    {
        abort_unless(
            Auth::user()?->rol === 'Administrador',
            403,
            'No tienes permiso para administrar actividades.'
        );
    }

    public function index()
    {
        $this->soloAdministrador();

        $actividades = Actividad::with(['tipoActividad', 'establecimiento'])
            ->withCount('asignaciones')
            ->orderBy('nombre')
            ->get();

        $tipos = TipoActividad::where('activo', true)
            ->orderBy('nombre')
            ->get();

        $establecimientos = Establecimiento::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('actividades', compact('actividades', 'tipos', 'establecimientos'));
    }

    public function store(Request $request)
    {
        $this->soloAdministrador();

        $datos = $request->validate([
            'tipo_actividad_id' => 'required|integer|exists:tipos_actividad,id',
            'codigo' => 'required|string|max:30|unique:actividades,codigo',
            'nombre' => 'required|string|max:120|unique:actividades,nombre',
            'establecimiento_id' => 'nullable|integer|exists:establecimientos,id',
            'activo' => 'nullable|boolean',
        ], $this->mensajesValidacion(), $this->nombresCampos());

        Actividad::create([
            'tipo_actividad_id' => $datos['tipo_actividad_id'],
            'codigo' => $datos['codigo'],
            'nombre' => $datos['nombre'],
            'establecimiento_id' => $datos['establecimiento_id'] ?? null,
            'activo' => (bool) ($datos['activo'] ?? true),
        ]);

        return redirect()->route('actividades')
            ->with('success', 'Actividad creada correctamente.');
    }

    public function actualizar(Request $request, Actividad $actividad)
    {
        $this->soloAdministrador();

        $datos = $request->validate([
            'tipo_actividad_id' => 'required|integer|exists:tipos_actividad,id',
            'codigo' => [
                'required',
                'string',
                'max:30',
                Rule::unique('actividades', 'codigo')->ignore($actividad->id),
            ],
            'nombre' => [
                'required',
                'string',
                'max:120',
                Rule::unique('actividades', 'nombre')->ignore($actividad->id),
            ],
            'establecimiento_id' => 'nullable|integer|exists:establecimientos,id',
            'activo' => 'required|boolean',
        ], $this->mensajesValidacion(), $this->nombresCampos());

        $actividad->update([
            'tipo_actividad_id' => $datos['tipo_actividad_id'],
            'codigo' => $datos['codigo'],
            'nombre' => $datos['nombre'],
            'establecimiento_id' => $datos['establecimiento_id'] ?? null,
            'activo' => (bool) $datos['activo'],
        ]);

        return redirect()->route('actividades')
            ->with('success', 'Actividad actualizada correctamente.');
    }

    public function estado(Actividad $actividad)
    {
        $this->soloAdministrador();

        $actividad->update(['activo' => ! $actividad->activo]);

        return redirect()->route('actividades')
            ->with('success', $actividad->activo
                ? 'Actividad activada correctamente.'
                : 'Actividad desactivada correctamente.');
    }

    private function mensajesValidacion(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'max' => 'El campo :attribute no puede tener más de :max caracteres.',
            'unique' => 'El :attribute ingresado ya está registrado.',
            'exists' => 'El :attribute seleccionado no es válido.',
        ];
    }

    private function nombresCampos(): array
    {
        return [
            'tipo_actividad_id' => 'tipo de actividad',
            'codigo' => 'código',
            'nombre' => 'nombre',
            'establecimiento_id' => 'establecimiento',
            'activo' => 'estado',
        ];
    }
}
