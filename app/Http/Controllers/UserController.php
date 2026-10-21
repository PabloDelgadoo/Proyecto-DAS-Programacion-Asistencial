<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Asignacion;
use App\Models\Consulta;
use Illuminate\Support\Facades\Storage;
use App\Models\Establecimiento;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
public function dashboard(Request $request)
{
    $usuario = auth()->user();
    
    $esAdmin = $usuario->rol === 'Administrador';

    // El Dashboard es solo para el Administrador; el Usuario va a "Mis consultas".
    if (!$esAdmin) {
        return redirect()->route('mis-consultas');
    }

    $establecimientos = \App\Models\Establecimiento::orderBy('nombre')->get();
    $usuarios = \App\Models\Usuario::all();

    $consultasUsuario = \App\Models\Consulta::where(
    'usuario_id',
    $usuario->id
    )->get();
    $establecimientoId = $request->input('establecimiento_id');
    $mes = $request->input('mes');
    $anio = $request->input('anio');

    $query = \App\Models\AsignacionHora::with([
        'usuario.establecimientoAsignado'
    ]);

    if (!$esAdmin) {
        $query->where('usuario_id', $usuario->id);
    }

    // Filtrar por establecimiento (a través de la relación usuario)
    if (!empty($establecimientoId)) {
        $query->whereHas('usuario', function ($q) use ($establecimientoId) {
            $q->where('establecimiento_id', $establecimientoId);
        });
    }

    // Filtrar por mes
    if (!empty($mes)) {
        $query->where('mes', (int) $mes);
    }

    // Filtrar por año
    if (!empty($anio)) {
        $query->where('anio', (int) $anio);
    }

    $asignacionesHoras = $query->orderByDesc('anio')
        ->orderByDesc('mes')
        ->get();

    // Obtener años disponibles para el selector
    $aniosDisponibles = \App\Models\AsignacionHora::distinct()
        ->orderByDesc('anio')
        ->pluck('anio');

    if ($aniosDisponibles->isEmpty()) {
        $aniosDisponibles = collect([now()->year]);
    }

    // Totales calculados en el controlador
    $totalProgramadas = $asignacionesHoras->sum('horas_programadas');
    $totalEjecutadas  = $asignacionesHoras->sum('horas_ejecutadas');
    $brechaGeneral    = $totalEjecutadas - $totalProgramadas;
    $porcentajeGeneral = $totalProgramadas > 0
        ? round(($totalEjecutadas / $totalProgramadas) * 100, 1)
        : 0;
        
$usuariosConAsignaciones = \App\Models\Usuario::with([
    'establecimientoAsignado',
    'asignacionesHoras',
    'consultas'
])->get();

$consultas = \App\Models\Consulta::with([
    'usuario.establecimientoAsignado'
])
->when(!$esAdmin, function ($query) use ($usuario) {
    $query->where('usuario_id', $usuario->id);
})
->get();

return view('dashboard', compact(
    'usuario',
    'esAdmin',
    'usuarios',
    'consultas',
    'consultasUsuario',
    'asignacionesHoras',
    'establecimientos',
    'usuariosConAsignaciones'
));
}
public function establecimientoAsignado(): BelongsTo
{
    return $this->belongsTo(Establecimiento::class, 'establecimiento_id');
}
    public function usuarios()
    {
        $usuarios = Usuario::with('establecimientoAsignado')->get();
    $consultas = Consulta::all();
    $establecimientos = Establecimiento::orderBy('nombre')->get();
    $consultasUsuario = \App\Models\Consulta::where(
    'usuario_id',
    auth()->id()
    )->get();
    return view('Usuarios', compact(
        'usuarios',
        'consultas',
        'establecimientos',
        'consultasUsuario'
    ));
    }

    public function index()
    {
          $usuarios = Usuario::all();
    $consultas = Consulta::all();
    $establecimientos = Establecimiento::orderBy('nombre')->get();

    return view('create', compact(
        'usuarios',
        'consultas',
        'establecimientos'
        
    ));
    }

    public function create()
    {
        $usuarios = Usuario::with('establecimientoAsignado')->get();
        $consultas = Consulta::all();
        $establecimientos = Establecimiento::orderBy('nombre')->get();

        return view('Usuarios', compact(
            'usuarios',
            'consultas',
            'establecimientos'
        ));
    }

    public function roles()
    {
        return view('roles');
    }

    public function cambiarEstado(Request $request, Usuario $usuario)
    {
        if (Auth::user()?->rol !== 'Administrador') {
            abort(403, 'No tienes permiso para cambiar el estado.');
        }

        $usuario->estado = !$usuario->estado;
        $usuario->save();

        return redirect()->route('usuarios')
            ->with('success', 'Estado del usuario actualizado correctamente.');
    }

    public function store(Request $request)
    {
        if (Auth::user()?->rol !== 'Administrador') {
            abort(403, 'No tienes permiso para crear usuarios.');
        }

        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'rut' => 'required|string|max:20|unique:usuarios,rut',
            'usuario' => 'required|string|max:255|unique:usuarios,usuario',
            'rol' => 'required|in:Administrador,Usuario',
            'establecimiento_id' => 'required|integer|exists:establecimientos,id',
        ]);

        $usuario = new Usuario();

        $usuario->nombre = $datos['nombre'];
        $usuario->apellido = $datos['apellido'];
        $usuario->rut = $datos['rut'];
        $usuario->usuario = $datos['usuario'];
        $usuario->password = Hash::make($datos['rut']);
        $usuario->rol = $datos['rol'];
        $usuario->establecimiento_id = $datos['establecimiento_id'];

        $usuario->save();

        return redirect()->route('usuarios')
            ->with('success', 'Usuario creado correctamente.');
    }
