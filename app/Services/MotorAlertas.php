<?php

namespace App\Services;

use App\Models\AsignacionHora;
use App\Models\Configuracion;
use App\Models\Notificacion;
use App\Models\ReglaAlerta;
use App\Models\Usuario;

/**
 * Evalúa las reglas de alerta de brecha y genera notificaciones para el administrador.
 *
 * Las reglas de plazo (por vencer / vencida) las evalúa MotorNotificaciones.
 * Cada aviso se crea una sola vez por período y referencia.
 */
class MotorAlertas
{
    private const ZONA = 'America/Santiago';

    private const MESES = [
        1 => 'enero',
        2 => 'febrero',
        3 => 'marzo',
        4 => 'abril',
        5 => 'mayo',
        6 => 'junio',
        7 => 'julio',
        8 => 'agosto',
        9 => 'septiembre',
        10 => 'octubre',
        11 => 'noviembre',
        12 => 'diciembre',
    ];

    /**
     * Evalúa todas las reglas activas y devuelve cuántas notificaciones nuevas creó.
     *
     * $origen solo se informa en las evaluaciones explícitas (manual o programada):
     * ahí se guarda la fecha de la última evaluación y, si $enviarCorreo, se envía
     * el correo a los destinatarios configurados.
     */
    public static function evaluar(?string $origen = null, bool $enviarCorreo = false): int
    {
        $creadas = 0;

        foreach (ReglaAlerta::activas()->orderBy('id')->get() as $regla) {
            if (in_array($regla->tipo, ['por_vencer', 'vencida'], true)) {
                continue;
            }

            try {
                $creadas += match ($regla->tipo) {
                    'brecha_mensual' => self::brechaMensual($regla, $enviarCorreo),
                    'establecimiento_bajo' => self::establecimientoBajo($regla, $enviarCorreo),
                    'sin_ejecucion' => self::sinEjecucion($regla, $enviarCorreo),
                    default => 0,
                };
            } catch (\Throwable $e) {
                report($e);
            }
        }

        if ($origen !== null) {
            Configuracion::actualizar('alertas_ultima_evaluacion', now(self::ZONA)->toDateTimeString());
            Configuracion::actualizar('alertas_ultima_evaluacion_origen', $origen);
        }

        return $creadas;
    }

    /**
     * Período a evaluar por las reglas de brecha: el mes anterior si tiene datos;
     * si no, el mes en curso desde el día 20.
     */
    private static function periodoAEvaluar(): ?array
    {
        $hoy = now(self::ZONA)->startOfDay();
        $anterior = $hoy->copy()->startOfMonth()->subMonth();

        $tieneAnterior = AsignacionHora::where('mes', $anterior->month)
            ->where('anio', $anterior->year)
            ->exists();

        if ($tieneAnterior) {
            return ['mes' => (int) $anterior->month, 'anio' => (int) $anterior->year];
        }

        if ($hoy->day >= 20) {
            return ['mes' => (int) $hoy->month, 'anio' => (int) $hoy->year];
        }

        return null;
    }

    /** Últimos N meses cerrados, del más reciente al más antiguo. */
    private static function periodosCerrados(int $cantidad): array
    {
        $base = now(self::ZONA)->startOfMonth();
        $periodos = [];

        for ($i = 1; $i <= $cantidad; $i++) {
            $fecha = $base->copy()->subMonths($i);
            $periodos[] = ['mes' => (int) $fecha->month, 'anio' => (int) $fecha->year];
        }

        return $periodos;
    }

