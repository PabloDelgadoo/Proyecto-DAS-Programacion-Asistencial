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
use App\Rules\RutValido;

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
        'usuario.establecimientoAsignado',
        'actividad.tipoActividad',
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
    $brechaGeneral    = $totalProgramadas - $totalEjecutadas;
    $porcentajeGeneral = $totalProgramadas > 0
        ? round(($totalEjecutadas / $totalProgramadas) * 100, 1)
        : 0;
        
$usuariosConAsignaciones = \App\Models\Usuario::with([
    'establecimientoAsignado',
    'asignacionesHoras.actividad',
    'consultas'
])->get();

$consultas = \App\Models\Consulta::with([
    'usuario.establecimientoAsignado'
])
->when(!$esAdmin, function ($query) use ($usuario) {
    $query->where('usuario_id', $usuario->id);
})
->get();

$umbrales = \App\Models\Configuracion::umbrales();

return view('dashboard', compact(
    'usuario',
    'esAdmin',
    'usuarios',
    'consultas',
    'consultasUsuario',
    'asignacionesHoras',
    'establecimientos',
    'usuariosConAsignaciones',
    'umbrales'
));
}
public function establecimientoAsignado(): BelongsTo
{
    return $this->belongsTo(Establecimiento::class, 'establecimiento_id');
}
    public function index(Request $request)
    {
        $this->soloAdministrador();

        // Filtros del buscador: nombre, establecimiento y rol.
        $buscar = trim((string) $request->query('buscar', ''));
        $establecimientoId = $request->query('establecimiento_id');

        $rol = $request->query('rol');
        $rol = in_array($rol, ['Administrador', 'Usuario'], true) ? $rol : null;

        $consulta = Usuario::with([
            'establecimientoAsignado',
            'consultas',
            'asignacionesHoras' => fn ($query) => $query
                ->with('actividad')
                ->orderByDesc('anio')
                ->orderByDesc('mes'),
        ]);

        // Buscar por nombre: cada palabra escrita debe estar en el nombre o en el apellido
        // (así "juan perez" encuentra a Juan Pérez)
        if ($buscar !== '') {
            foreach (array_filter(explode(' ', mb_substr($buscar, 0, 100))) as $palabra) {
                $consulta->where(function ($q) use ($palabra) {
                    $q->where('nombre', 'like', '%' . $palabra . '%')
                        ->orWhere('apellido', 'like', '%' . $palabra . '%');
                });
            }
        }

        // Filtrar por establecimiento (solo si se eligió uno válido)
        if (ctype_digit((string) $establecimientoId)) {
            $consulta->where('establecimiento_id', (int) $establecimientoId);
        }

        if ($rol) {
            $consulta->where('rol', $rol);
        }

        $usuarios = $consulta->orderBy('nombre')->orderBy('apellido')->get();

        $establecimientos = Establecimiento::orderBy('nombre')->get();
        $hayFiltros = $buscar !== '' || ctype_digit((string) $establecimientoId) || $rol !== null;

        return view('Usuarios', compact('usuarios', 'establecimientos', 'hayFiltros', 'rol'));
    }

    public function roles()
    {
        $this->soloAdministrador();

        $conteo = Usuario::query()
            ->selectRaw('rol, COUNT(*) as total')
            ->groupBy('rol')
            ->pluck('total', 'rol');

        $resumen = [
            'total' => (int) $conteo->sum(),
            'activos' => Usuario::where('estado', 1)->count(),
            'inactivos' => Usuario::where('estado', 0)->count(),
            'administrador' => (int) ($conteo['Administrador'] ?? 0),
            'usuario' => (int) ($conteo['Usuario'] ?? 0),
        ];

        return view('roles', compact('resumen'));
    }

    /** El usuario cambia su propia contraseña desde "Mi perfil". */
    public function cambiarPassword(Request $request)
    {
        $usuario = Auth::user();

        $request->validateWithBag('password', [
            'password_actual' => 'required|string|max:100',
            'password' => 'required|string|min:8|max:100|confirmed',
        ], [
            'password_actual.required' => 'Escribe tu contraseña actual.',
            'password.required' => 'Escribe la nueva contraseña.',
            'password.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'password.max' => 'La nueva contraseña no puede tener más de 100 caracteres.',
            'password.confirmed' => 'La confirmación no coincide con la nueva contraseña.',
        ]);

        // La contraseña actual puede ser el RUT escrito con o sin puntos
        $actual = (string) $request->input('password_actual');
        $correcta = collect(array_unique([$actual, RutValido::formatear($actual)]))
            ->contains(fn ($clave) => Hash::check($clave, $usuario->password));

        if (!$correcta) {
            return back()->withErrors(['password_actual' => 'La contraseña actual no es correcta.'], 'password');
        }

        $nueva = (string) $request->input('password');

        if (RutValido::formatear($nueva) === $usuario->rut) {
            return back()->withErrors(['password' => 'La nueva contraseña no puede ser tu RUT.'], 'password');
        }

        if (Hash::check($nueva, $usuario->password)) {
            return back()->withErrors(['password' => 'La nueva contraseña debe ser distinta de la actual.'], 'password');
        }

        $usuario->password = Hash::make($nueva);
        $usuario->save();

        return redirect()->route('perfil')
            ->with('success', 'Tu contraseña se cambió correctamente.');
    }

    /** El administrador deja la contraseña de un usuario de nuevo como su RUT. */
    public function restablecerPassword(Usuario $usuario)
    {
        abort_unless(Auth::user()?->rol === 'Administrador', 403, 'No tienes permiso para restablecer contraseñas.');

        if (!$usuario->rut) {
            return redirect()->route('usuarios')
                ->with('error', 'Este usuario no tiene RUT registrado, por eso no se puede restablecer su contraseña.');
        }

        $usuario->password = Hash::make($usuario->rut);
        $usuario->save();

        return redirect()->route('usuarios')
            ->with('success', 'La contraseña de ' . trim($usuario->nombre . ' ' . $usuario->apellido) . ' se restableció: ahora es su RUT.');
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

        // El RUT se guarda siempre con el mismo formato (12345678-9) para no duplicarlo.
        $request->merge(['rut' => RutValido::formatear($request->input('rut'))]);

        $datos = $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido' => 'required|string|max:50',
            'rut' => ['required', 'string', 'max:12', new RutValido(), 'unique:usuarios,rut'],
            'usuario' => 'required|string|max:30|unique:usuarios,usuario',
            'email' => 'required|email|max:100|unique:usuarios,email',
            'rol' => 'required|in:Administrador,Usuario',
            'establecimiento_id' => 'required|integer|exists:establecimientos,id',
        ], $this->mensajesValidacion(), $this->nombresCampos());

        $usuario = new Usuario();

        $usuario->nombre = $datos['nombre'];
        $usuario->apellido = $datos['apellido'];
        $usuario->rut = $datos['rut'];
        $usuario->usuario = $datos['usuario'];
        $usuario->email = $datos['email'];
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

    $request->merge(['rut' => RutValido::formatear($request->input('rut'))]);

    $datos = $request->validate([
        'nombre' => 'required|string|max:50',
        'apellido' => 'required|string|max:50',
        'rut' => [
            'required',
            'string',
            'max:12',
            new RutValido(),
            Rule::unique('usuarios', 'rut')->ignore($usuario->id),
        ],
        'usuario' => [
            'required',
            'string',
            'max:30',
            Rule::unique('usuarios', 'usuario')->ignore($usuario->id),
        ],
        'email' => [
            'nullable',
            'email',
            'max:100',
            Rule::unique('usuarios', 'email')->ignore($usuario->id),
        ],
        'rol' => 'required|in:Administrador,Usuario',
        'establecimiento_id' => 'nullable|exists:establecimientos,id',
        'estado' => 'required|boolean',
    ], $this->mensajesValidacion(), $this->nombresCampos());

    $usuario->nombre = $datos['nombre'];
    $usuario->apellido = $datos['apellido'];
    $usuario->rut = $datos['rut'];
    $usuario->usuario = $datos['usuario'];
    if (!empty($datos['email'])) {
        $usuario->email = $datos['email'];
    }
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

        $request->merge(['rut' => RutValido::formatear($request->input('rut'))]);

        // El formulario de perfil muestra "correo" o "usuario" según la cuenta,
        // por eso los dos son opcionales aquí (se valida el que venga).
        $datos = $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido' => 'required|string|max:50',
            'rut' => ['required', 'string', 'max:12', new RutValido(), Rule::unique('usuarios', 'rut')->ignore($usuario->id)],
            'usuario' => ['sometimes', 'required', 'string', 'max:30', Rule::unique('usuarios', 'usuario')->ignore($usuario->id)],
            'email' => ['sometimes', 'required', 'email', 'max:100', Rule::unique('usuarios', 'email')->ignore($usuario->id)],
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], $this->mensajesValidacion(), $this->nombresCampos());

        $usuario->nombre = $datos['nombre'];
        $usuario->apellido = $datos['apellido'];
        $usuario->rut = $datos['rut'];
        if (isset($datos['usuario'])) {
            $usuario->usuario = $datos['usuario'];
        }
        if (isset($datos['email'])) {
            $usuario->email = $datos['email'];
        }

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

    /** Mensajes de validación en español para los formularios de usuarios. */
    private function mensajesValidacion(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'max' => 'El campo :attribute no puede tener más de :max caracteres.',
            'email' => 'Ingresa un correo electrónico válido.',
            'unique' => 'El :attribute ingresado ya está registrado.',
            'exists' => 'El :attribute seleccionado no es válido.',
            'in' => 'El :attribute seleccionado no es válido.',
            'image' => 'La foto debe ser una imagen.',
            'mimes' => 'La foto debe ser JPG o PNG.',
            'foto.max' => 'La foto no puede pesar más de 2 MB.',
        ];
    }

    /** Nombres que se muestran en los mensajes de error. */
    private function nombresCampos(): array
    {
        return [
            'nombre' => 'nombre',
            'apellido' => 'apellido',
            'rut' => 'RUT',
            'usuario' => 'nombre de usuario',
            'email' => 'correo',
            'rol' => 'rol',
            'establecimiento_id' => 'establecimiento',
        ];
    }

    private function soloAdministrador(): void
    {
        abort_unless(
            Auth::user()?->rol === 'Administrador',
            403,
            'No tienes permiso para administrar usuarios.'
        );
    }
}
