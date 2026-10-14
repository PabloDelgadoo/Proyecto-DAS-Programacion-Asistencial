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

class UserController extends Controller
{
   public function dashboard()
{
    $usuario = auth()->user();
    $esAdmin = $usuario->rol === 'Administrador';
    $establecimientos = \App\Models\Establecimiento::all();
    $usuarios = \App\Models\Usuario::all();

    $consultas = \App\Models\Consulta::with([
        'usuario.establecimientoAsignado'
    ])
    ->when(!$esAdmin, function ($query) use ($usuario) {
        $query->where('usuario_id', $usuario->id);
    })
    ->get();

    $asignacionesHoras = \App\Models\AsignacionHora::with([
        'usuario.establecimientoAsignado'
    ])
    ->when(!$esAdmin, function ($query) use ($usuario) {
        $query->where('usuario_id', $usuario->id);
    })
    ->orderByDesc('anio')
    ->orderByDesc('mes')
    ->get();

    return view('dashboard', compact(
    'usuario',
    'esAdmin',
    'usuarios',
    'consultas',
    'asignacionesHoras',
    'establecimientos'
));
}

    public function usuarios()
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
        if (Auth::user()?->rol !== 'Administrador') {
            abort(403, 'No tienes permiso para editar usuarios.');
        }

        $usuario = Usuario::findOrFail($id);

        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'rut' => 'required|string|max:20|unique:usuarios,rut,' . $usuario->id,
            'usuario' => 'required|string|max:255|unique:usuarios,usuario,' . $usuario->id,
            'rol' => 'required|in:Administrador,Usuario',
            'establecimiento_id' => 'nullable|exists:establecimientos,id',
        ]);

        $usuario->nombre = $datos['nombre'];
        $usuario->apellido = $datos['apellido'];
        $usuario->rut = $datos['rut'];
        $usuario->usuario = $datos['usuario'];
        $usuario->rol = $datos['rol'];
        $usuario->establecimiento_id = $datos['establecimiento_id'];

        $usuario->save();

        return redirect()->route('usuarios')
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