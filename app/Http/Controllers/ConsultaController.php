<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultaController extends Controller
{
    public function store(Request $request)
    {
        $this->soloAdministrador('No tienes permiso para agregar consultas.');

        $datos = $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'nombre' => 'required|string|max:255',
            'meta_mensual' => 'required|integer|min:0',
            'realizadas' => 'required|integer|min:0',
        ]);

        $consulta = new Consulta();

        // Asociar la consulta al usuario seleccionado en la tabla.
        $consulta->usuario_id = $datos['usuario_id'];
        $consulta->nombre = $datos['nombre'];
        $consulta->meta_mensual = $datos['meta_mensual'];
        $consulta->realizadas = $datos['realizadas'];

        $consulta->save();

        return redirect()
            ->route('usuarios')
            ->with('success', 'Consulta asignada al usuario correctamente.');
    }

    public function actualizar(Request $request, Consulta $consulta)
    {
        $this->soloAdministrador('No tienes permiso para modificar consultas.');

        $request->validate([
            'nombre' => 'required|string|max:255',
            'meta_mensual' => 'required|integer|min:1',
            'realizadas' => 'required|integer|min:0',
        ], [
            'nombre.required' => 'Debe ingresar el nombre de la consulta.',
            'nombre.max' => 'El nombre de la consulta no puede superar los 255 caracteres.',
            'meta_mensual.required' => 'Debe ingresar la cantidad mensual.',
            'meta_mensual.integer' => 'La cantidad mensual debe ser un número.',
            'meta_mensual.min' => 'La cantidad mensual debe ser mayor a 0.',
            'realizadas.required' => 'Debe ingresar la cantidad realizada.',
            'realizadas.integer' => 'La cantidad realizada debe ser un número.',
            'realizadas.min' => 'La cantidad realizada no puede ser menor a 0.',
        ]);

        $consulta->update([
            'nombre' => $request->nombre,
            'meta_mensual' => $request->meta_mensual,
            'realizadas' => $request->realizadas,
        ]);

        return redirect()->route('usuarios')
            ->with('success', 'Consulta actualizada correctamente.');
    }

    public function aumentar(Consulta $consulta)
    {
        $this->soloAdministrador('No tienes permiso para modificar consultas.');

        $consulta->increment('realizadas');

        return redirect()->route('usuarios')
            ->with('success', 'Consulta aumentada correctamente.');
    }
    public function quitar(Request $request, $usuario)
{
    $this->soloAdministrador('No tienes permiso para quitar consultas.');

    $datos = $request->validate([
        'consulta_id' => 'required|integer|exists:consultas,id',
    ]);

    $consulta = \App\Models\Consulta::where('id', $datos['consulta_id'])
        ->where('usuario_id', $usuario)
        ->firstOrFail();

    $consulta->delete();

    return redirect()
        ->route('usuarios')
        ->with('success', 'Consulta quitada correctamente del usuario.');
}
public function index(Request $request)
    {
        $usuarioActual = Auth::user();

        $query = Consulta::with(['solicitante', 'establecimiento'])
            ->where('asignado_a', $usuarioActual->id);


        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('buscar')) {
            $query->where(function($q) use ($request) {
                $q->where('asunto', 'like', '%' . $request->buscar . '%')
                  ->orWhere('codigo', 'like', '%' . $request->buscar . '%');
            });
        }

        $metricas = [
            'pendientes'  => (clone $query)->where('estado', 'pendiente')->count(),
            'en_revision' => (clone $query)->where('estado', 'en_revision')->count(),
            'urgentes'    => (clone $query)->where('prioridad', 'alta')->where('estado', '!=', 'resuelta')->count(),
            'resueltas'   => (clone $query)->where('estado', 'resuelta')->count(),
        ];

        $consultas = $query->orderByRaw("FIELD(prioridad, 'alta', 'media', 'baja')")
                           ->latest()
                           ->paginate(10);

        return view('consultas.index', compact('consultas', 'metricas', 'usuarioActual'));
    }

    private function soloAdministrador(string $mensaje): void
    {
        abort_unless(Auth::user()?->rol === 'Administrador', 403, $mensaje);
    }
}