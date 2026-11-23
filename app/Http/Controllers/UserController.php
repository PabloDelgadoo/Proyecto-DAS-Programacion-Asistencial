<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Bitacora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Models\Consulta;
use Illuminate\Support\Facades\Storage;
use App\Models\Establecimiento;
use App\Models\TipoEstablecimiento;
use App\Rules\RutValido;
use PhpOffice\PhpSpreadsheet\IOFactory;

class UserController extends Controller
{
public function dashboard(Request $request)
{
    $usuario = auth()->user();
    
    $esAdmin = $usuario->rol === 'Administrador';

    // El Dashboard es solo para el Administrador; el Usuario va a "Mi cumplimiento".
    if (!$esAdmin) {
        return redirect()->route('mi-cumplimiento');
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
        $aniosDisponibles = collect([now('America/Santiago')->year]);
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

// Serie de 12 meses para el gráfico de evolución: respeta el establecimiento,
// pero no los filtros de mes/año (el objetivo es ver la tendencia completa).
$asignacionesSerie = \App\Models\AsignacionHora::query()
    ->when(!empty($establecimientoId), function ($query) use ($establecimientoId) {
        $query->whereHas('usuario', fn ($usuario) => $usuario->where('establecimiento_id', $establecimientoId));
    })
    ->get(['usuario_id', 'mes', 'anio', 'horas_programadas', 'horas_ejecutadas']);

$serieDoceMeses = \App\Services\SerieCumplimiento::construir($asignacionesSerie, $umbrales);

return view('dashboard', compact(
    'usuario',
    'esAdmin',
    'usuarios',
    'consultas',
    'consultasUsuario',
    'asignacionesHoras',
    'establecimientos',
    'usuariosConAsignaciones',
    'umbrales',
    'serieDoceMeses'
));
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

        $usuarios = Usuario::with('establecimientoAsignado')
            ->orderBy('rol')
            ->orderBy('nombre')
            ->orderBy('apellido')
            ->get();

        return view('roles', compact('resumen', 'usuarios'));
    }

    /** Cambia el rol de una cuenta desde la página de Roles. */
    public function actualizarRol(Request $request, Usuario $usuario)
    {
        $this->soloAdministrador();

        $datos = $request->validate([
            'rol' => ['required', Rule::in(['Administrador', 'Usuario'])],
        ], [
            'rol.required' => 'Debes escoger un rol.',
            'rol.in' => 'El rol debe ser Administrador o Usuario.',
        ]);

        $rol = $datos['rol'];
        $nombre = trim($usuario->nombre . ' ' . $usuario->apellido);

        if ($rol === $usuario->rol) {
            return redirect()->route('roles')
                ->with('success', 'El rol de ' . $nombre . ' no tuvo cambios.');
        }

        if ((int) $usuario->id === (int) Auth::id() && $rol !== 'Administrador') {
            return redirect()->route('roles')
                ->with('error', 'No puedes quitarte a ti mismo el rol de Administrador.');
        }

        if ($usuario->rol === 'Administrador' && $usuario->estado && $rol === 'Usuario'
            && !$this->quedaOtroAdministradorActivo($usuario)) {
            return redirect()->route('roles')
                ->with('error', 'Debe quedar al menos un administrador activo. Asigna ese rol a otra cuenta antes de cambiar esta.');
        }

        $usuario->rol = $rol;
        $usuario->save();

        return redirect()->route('roles')
            ->with('success', 'Rol actualizado: ' . $nombre . ' ahora es ' . $rol . '.');
    }

    private function quedaOtroAdministradorActivo(Usuario $excepto): bool
    {
        return Usuario::where('rol', 'Administrador')
            ->where('estado', true)
            ->where('id', '!=', $excepto->id)
            ->exists();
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

        $nombre = trim($usuario->nombre . ' ' . $usuario->apellido);

        if ((int) $usuario->id === (int) Auth::id()) {
            return redirect()->route('usuarios')
                ->with('error', 'No puedes activar ni desactivar tu propia cuenta.');
        }

        // Desactivar al último administrador activo dejaría el sistema sin acceso administrativo.
        if ($usuario->estado && $usuario->rol === 'Administrador'
            && !$this->quedaOtroAdministradorActivo($usuario)) {
            return redirect()->route('usuarios')
                ->with('error', 'No puedes desactivar a ' . $nombre . ': es el último administrador activo.');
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
            'profesion' => 'nullable|string|max:80',
            'especialidad' => 'nullable|string|max:100',
            'horas_semana' => 'nullable|integer|min:1|max:44',
            'disponibilidad_dias' => 'nullable|array',
            'disponibilidad_dias.*' => 'in:lun,mar,mie,jue,vie,sab,dom',
            'disponibilidad_horario' => 'nullable|string|max:60',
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
        $usuario->profesion = $datos['profesion'] ?? null;
        $usuario->especialidad = $datos['especialidad'] ?? null;
        $usuario->horas_semana = $datos['horas_semana'] ?? null;
        $usuario->disponibilidad = $this->armarDisponibilidad($request);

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
        'profesion' => 'nullable|string|max:80',
        'especialidad' => 'nullable|string|max:100',
        'horas_semana' => 'nullable|integer|min:1|max:44',
        'disponibilidad_dias' => 'nullable|array',
        'disponibilidad_dias.*' => 'in:lun,mar,mie,jue,vie,sab,dom',
        'disponibilidad_horario' => 'nullable|string|max:60',
    ], $this->mensajesValidacion(), $this->nombresCampos());

    $esUnoMismo = (int) $usuario->id === (int) Auth::id();

    if ($esUnoMismo && $datos['rol'] !== 'Administrador') {
        throw ValidationException::withMessages([
            'rol' => 'No puedes quitarte a ti mismo el rol de Administrador.',
        ]);
    }

    if ($esUnoMismo && !(bool) $datos['estado']) {
        throw ValidationException::withMessages([
            'estado' => 'No puedes desactivar tu propia cuenta.',
        ]);
    }

    $sigueSiendoAdminActivo = $datos['rol'] === 'Administrador' && (bool) $datos['estado'];

    if ($usuario->rol === 'Administrador' && $usuario->estado && !$sigueSiendoAdminActivo
        && !$this->quedaOtroAdministradorActivo($usuario)) {
        throw ValidationException::withMessages([
            'rol' => 'Debe quedar al menos un administrador activo en el sistema.',
        ]);
    }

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
    $usuario->profesion = $datos['profesion'] ?? null;
    $usuario->especialidad = $datos['especialidad'] ?? null;
    $usuario->horas_semana = $datos['horas_semana'] ?? null;
    $usuario->disponibilidad = $this->armarDisponibilidad($request);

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

    /** Descarga el catálogo de usuarios con los datos profesionales. */
    public function exportarCatalogo()
    {
        $this->soloAdministrador();

        $usuarios = Usuario::with('establecimientoAsignado.tipoEstablecimiento')
            ->orderBy('apellido')
            ->orderBy('nombre')
            ->get();

        $columnas = [
            'rut', 'nombre', 'apellido', 'usuario', 'email', 'rol', 'estado',
            'profesion', 'especialidad', 'horas_semana', 'disponibilidad', 'horario',
            'establecimiento', 'tipo_establecimiento', 'codigo_establecimiento',
        ];

        Bitacora::registrar('Exportación', 'Usuarios', 'Descargó el catálogo de profesionales en CSV');

        return response()->streamDownload(function () use ($usuarios, $columnas) {
            $salida = fopen('php://output', 'w');

            // BOM para que Excel reconozca el UTF-8.
            fwrite($salida, "\xEF\xBB\xBF");
            fputcsv($salida, $columnas, ';');

            foreach ($usuarios as $usuario) {
                $establecimiento = $usuario->establecimientoAsignado;

                fputcsv($salida, [
                    $usuario->rut,
                    $usuario->nombre,
                    $usuario->apellido,
                    $usuario->usuario,
                    $usuario->email,
                    $usuario->rol,
                    $usuario->estado ? 'Activo' : 'Inactivo',
                    $usuario->profesion,
                    $usuario->especialidad,
                    $usuario->horas_semana,
                    implode(',', (array) ($usuario->disponibilidad['dias'] ?? [])),
                    $usuario->disponibilidad['horario'] ?? '',
                    $establecimiento?->nombre,
                    $establecimiento?->tipoEstablecimiento?->nombre,
                    $establecimiento?->codigo,
                ], ';');
            }

            fclose($salida);
        }, 'catalogo-profesionales-' . now('America/Santiago')->format('Ymd-His') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /** Importa o actualiza el catálogo de profesionales desde CSV o Excel. */
    public function importarCatalogo(Request $request)
    {
        $this->soloAdministrador();

        $request->validate([
            'archivo' => 'required|file|max:4096',
        ], [
            'archivo.required' => 'Debes seleccionar un archivo.',
            'archivo.file' => 'El archivo no es válido.',
            'archivo.max' => 'El archivo no puede superar los 4 MB.',
        ]);

        $archivo = $request->file('archivo');
        $extension = strtolower((string) $archivo->getClientOriginalExtension());

        if (!in_array($extension, ['csv', 'txt', 'xlsx'], true)) {
            return back()->with('error', 'Formato no admitido. Usa un archivo CSV o XLSX.');
        }

        try {
            $filas = $this->leerFilasCatalogo($archivo->getRealPath(), $extension);
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'No se pudo leer el archivo. Revisa que el formato sea CSV o XLSX.');
        }

        if ($filas === []) {
            return back()->with('error', 'El archivo no contiene filas para importar.');
        }

        if (count($filas) > 2000) {
            return back()->with('error', 'El archivo supera el máximo de 2000 filas por importación.');
        }

        $establecimientosPorNombre = Establecimiento::all()
            ->keyBy(fn ($e) => $this->normalizarClave((string) $e->nombre));

        $establecimientosPorCodigo = Establecimiento::whereNotNull('codigo')
            ->get()
            ->keyBy(fn ($e) => $this->normalizarClave((string) $e->codigo));

        // El RUT puede estar guardado con o sin puntos; se compara sin formato.
        $usuariosPorRut = Usuario::query()
            ->get(['id', 'rut'])
            ->mapWithKeys(fn ($u) => [$this->normalizarRutComparacion($u->rut) => $u->id]);

        $errores = [];
        $creados = 0;
        $actualizados = 0;

        DB::beginTransaction();

        try {
            foreach ($filas as $fila) {
                $linea = $fila['_linea'];

                $nombre = trim((string) ($fila['nombre'] ?? ''));
                $apellido = trim((string) ($fila['apellido'] ?? ''));
                $rut = RutValido::formatear(trim((string) ($fila['rut'] ?? '')));
                $email = mb_strtolower(trim((string) ($fila['email'] ?? '')));
                $rol = trim((string) ($fila['rol'] ?? '')) ?: 'Usuario';
                $profesion = trim((string) ($fila['profesion'] ?? ''));
                $especialidad = trim((string) ($fila['especialidad'] ?? ''));
                $horasSemana = trim((string) ($fila['horas_semana'] ?? ''));
                $horario = trim((string) ($fila['horario'] ?? ''));
                $dias = $this->parsearDiasDisponibilidad((string) ($fila['disponibilidad'] ?? ''));
                $estado = $this->parsearEstado((string) ($fila['estado'] ?? ''));
                $usuarioLogin = trim((string) ($fila['usuario'] ?? ''));
                $nombreEstablecimiento = $this->normalizarClave((string) ($fila['establecimiento'] ?? ''));
                $codigoEstablecimiento = $this->normalizarClave((string) ($fila['codigo_establecimiento'] ?? ''));

                $validador = Validator::make([
                    'nombre' => $nombre,
                    'apellido' => $apellido,
                    'rut' => $rut,
                    'email' => $email,
                    'rol' => $rol,
                    'profesion' => $profesion,
                    'especialidad' => $especialidad,
                    'horas_semana' => $horasSemana !== '' ? $horasSemana : null,
                    'usuario' => $usuarioLogin,
                    'horario' => $horario,
                ], [
                    'nombre' => 'required|string|max:50',
                    'apellido' => 'required|string|max:50',
                    'rut' => ['required', 'string', 'max:12', new RutValido()],
                    'email' => 'required|email|max:100',
                    'rol' => 'required|in:Administrador,Usuario',
                    'profesion' => 'nullable|string|max:80',
                    'especialidad' => 'nullable|string|max:100',
                    'horas_semana' => 'nullable|integer|min:1|max:44',
                    'usuario' => 'nullable|string|max:30',
                    'horario' => 'nullable|string|max:60',
                ], $this->mensajesValidacion(), $this->nombresCampos());

                if ($validador->fails()) {
                    $errores[] = 'Fila ' . $linea . ': ' . implode(' ', $validador->errors()->all());

                    continue;
                }

                $establecimiento = $establecimientosPorNombre->get($nombreEstablecimiento)
                    ?? ($codigoEstablecimiento !== '' ? $establecimientosPorCodigo->get($codigoEstablecimiento) : null);

                if (!$establecimiento && $rol !== 'Administrador') {
                    $errores[] = 'Fila ' . $linea . ': el establecimiento "' . trim((string) ($fila['establecimiento'] ?? '')) . '" no existe en el catálogo.';

                    continue;
                }

                $existenteId = $usuariosPorRut->get($this->normalizarRutComparacion($rut));
                $existente = $existenteId ? Usuario::find($existenteId) : null;

                $emailEnUso = Usuario::where('email', $email)
                    ->when($existente, fn ($q) => $q->where('id', '!=', $existente->id))
                    ->exists();

                if ($emailEnUso) {
                    $errores[] = 'Fila ' . $linea . ': el correo ' . $email . ' ya pertenece a otra cuenta.';

                    continue;
                }

                if ($usuarioLogin === '') {
                    $usuarioLogin = $existente?->usuario
                        ?: Str::limit(Str::slug(strstr($email, '@', true), '.'), 30, '');
                }

                $usuarioEnUso = Usuario::where('usuario', $usuarioLogin)
                    ->when($existente, fn ($q) => $q->where('id', '!=', $existente->id))
                    ->exists();

                if ($usuarioEnUso) {
                    $errores[] = 'Fila ' . $linea . ': el nombre de usuario "' . $usuarioLogin . '" ya está registrado.';

                    continue;
                }

                $disponibilidad = ($dias === [] && $horario === '') ? null : [
                    'dias' => $dias,
                    'horario' => $horario !== '' ? $horario : null,
                ];

                if ($existente) {
                    $existente->nombre = $nombre;
                    $existente->apellido = $apellido;
                    $existente->email = $email;
                    $existente->usuario = $usuarioLogin;
                    $existente->rol = $rol;
                    if ($rol !== 'Administrador' || $establecimiento !== null) {
                        $existente->establecimiento_id = $establecimiento?->id;
                    }
                    $existente->profesion = $profesion !== '' ? $profesion : null;
                    $existente->especialidad = $especialidad !== '' ? $especialidad : null;
                    $existente->horas_semana = $horasSemana !== '' ? (int) $horasSemana : null;
                    $existente->disponibilidad = $disponibilidad;

                    if ($estado !== null) {
                        $existente->estado = $estado;
                    }

                    $existente->save();
                    $actualizados++;

                    continue;
                }

                $nuevo = new Usuario();
                $nuevo->nombre = $nombre;
                $nuevo->apellido = $apellido;
                $nuevo->rut = $rut;
                $nuevo->usuario = $usuarioLogin;
                $nuevo->email = $email;
                $nuevo->password = Hash::make($rut);
                $nuevo->rol = $rol;
                $nuevo->estado = $estado ?? true;
                $nuevo->establecimiento_id = $establecimiento?->id;
                $nuevo->profesion = $profesion !== '' ? $profesion : null;
                $nuevo->especialidad = $especialidad !== '' ? $especialidad : null;
                $nuevo->horas_semana = $horasSemana !== '' ? (int) $horasSemana : null;
                $nuevo->disponibilidad = $disponibilidad;
                $nuevo->save();

                $usuariosPorRut->put($this->normalizarRutComparacion($rut), $nuevo->id);

                $creados++;
            }

            if ($errores !== []) {
                DB::rollBack();

                return back()
                    ->with('error', 'No se importó ningún registro porque se encontraron errores. Corrige el archivo y vuelve a intentarlo.')
                    ->with('import_errores', array_slice($errores, 0, 50))
                    ->with('import_total', count($errores));
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return back()->with('error', 'Ocurrió un error al importar. No se guardó ningún cambio.');
        }

        Bitacora::registrar(
            'Importación',
            'Usuarios',
            'Importó el catálogo de profesionales: ' . $creados . ' creados y ' . $actualizados . ' actualizados'
        );

        return redirect()->route('usuarios')
            ->with('success', 'Importación completada: ' . $creados . ' creados y ' . $actualizados . ' actualizados.');
    }

    /** Lee el archivo y devuelve filas asociativas con el número de línea original. */
    private function leerFilasCatalogo(string $ruta, string $extension): array
    {
        $matriz = [];

        if ($extension === 'xlsx') {
            $matriz = IOFactory::load($ruta)->getActiveSheet()->toArray(null, true, true, false);
        } else {
            $contenido = (string) file_get_contents($ruta);
            $contenido = preg_replace('/^\xEF\xBB\xBF/', '', $contenido);
            $lineas = preg_split('/\r\n|\n|\r/', (string) $contenido);

            $primera = $lineas[0] ?? '';
            $delimitador = substr_count($primera, ';') > substr_count($primera, ',') ? ';' : ',';

            foreach ($lineas as $linea) {
                // Se conservan las líneas vacías para que el número informado
                // en los errores coincida con el del archivo original.
                $matriz[] = str_getcsv($linea, $delimitador);
            }
        }

        return $this->asociarColumnas($matriz);
    }

    /** Convierte la matriz en filas con encabezados normalizados. */
    private function asociarColumnas(array $matriz): array
    {
        $alias = [
            'correo' => 'email',
            'jornada' => 'horas_semana',
            'horas' => 'horas_semana',
            'codigo' => 'codigo_establecimiento',
            'tipo_de_establecimiento' => 'tipo_establecimiento',
        ];

        $encabezados = null;
        $filas = [];

        foreach ($matriz as $indice => $fila) {
            $valores = array_map(fn ($v) => trim((string) $v), $fila);

            if (implode('', $valores) === '') {
                continue;
            }

            if ($encabezados === null) {
                $encabezados = array_map(function ($valor) use ($alias) {
                    $clave = $this->normalizarClave($valor);

                    return $alias[$clave] ?? $clave;
                }, $valores);

                continue;
            }

            $asociada = ['_linea' => $indice + 1];

            foreach ($encabezados as $posicion => $columna) {
                if ($columna === '') {
                    continue;
                }

                $asociada[$columna] = $valores[$posicion] ?? '';
            }

            $filas[] = $asociada;
        }

        return $filas;
    }

    private function normalizarClave(string $valor): string
    {
        $valor = strtolower(Str::ascii(trim($valor)));

        return trim((string) preg_replace('/[^a-z0-9]+/', '_', $valor), '_');
    }

    /** Deja solo dígitos y dígito verificador para comparar RUT con o sin puntos. */
    private function normalizarRutComparacion(?string $rut): string
    {
        return strtolower((string) preg_replace('/[^0-9kK]/', '', (string) $rut));
    }

    /** Convierte "lun, mar, mié" en los códigos guardados en el JSON. */
    private function parsearDiasDisponibilidad(string $valor): array
    {
        $mapa = [
            'lun' => 'lun', 'lunes' => 'lun',
            'mar' => 'mar', 'martes' => 'mar',
            'mie' => 'mie', 'miercoles' => 'mie',
            'jue' => 'jue', 'jueves' => 'jue',
            'vie' => 'vie', 'viernes' => 'vie',
            'sab' => 'sab', 'sabado' => 'sab',
            'dom' => 'dom', 'domingo' => 'dom',
        ];

        $partes = preg_split('/[_,;|\/\s]+/', $this->normalizarClave($valor));

        $dias = [];

        foreach ((array) $partes as $parte) {
            if (isset($mapa[$parte]) && !in_array($mapa[$parte], $dias, true)) {
                $dias[] = $mapa[$parte];
            }
        }

        return $dias;
    }

    private function parsearEstado(string $valor): ?bool
    {
        $valor = $this->normalizarClave($valor);

        if (in_array($valor, ['activo', 'activa', 'si', '1', 'true'], true)) {
            return true;
        }

        if (in_array($valor, ['inactivo', 'inactiva', 'no', '0', 'false'], true)) {
            return false;
        }

        return null;
    }

    /** Normaliza los días y el horario de disponibilidad en un solo arreglo. */
    private function armarDisponibilidad(Request $request): ?array
    {
        $dias = array_values(array_unique((array) $request->input('disponibilidad_dias', [])));
        $horario = trim((string) $request->input('disponibilidad_horario', ''));

        if ($dias === [] && $horario === '') {
            return null;
        }

        return [
            'dias' => $dias,
            'horario' => $horario !== '' ? $horario : null,
        ];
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
            'horas_semana.integer' => 'La jornada semanal debe ser un número entero.',
            'horas_semana.min' => 'La jornada semanal debe ser de al menos 1 hora.',
            'horas_semana.max' => 'La jornada semanal no puede superar las 44 horas.',
            'disponibilidad_dias.array' => 'La disponibilidad seleccionada no es válida.',
            'disponibilidad_dias.*.in' => 'Uno de los días de disponibilidad no es válido.',
            'disponibilidad_horario.max' => 'El horario de disponibilidad no puede tener más de 60 caracteres.',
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
            'profesion' => 'profesión',
            'especialidad' => 'especialidad',
            'horas_semana' => 'jornada semanal',
            'disponibilidad_dias' => 'disponibilidad',
            'disponibilidad_horario' => 'horario de disponibilidad',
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