public function actualizar(Request $request, $id)
{
    abort_unless(
        Auth::user()?->rol === 'Administrador',
        403
    );

    $usuario = Usuario::findOrFail($id);

    $datos = $request->validate([
        'nombre' => 'required|string|max:255',
        'apellido' => 'required|string|max:255',
        'rut' => [
            'required',
            'string',
            Rule::unique('usuarios', 'rut')->ignore($usuario->id),
        ],
        'usuario' => [
            'required',
            'string',
            Rule::unique('usuarios', 'usuario')->ignore($usuario->id),
        ],
        'rol' => 'required|in:Administrador,Usuario',
        'establecimiento_id' => 'nullable|exists:establecimientos,id',
        'estado' => 'required|boolean',
    ]);

    $usuario->nombre = $datos['nombre'];
    $usuario->apellido = $datos['apellido'];
    $usuario->rut = $datos['rut'];
    $usuario->usuario = $datos['usuario'];
    $usuario->rol = $datos['rol'];
    $usuario->establecimiento_id =
        $datos['establecimiento_id'] ?? null;
    $usuario->estado = $datos['estado'];

    $usuario->save();

    return redirect()
        ->route('usuarios')
        ->with('success', 'Usuario actualizado correctamente.');
}

    public function actualizarPerfil(Request $request)
    {
        $usuario = Auth::user();

        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'rut' => 'required|string|max:20',
            'usuario' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $usuario->nombre = $datos['nombre'];
        $usuario->apellido = $datos['apellido'];
        $usuario->rut = $datos['rut'];
        $usuario->usuario = $datos['usuario'];

        if ($request->hasFile('foto')) {
            if ($usuario->foto_perfil) {
                Storage::disk('public')->delete($usuario->foto_perfil);
            }

            $usuario->foto_perfil = $request->file('foto')
                ->store('perfiles', 'public');
        }

        $usuario->save();

        return redirect()->route('perfil')
            ->with('success', 'Tus datos fueron actualizados correctamente.');
    }

    public function subirFoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ], [
            'foto.required' => 'Debes seleccionar una imagen.',
            'foto.image' => 'El archivo debe ser una imagen.',
            'foto.mimes' => 'La imagen debe ser JPG, JPEG o PNG.',
            'foto.max' => 'La imagen no puede superar los 2 MB.',
        ]);

        $usuario = Auth::user();

        if ($usuario->foto_perfil) {
            Storage::disk('public')->delete($usuario->foto_perfil);
        }

        $ruta = $request->file('foto')->store('perfiles', 'public');

        $usuario->foto_perfil = $ruta;
        $usuario->save();

        return redirect()->route('perfil')
            ->with('success', 'Foto de perfil actualizada correctamente.');
    }
}