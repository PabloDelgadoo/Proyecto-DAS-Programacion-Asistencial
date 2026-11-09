<?php

namespace App\Http\Controllers;

use App\Models\Establecimiento;
use App\Models\TipoEstablecimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class EstablecimientoController extends Controller
{
    private function soloAdministrador(): void
    {
        abort_unless(
            Auth::user()?->rol === 'Administrador',
            403,
            'No tienes permiso para administrar establecimientos.'
        );
    }

    public function index()
    {
        $this->soloAdministrador();

        $establecimientos = Establecimiento::with('tipoEstablecimiento')
            ->withCount('usuarios')
            ->orderBy('nombre')
            ->get();

        $tipos = TipoEstablecimiento::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('establecimientos', compact('establecimientos', 'tipos'));
    }

    public function store(Request $request)
    {
        $this->soloAdministrador();

        $datos = $request->validate([
            'nombre' => 'required|string|max:100|unique:establecimientos,nombre',
            'tipo_establecimiento_id' => 'required|integer|exists:tipos_establecimiento,id',
            'codigo' => 'nullable|string|max:30|unique:establecimientos,codigo',
            'comuna' => 'nullable|string|max:80',
            'direccion' => 'nullable|string|max:120',
            'activo' => 'nullable|boolean',
        ], $this->mensajesValidacion(), $this->nombresCampos());

        $establecimiento = Establecimiento::create([
            'nombre' => $datos['nombre'],
            'tipo_establecimiento_id' => $datos['tipo_establecimiento_id'],
            'codigo' => $datos['codigo'] ?? null,
            'comuna' => $datos['comuna'] ?? null,
            'direccion' => $datos['direccion'] ?? null,
            'activo' => (bool) ($datos['activo'] ?? true),
        ]);

        return redirect()->route('establecimientos')
            ->with('success', 'Establecimiento creado correctamente.');
    }

    public function actualizar(Request $request, Establecimiento $establecimiento)
    {
        $this->soloAdministrador();

        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('establecimientos', 'nombre')->ignore($establecimiento->id),
            ],
            'tipo_establecimiento_id' => 'required|integer|exists:tipos_establecimiento,id',
            'codigo' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('establecimientos', 'codigo')->ignore($establecimiento->id),
            ],
            'comuna' => 'nullable|string|max:80',
            'direccion' => 'nullable|string|max:120',
            'activo' => 'required|boolean',
        ], $this->mensajesValidacion(), $this->nombresCampos());

        $establecimiento->update([
            'nombre' => $datos['nombre'],
            'tipo_establecimiento_id' => $datos['tipo_establecimiento_id'],
            'codigo' => $datos['codigo'] ?? null,
            'comuna' => $datos['comuna'] ?? null,
            'direccion' => $datos['direccion'] ?? null,
            'activo' => (bool) $datos['activo'],
        ]);

        return redirect()->route('establecimientos')
            ->with('success', 'Establecimiento actualizado correctamente.');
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
            'nombre' => 'nombre',
            'tipo_establecimiento_id' => 'tipo de establecimiento',
            'codigo' => 'código',
            'comuna' => 'comuna',
            'direccion' => 'dirección',
            'activo' => 'estado',
        ];
    }
}
