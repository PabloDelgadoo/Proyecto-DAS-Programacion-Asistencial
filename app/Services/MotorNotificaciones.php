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
 */
class MotorNotificaciones
{
    private const ZONA = 'America/Santiago';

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

    /** Se llama cuando se actualiza una asignación: avisa si recién se completó. */
    public static function alActualizarAsignacion(AsignacionHora $asignacion): void
    {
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
     * Se ejecuta como máximo una vez cada 5 minutos para no recargar el sistema.
     */
    public static function revisarVencimientos(): void
    {
        if (!Cache::add('notificaciones_revision_vencimientos', true, now()->addMinutes(5))) {
            return;
        }

        try {
            $config = self::configuracionReglas();

            if (!$config['por_vencer'] && !$config['vencida']) {
                return;
            }

            $hoy = now(self::ZONA)->startOfDay();
            $limiteAviso = $hoy->copy()->addDays($config['dias']);

            $pendientes = AsignacionHora::with('usuario')
                ->whereNotNull('fecha_limite')
                ->whereDate('fecha_limite', '<=', $limiteAviso->toDateString())
                ->get()
                ->reject(fn ($a) => self::completa($a->horas_ejecutadas, $a->horas_programadas));

            foreach ($pendientes as $asignacion) {
                self::revisarVencimientoDe($asignacion, $hoy, $config);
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

            if (!$config['por_vencer'] && !$config['vencida']) {
                return;
            }

            $hoy = now(self::ZONA)->startOfDay();
            $fecha = Carbon::parse($asignacion->fecha_limite->toDateString(), self::ZONA)->startOfDay();

            if ($fecha->lte($hoy->copy()->addDays($config['dias']))) {
                $asignacion->loadMissing('usuario');
                self::revisarVencimientoDe($asignacion, $hoy, $config);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Crea el aviso de "por vencer" o "vencida" para una tarea pendiente. */
    private static function revisarVencimientoDe(AsignacionHora $asignacion, Carbon $hoy, array $config): void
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
                $asignacion
            );
        } else {
            if (!$config['por_vencer']) {
                return;
            }

            $dias = (int) $hoy->diffInDays($fecha);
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
                $asignacion
            );
        }
    }

    /* ----------------------------------------------------------------- */

    /** Crea el aviso para cada administrador, solo si no lo tenía ya. */
    private static function avisarAdministradores(string $tipo, string $titulo, string $mensaje, AsignacionHora $asignacion): void
    {
        $administradores = Usuario::where('rol', 'Administrador')->where('estado', true)->pluck('id');

        foreach ($administradores as $adminId) {
            Notificacion::firstOrCreate(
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
        }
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
