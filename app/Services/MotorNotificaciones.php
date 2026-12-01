<?php

namespace App\Services;

use App\Models\AsignacionHora;
use App\Models\Notificacion;
use App\Models\ReglaAlerta;
use App\Models\Usuario;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * Motor de notificaciones para el Administrador.
 *
 * Genera tres tipos de aviso sobre las tareas asignadas (asignaciones de horas):
 *  - completada: las horas ejecutadas llegaron a las programadas.
 *  - por_vencer: faltan pocos días para la fecha límite y no está completa.
 *  - vencida:    pasó la fecha límite y no se completó.
 *
 * Nunca crea dos veces el mismo aviso para la misma tarea.
 *
 * Al Usuario (trabajador) dueño de la tarea también le avisa:
 *  - asignada:     se le asignó una tarea nueva.
 *  - aviso_semana: falta una semana (o menos) para la fecha límite.
 *  - por_vencer:   faltan los mismos días que usa la regla del administrador.
 */
class MotorNotificaciones
{
    private const ZONA = 'America/Santiago';

    /** Días de anticipación del aviso semanal al trabajador. */
    private const DIAS_SEMANA = 7;

    /** Días de aviso configurados para la regla "tarea por vencer". */
    public static function diasAviso(): int
    {
        return self::configuracionReglas()['dias'];
    }

    /** Estado y parámetros de las reglas de plazo, con valores por defecto si faltan. */
    private static function configuracionReglas(): array
    {
        try {
            $reglas = ReglaAlerta::whereIn('clave', ['tarea_por_vencer', 'tarea_vencida'])
                ->get()
                ->keyBy('clave');
        } catch (\Throwable $e) {
            $reglas = collect();
        }

        $porVencer = $reglas->get('tarea_por_vencer');
        $vencida = $reglas->get('tarea_vencida');

        return [
            'dias' => max(1, min(30, (int) ($porVencer?->parametro('dias', 3) ?? 3))),
            'por_vencer' => $porVencer?->activa ?? true,
            'vencida' => $vencida?->activa ?? true,
        ];
    }

