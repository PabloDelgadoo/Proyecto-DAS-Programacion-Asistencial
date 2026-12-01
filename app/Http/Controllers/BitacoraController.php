<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use App\Models\Establecimiento;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class BitacoraController extends Controller
{
    /** Zona horaria de Chile: la app guarda las fechas en UTC y aquí se muestran en hora local. */
    public const ZONA = 'America/Santiago';

    /**
     * Muestra la bitácora con filtros y un resumen de actividad.
     * El Administrador ve todo; un usuario normal solo ve su propia actividad.
     */
    public function index(Request $request)
    {
        $usuarioActual = Auth::user();
        $esAdmin = $usuarioActual?->rol === 'Administrador';

        // Consulta base: lo que este usuario tiene permitido ver.
        $base = Bitacora::query()
            ->when(!$esAdmin, fn ($q) => $q->where('usuario_id', $usuarioActual->id));

        // Filtros (se limpian aquí mismo; si un valor no es válido simplemente se ignora).
        $filtros = [
            'buscar' => mb_substr(trim((string) $request->query('buscar', '')), 0, 100),
            'modulo' => mb_substr((string) $request->query('modulo', ''), 0, 60),
            'accion' => mb_substr((string) $request->query('accion', ''), 0, 50),
            'usuario_id' => ctype_digit((string) $request->query('usuario_id', '')) ? (int) $request->query('usuario_id') : null,
            'establecimiento_id' => ctype_digit((string) $request->query('establecimiento_id', '')) ? (int) $request->query('establecimiento_id') : null,
            'desde' => $this->fechaValida($request->query('desde')),
            'hasta' => $this->fechaValida($request->query('hasta')),
        ];

        $registros = (clone $base)
            ->with('usuario')
            ->when($filtros['buscar'] ?? null, fn ($q, $texto) => $q->where('descripcion', 'like', '%' . $texto . '%'))
            ->when($filtros['modulo'] ?? null, fn ($q, $modulo) => $q->where('modulo', $modulo))
            ->when($filtros['accion'] ?? null, fn ($q, $accion) => $q->where('accion', $accion))
            ->when($esAdmin && ($filtros['usuario_id'] ?? null), fn ($q) => $q->where('usuario_id', $filtros['usuario_id']))
            // Establecimiento: actividad de los usuarios que pertenecen a ese establecimiento
            ->when($esAdmin && ($filtros['establecimiento_id'] ?? null), fn ($q) => $q->whereHas(
                'usuario',
                fn ($u) => $u->where('establecimiento_id', $filtros['establecimiento_id'])
            ))
            ->when($filtros['desde'] ?? null, fn ($q, $desde) => $q->where('created_at', '>=', Carbon::parse($desde, self::ZONA)->startOfDay()->utc()))
            ->when($filtros['hasta'] ?? null, fn ($q, $hasta) => $q->where('created_at', '<=', Carbon::parse($hasta, self::ZONA)->endOfDay()->utc()))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $inicioHoy = now(self::ZONA)->startOfDay()->utc();

        $resumen = [
            'total' => (clone $base)->count(),
            'hoy' => (clone $base)->where('created_at', '>=', $inicioHoy)->count(),
            'semana' => (clone $base)->where('created_at', '>=', now()->subDays(7))->count(),
            'usuarios_hoy' => (clone $base)->where('created_at', '>=', $inicioHoy)
                ->whereNotNull('usuario_id')->distinct()->count('usuario_id'),
        ];

        $modulos = (clone $base)->select('modulo')->distinct()->orderBy('modulo')->pluck('modulo');
        $acciones = (clone $base)->select('accion')->distinct()->orderBy('accion')->pluck('accion');
        $usuarios = $esAdmin
            ? Usuario::orderBy('nombre')->get(['id', 'nombre', 'apellido'])
            : collect();
        $establecimientos = $esAdmin
            ? Establecimiento::orderBy('nombre')->get(['id', 'nombre'])
            : collect();

        $hayFiltros = collect($filtros)->filter(fn ($valor) => filled($valor))->isNotEmpty();

        return view('bitacora', compact(
            'registros',
            'resumen',
            'modulos',
            'acciones',
            'usuarios',
            'establecimientos',
            'esAdmin',
            'hayFiltros'
        ));
    }

    /** Devuelve la fecha en formato Y-m-d si es válida, o null si no lo es. */
    private function fechaValida(mixed $valor): ?string
    {
        if (!is_string($valor) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $valor)) {
            return null;
        }

        [$anio, $mes, $dia] = array_map('intval', explode('-', $valor));

        return checkdate($mes, $dia, $anio) ? $valor : null;
    }
}