    private static function brechaMensual(ReglaAlerta $regla, bool $enviarCorreo): int
    {
        $periodo = self::periodoAEvaluar();

        if (!$periodo) {
            return 0;
        }

        $umbral = max(1, min(100, (float) $regla->parametro('umbral', 20)));

        $asignaciones = AsignacionHora::with('usuario')
            ->where('mes', $periodo['mes'])
            ->where('anio', $periodo['anio'])
            ->get()
            ->groupBy('usuario_id');

        $creadas = 0;

        foreach ($asignaciones as $usuarioId => $items) {
            $programadas = (float) $items->sum('horas_programadas');
            $ejecutadas = (float) $items->sum('horas_ejecutadas');

            if ($programadas <= 0) {
                continue;
            }

            $brecha = round((($programadas - $ejecutadas) / $programadas) * 100, 1);

            if ($brecha < $umbral) {
                continue;
            }

            $usuario = $items->first()->usuario;
            $nombre = $usuario
                ? trim($usuario->nombre . ' ' . $usuario->apellido)
                : 'Un profesional';

            $creadas += self::notificar(
                $regla,
                'brecha_mensual',
                'Brecha mensual alta',
                'El profesional ' . $nombre . ' registra una brecha de ' . self::porcentaje($brecha)
                    . ' en ' . self::periodoLegible($periodo) . ' (' . self::horas($programadas)
                    . ' programadas vs. ' . self::horas($ejecutadas) . ' ejecutadas).',
                route('dashboard', ['mes' => $periodo['mes'], 'anio' => $periodo['anio']]),
                'brecha_mensual_' . $periodo['anio'] . '_' . $periodo['mes'],
                (int) $usuarioId,
                self::clavePeriodo($periodo),
                $brecha,
                $umbral,
                $enviarCorreo
            );
        }

        return $creadas;
    }

    private static function establecimientoBajo(ReglaAlerta $regla, bool $enviarCorreo): int
    {
        $periodo = self::periodoAEvaluar();

        if (!$periodo) {
            return 0;
        }

        $umbral = max(1, min(100, (float) $regla->parametro('umbral', 50)));

        $asignaciones = AsignacionHora::with('usuario.establecimientoAsignado')
            ->where('mes', $periodo['mes'])
            ->where('anio', $periodo['anio'])
            ->get()
            ->filter(fn ($asignacion) => $asignacion->usuario?->establecimiento_id)
            ->groupBy(fn ($asignacion) => $asignacion->usuario->establecimiento_id);

        $creadas = 0;

        foreach ($asignaciones as $establecimientoId => $items) {
            $programadas = (float) $items->sum('horas_programadas');
            $ejecutadas = (float) $items->sum('horas_ejecutadas');

            if ($programadas <= 0) {
                continue;
            }

            $cumplimiento = round(($ejecutadas / $programadas) * 100, 1);

            if ($cumplimiento >= $umbral) {
                continue;
            }

            $establecimiento = $items->first()->usuario->establecimientoAsignado;
            $nombre = $establecimiento?->nombre ?? 'Establecimiento #' . $establecimientoId;

            $creadas += self::notificar(
                $regla,
                'establecimiento_bajo',
                'Establecimiento bajo el umbral',
                'El establecimiento ' . $nombre . ' registra ' . self::porcentaje($cumplimiento)
                    . ' de cumplimiento en ' . self::periodoLegible($periodo)
                    . ' (umbral ' . self::porcentaje($umbral) . ').',
                route('dashboard', [
                    'establecimiento_id' => $establecimientoId,
                    'mes' => $periodo['mes'],
                    'anio' => $periodo['anio'],
                ]),
                'establecimiento_bajo_' . $periodo['anio'] . '_' . $periodo['mes'],
                (int) $establecimientoId,
                self::clavePeriodo($periodo),
                $cumplimiento,
                $umbral,
                $enviarCorreo
            );
        }

        return $creadas;
    }

