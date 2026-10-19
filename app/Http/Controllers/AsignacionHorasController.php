<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;
use App\Models\AsignacionHora;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
                'usuario.establecimientoAsignado'
            ])
                ->when(!$esAdmin, function ($query) {
                    $query->where('usuario_id', Auth::id());
                })
                ->orderByDesc('anio')
                ->orderByDesc('mes')
                ->get();
        
            return view('asignacion_horas', compact(
                'usuarios',
                'asignaciones',
                'esAdmin'
            ));
        }
    
public function update(Request $request, AsignacionHora $asignacionHora)
{
    abort_unless(
        Auth::user()?->rol === 'Administrador',
        403
    );

    $datos = $request->validate([
        'horas_programadas' => [
            'required',
            'numeric',
            'min:0',
            'max:999999.99',
        ],
        'horas_ejecutadas' => [
            'required',
            'numeric',
            'min:0',
            'max:999999.99',
        ],
    ]);

    $asignacionHora->update($datos);

    return redirect()
        ->route('dashboard')
        ->with('success', 'Horas actualizadas correctamente.');
}


    public function store(Request $request)
    {
        abort_unless(
            Auth::user()?->rol === 'Administrador',
            403
        );

        $datos = $request->validate([
            'usuario_id' => [
                'required',
                'exists:usuarios,id',
            ],
            'mes' => 'required|integer|min:1|max:12',
            'anio' => 'required|integer|min:2020|max:2100',
            'horas_programadas' => 'required|numeric|gt:0|max:999999.99',
            'fecha_limite' => 'required|date',
        ]);

        $existe = AsignacionHora::where(
            'usuario_id',
            $datos['usuario_id']
        )->where('mes', $datos['mes'])
         ->where('anio', $datos['anio'])
         ->exists();

        if ($existe) {
            return back()
                ->withInput()
                ->withErrors([
                    'usuario_id' =>
                        'Este usuario ya tiene una asignación para ese mes.',
                ]);
        }

        $datos['horas_ejecutadas'] = 0;

        AsignacionHora::create($datos);

        return redirect()
            ->route('asignacion-horas.index')
            ->with('success', 'Horas asignadas correctamente.');
    }
}