    /** Se llama cuando se crea una asignación: avisa al trabajador que tiene una tarea nueva. */
    public static function alCrearAsignacion(AsignacionHora $asignacion): void
    {
        try {
            self::avisarNuevaTarea($asignacion);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Se llama cuando se actualiza una asignación: avisa si recién se completó. */
    public static function alActualizarAsignacion(AsignacionHora $asignacion): void
    {
        // Si la tarea pasó a otro trabajador, al nuevo le llega el aviso de tarea asignada.
        if ($asignacion->wasChanged('usuario_id')) {
            try {
                self::avisarNuevaTarea($asignacion);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        if (!$asignacion->wasChanged(['horas_ejecutadas', 'horas_programadas'])) {
            return;
        }

        $antesCompleta = self::completa(
            $asignacion->getRawOriginal('horas_ejecutadas'),
            $asignacion->getRawOriginal('horas_programadas')
        );

        $ahoraCompleta = self::completa($asignacion->horas_ejecutadas, $asignacion->horas_programadas);

        if ($ahoraCompleta && !$antesCompleta) {
            self::avisarAdministradores(
                'completada',
                'Tarea completada',
                self::nombreUsuario($asignacion) . ' completó la tarea «' . self::nombreTarea($asignacion) . '» ('
                    . self::horas($asignacion->horas_ejecutadas) . ' de ' . self::horas($asignacion->horas_programadas) . ').',
                $asignacion
            );
        }
    }

    /**
     * Revisa las tareas que están por vencer o vencidas.
     * Se ejecuta como máximo una vez cada 5 minutos para no recargar el sistema,
     * salvo en las evaluaciones programadas o manuales ($forzar).
     *
     * El correo solo se envía en esas evaluaciones explícitas ($enviarCorreo),
     * nunca al abrir una página.
     */
    public static function revisarVencimientos(bool $forzar = false, bool $enviarCorreo = false): void
    {
        $enCache = Cache::add('notificaciones_revision_vencimientos', true, now()->addMinutes(5));

        if (!$enCache && !$forzar) {
            return;
        }

        try {
            $config = self::configuracionReglas();

            $hoy = now(self::ZONA)->startOfDay();
            $limiteAviso = $hoy->copy()->addDays(max($config['dias'], self::DIAS_SEMANA));

            $pendientes = AsignacionHora::with('usuario')
                ->whereNotNull('fecha_limite')
                ->whereDate('fecha_limite', '<=', $limiteAviso->toDateString())
                ->get()
                ->reject(fn ($a) => self::completa($a->horas_ejecutadas, $a->horas_programadas));

            foreach ($pendientes as $asignacion) {
                self::revisarVencimientoDe($asignacion, $hoy, $config, $enviarCorreo);
                self::avisarPlazoAlTrabajador($asignacion, $hoy, $config);
            }
        } catch (\Throwable $e) {
            // Si algo falla (ej. falta una tabla), no se interrumpe la página.
            report($e);
        }
    }

    /** Revisa una sola tarea al momento de crearla o modificarla (sin esperar). */
    public static function revisarAsignacion(AsignacionHora $asignacion): void
    {
        try {
            if (!$asignacion->fecha_limite || self::completa($asignacion->horas_ejecutadas, $asignacion->horas_programadas)) {
                return;
            }

            $config = self::configuracionReglas();

            $hoy = now(self::ZONA)->startOfDay();
            $fecha = Carbon::parse($asignacion->fecha_limite->toDateString(), self::ZONA)->startOfDay();

            if ($fecha->lte($hoy->copy()->addDays(max($config['dias'], self::DIAS_SEMANA)))) {
                $asignacion->loadMissing('usuario');
                self::revisarVencimientoDe($asignacion, $hoy, $config);
                self::avisarPlazoAlTrabajador($asignacion, $hoy, $config);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Crea el aviso de "por vencer" o "vencida" para una tarea pendiente. */
    private static function revisarVencimientoDe(AsignacionHora $asignacion, Carbon $hoy, array $config, bool $enviarCorreo = false): void
    {
        $fecha = Carbon::parse($asignacion->fecha_limite->toDateString(), self::ZONA)->startOfDay();
        $porcentaje = self::porcentaje($asignacion);

        if ($fecha->lt($hoy)) {
            if (!$config['vencida']) {
                return;
            }

            self::avisarAdministradores(
                'vencida',
                'Tarea vencida',
                'La tarea «' . self::nombreTarea($asignacion) . '» de ' . self::nombreUsuario($asignacion)
                    . ' venció el ' . $fecha->format('d/m/Y') . ' sin completarse (' . $porcentaje . '%).',
                $asignacion,
                'tarea_vencida',
                $enviarCorreo
            );
        } else {
            if (!$config['por_vencer']) {
                return;
            }

            $dias = (int) $hoy->diffInDays($fecha);

            if ($dias > $config['dias']) {
                return; // todavía no corresponde avisar al administrador
            }
            $cuando = match ($dias) {
                0 => 'vence hoy',
                1 => 'vence mañana',
                default => 'vence en ' . $dias . ' días',
            };

            self::avisarAdministradores(
                'por_vencer',
                'Tarea por vencer',
                'La tarea «' . self::nombreTarea($asignacion) . '» de ' . self::nombreUsuario($asignacion)
                    . ' ' . $cuando . ' (' . $fecha->format('d/m/Y') . ') y lleva ' . $porcentaje . '%.',
                $asignacion,
                'tarea_por_vencer',
                $enviarCorreo
            );
        }
    }

    /* ----------------------------------------------------------------- */
    /*  Avisos para el trabajador (rol Usuario)                          */
    /* ----------------------------------------------------------------- */

    /** Aviso de "tarea asignada" al trabajador dueño de la tarea. */
    private static function avisarNuevaTarea(AsignacionHora $asignacion): void
    {
        $asignacion->loadMissing('actividad');

        $mensaje = 'Se te asignó la tarea «' . self::nombreTarea($asignacion) . '»: '
            . self::horas($asignacion->horas_programadas) . ' para ' . self::periodo($asignacion);

        if ($asignacion->fecha_limite) {
            $mensaje .= ', con fecha límite el ' . $asignacion->fecha_limite->format('d/m/Y');
        }

        self::avisarTrabajador($asignacion, 'asignada', 'Nueva tarea asignada', $mensaje . '.');
    }

    /**
     * Avisos de plazo al trabajador:
     *  - por_vencer:   faltan los días de la regla del administrador (ej. 3) o menos.
     *  - aviso_semana: falta una semana o menos (si todavía no corresponde "por vencer").
     */
    private static function avisarPlazoAlTrabajador(AsignacionHora $asignacion, Carbon $hoy, array $config): void
    {
        $fecha = Carbon::parse($asignacion->fecha_limite->toDateString(), self::ZONA)->startOfDay();

        if ($fecha->lt($hoy)) {
            return; // ya venció: eso lo ve el administrador
        }

        $dias = (int) $hoy->diffInDays($fecha);
        $tarea = '«' . self::nombreTarea($asignacion) . '»';
        $avance = 'Llevas ' . self::horas($asignacion->horas_ejecutadas) . ' de '
            . self::horas($asignacion->horas_programadas) . ' (' . self::porcentaje($asignacion) . '%).';

        if ($config['por_vencer'] && $dias <= $config['dias']) {
            $cuando = match ($dias) {
                0 => 'vence hoy',
                1 => 'vence mañana',
                default => 'vence en ' . $dias . ' días',
            };

            self::avisarTrabajador(
                $asignacion,
                'por_vencer',
                'Tu tarea está por vencer',
                'Tu tarea ' . $tarea . ' ' . $cuando . ' (' . $fecha->format('d/m/Y') . '). ' . $avance
            );

            return;
        }

        if ($dias <= self::DIAS_SEMANA) {
            self::avisarTrabajador(
                $asignacion,
                'aviso_semana',
                'Queda una semana',
                'Tu tarea ' . $tarea . ' termina el ' . $fecha->format('d/m/Y') . ' (en ' . $dias . ' días). ' . $avance
            );
        }
    }

    /** Crea el aviso para el trabajador dueño de la tarea, solo si no lo tenía ya. */
    private static function avisarTrabajador(AsignacionHora $asignacion, string $tipo, string $titulo, string $mensaje): void
    {
        // Se busca de nuevo por si la tarea se acaba de pasar a otro trabajador
        $usuario = Usuario::find($asignacion->usuario_id);

        if (!$usuario || $usuario->rol !== 'Usuario' || !$usuario->estado) {
            return;
        }

        Notificacion::firstOrCreate(
            [
                'usuario_id' => $usuario->id,
                'tipo' => $tipo,
                'referencia_tipo' => 'asignacion_horas',
                'referencia_id' => $asignacion->id,
            ],
            [
                'titulo' => $titulo,
                'mensaje' => mb_substr($mensaje, 0, 255),
                'url' => route('mis-consultas'),
            ]
        );
    }

    /**
     * Avisa cuando el trabajador completó todas las horas programadas del mes.
     * Le llega a él y a los administradores, una sola vez por mes.
     * Por cada tarea se cuenta como máximo lo programado, así una tarea
     * con horas de más no tapa a otra que esté atrasada.
     */
    public static function revisarMesCumplido(int $usuarioId, int $mes, int $anio): bool
    {
        try {
            $usuario = Usuario::find($usuarioId);

            if (!$usuario || $usuario->rol !== 'Usuario' || !$usuario->estado) {
                return false;
            }

            $tareas = AsignacionHora::where('usuario_id', $usuarioId)
                ->where('mes', $mes)
                ->where('anio', $anio)
                ->get();

            $programadas = (float) $tareas->sum('horas_programadas');
            $cumplidas = (float) $tareas->sum(
                fn (AsignacionHora $t) => min((float) $t->horas_ejecutadas, (float) $t->horas_programadas)
            );

            if ($programadas <= 0 || $cumplidas < $programadas) {
                return false;
            }

            $meses = [1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
                'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
            $periodo = ($meses[$mes] ?? 'el mes') . ' ' . $anio;
            $clave = $anio * 100 + $mes;

            $aviso = Notificacion::firstOrCreate(
                [
                    'usuario_id' => $usuarioId,
                    'tipo' => 'mes_cumplido',
                    'referencia_tipo' => 'cumplimiento_mensual',
                    'referencia_id' => $clave,
                ],
                [
                    'titulo' => '¡Cumpliste tus horas del mes!',
                    'mensaje' => mb_substr('Completaste las ' . self::horas($programadas) . ' programadas de '
                        . $periodo . ' en tus ' . $tareas->count() . ' tareas. ¡Buen trabajo!', 0, 255),
                    'url' => route('registro-diario.index'),
                ]
            );

            $nombre = trim($usuario->nombre . ' ' . $usuario->apellido);

            foreach (Usuario::where('rol', 'Administrador')->where('estado', true)->pluck('id') as $adminId) {
                Notificacion::firstOrCreate(
                    [
                        'usuario_id' => $adminId,
                        'tipo' => 'mes_cumplido',
                        'referencia_tipo' => 'mes_cumplido_' . $clave,
                        'referencia_id' => $usuarioId,
                    ],
                    [
                        'titulo' => 'Profesional cumplió sus horas del mes',
                        'mensaje' => mb_substr($nombre . ' completó las ' . self::horas($programadas)
                            . ' programadas de ' . $periodo . '.', 0, 255),
                        'url' => route('asignacion-horas.index'),
                    ]
                );
            }

            return $aviso->wasRecentlyCreated;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }

    private static function periodo(AsignacionHora $asignacion): string
    {
        $meses = [1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
            'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

        return ($meses[(int) $asignacion->mes] ?? 'el mes') . ' ' . $asignacion->anio;
    }

    /* ----------------------------------------------------------------- */

    /**
     * Crea el aviso para cada administrador, solo si no lo tenía ya.
     * Si la regla está en el catálogo ($reglaClave), la alerta queda en el historial
     * y, en las evaluaciones explícitas, sale también por correo.
     */
    private static function avisarAdministradores(
        string $tipo,
        string $titulo,
        string $mensaje,
        AsignacionHora $asignacion,
        ?string $reglaClave = null,
        bool $enviarCorreo = false
    ): void {
        $administradores = Usuario::where('rol', 'Administrador')->where('estado', true)->pluck('id');
        $creadas = 0;

        foreach ($administradores as $adminId) {
            $notificacion = Notificacion::firstOrCreate(
                [
                    'usuario_id' => $adminId,
                    'tipo' => $tipo,
                    'referencia_tipo' => 'asignacion_horas',
                    'referencia_id' => $asignacion->id,
                ],
                [
                    'titulo' => $titulo,
                    'mensaje' => mb_substr($mensaje, 0, 255),
                    'url' => route('asignacion-horas.index'),
                ]
            );

            if ($notificacion->wasRecentlyCreated) {
                $creadas++;
            }
        }

        if ($creadas === 0 || $reglaClave === null) {
            return;
        }

        $regla = ReglaAlerta::where('clave', $reglaClave)->first();

        if (!$regla) {
            return;
        }

        RegistroAlertas::registrar(
            $regla,
            $tipo,
            $titulo,
            $mensaje,
            route('asignacion-horas.index'),
            $tipo . '#asignacion_horas#' . $asignacion->id,
            'asignacion_horas',
            (int) $asignacion->id,
            sprintf('%04d-%02d', (int) $asignacion->anio, (int) $asignacion->mes),
            $asignacion->fecha_limite
                ? (float) now(self::ZONA)->startOfDay()->diffInDays(
                    Carbon::parse($asignacion->fecha_limite->toDateString(), self::ZONA)->startOfDay(),
                    false
                )
                : null,
            (float) $regla->parametro('dias', 3),
            $enviarCorreo
        );
    }

    private static function completa($ejecutadas, $programadas): bool
    {
        return (float) $programadas > 0 && (float) $ejecutadas >= (float) $programadas;
    }

    private static function porcentaje(AsignacionHora $asignacion): int
    {
        $programadas = (float) $asignacion->horas_programadas;

        return $programadas > 0 ? (int) min(100, round((float) $asignacion->horas_ejecutadas / $programadas * 100)) : 0;
    }

    private static function horas($valor): string
    {
        return rtrim(rtrim(number_format((float) $valor, 2, ',', '.'), '0'), ',') . ' h';
    }

    private static function nombreTarea(AsignacionHora $asignacion): string
    {
        return $asignacion->actividad?->nombre ?? 'Sin actividad';
    }

    private static function nombreUsuario(AsignacionHora $asignacion): string
    {
        $usuario = $asignacion->usuario;

        return $usuario ? trim($usuario->nombre . ' ' . $usuario->apellido) : 'Un usuario';
    }
}