    private static function sinEjecucion(ReglaAlerta $regla, bool $enviarCorreo): int
    {
        $meses = max(1, min(12, (int) $regla->parametro('meses', 2)));
        $periodos = self::periodosCerrados($meses);
        $ultimo = $periodos[0];

        $asignaciones = AsignacionHora::where(function ($query) use ($periodos) {
            foreach ($periodos as $periodo) {
                $query->orWhere(function ($sub) use ($periodo) {
                    $sub->where('mes', $periodo['mes'])->where('anio', $periodo['anio']);
                });
            }
        })->get()->groupBy('usuario_id');

        $creadas = 0;

        foreach ($asignaciones as $usuarioId => $items) {
            $cumpleTodos = true;

            foreach ($periodos as $periodo) {
                $delPeriodo = $items->filter(
                    fn ($asignacion) => (int) $asignacion->mes === $periodo['mes']
                        && (int) $asignacion->anio === $periodo['anio']
                );

                $programadas = (float) $delPeriodo->sum('horas_programadas');
                $ejecutadas = (float) $delPeriodo->sum('horas_ejecutadas');

                if ($programadas <= 0 || $ejecutadas > 0) {
                    $cumpleTodos = false;
                    break;
                }
            }

            if (!$cumpleTodos) {
                continue;
            }

            $usuario = Usuario::find($usuarioId);

            if (!$usuario) {
                continue;
            }

            $nombre = trim($usuario->nombre . ' ' . $usuario->apellido);

            $creadas += self::notificar(
                $regla,
                'sin_ejecucion',
                'Profesional sin horas ejecutadas',
                $nombre . ' acumula ' . $meses . ' mes(es) cerrado(s) con programación y 0 horas ejecutadas'
                    . ' (último: ' . self::periodoLegible($ultimo) . ').',
                route('dashboard', ['mes' => $ultimo['mes'], 'anio' => $ultimo['anio']]),
                'sin_ejecucion_' . $ultimo['anio'] . '_' . $ultimo['mes'],
                (int) $usuarioId,
                self::clavePeriodo($ultimo),
                null,
                (float) $meses,
                $enviarCorreo
            );
        }

        return $creadas;
    }

    /**
     * Crea el aviso para cada administrador, solo si no existía para esa referencia.
     * Cuando el aviso es nuevo, además queda la traza y (si corresponde) sale el correo.
     */
    private static function notificar(
        ReglaAlerta $regla,
        string $tipo,
        string $titulo,
        string $mensaje,
        string $url,
        string $referenciaTipo,
        int $referenciaId,
        ?string $periodo = null,
        ?float $valor = null,
        ?float $umbral = null,
        bool $enviarCorreo = false
    ): int {
        $creadas = 0;

        foreach (Usuario::where('rol', 'Administrador')->where('estado', true)->pluck('id') as $adminId) {
            $notificacion = Notificacion::firstOrCreate(
                [
                    'usuario_id' => $adminId,
                    'tipo' => $tipo,
                    'referencia_tipo' => $referenciaTipo,
                    'referencia_id' => $referenciaId,
                ],
                [
                    'titulo' => $titulo,
                    'mensaje' => mb_substr($mensaje, 0, 255),
                    'url' => $url,
                ]
            );

            if ($notificacion->wasRecentlyCreated) {
                $creadas++;
            }
        }

        if ($creadas > 0) {
            RegistroAlertas::registrar(
                $regla,
                $tipo,
                $titulo,
                $mensaje,
                $url,
                $tipo . '#' . $referenciaTipo . '#' . $referenciaId,
                $referenciaTipo,
                $referenciaId,
                $periodo,
                $valor,
                $umbral,
                $enviarCorreo
            );
        }

        return $creadas;
    }

    private static function clavePeriodo(array $periodo): string
    {
        return sprintf('%04d-%02d', $periodo['anio'], $periodo['mes']);
    }

    private static function periodoLegible(array $periodo): string
    {
        return (self::MESES[$periodo['mes']] ?? 'mes') . ' ' . $periodo['anio'];
    }

    private static function porcentaje(float $valor): string
    {
        return number_format($valor, 1, ',', '.') . '%';
    }

    private static function horas(float $valor): string
    {
        return number_format($valor, 1, ',', '.') . ' h';
    }
}
