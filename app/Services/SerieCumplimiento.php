<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class SerieCumplimiento
{
    private const MESES = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
    ];

    private const MESES_CORTOS = [
        1 => 'Ene', 2 => 'Feb', 3 => 'Mar', 4 => 'Abr', 5 => 'May', 6 => 'Jun',
        7 => 'Jul', 8 => 'Ago', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic',
    ];

    /**
     * Agrupa las asignaciones en una serie de meses móviles.
     *
     * El último mes de la serie es el actual, salvo que existan datos de un
     * período posterior (por ejemplo, programación cargada con anticipación).
     */
    public static function construir(Collection $asignaciones, array $umbrales, int $cantidad = 12): array
    {
        $amarillo = (int) ($umbrales['amarillo'] ?? 50);
        $verde = (int) ($umbrales['verde'] ?? 80);

        $hoy = now('America/Santiago')->startOfMonth();
        $ultimoConDatos = self::ultimoPeriodo($asignaciones);

        $fin = $ultimoConDatos && $ultimoConDatos->greaterThan($hoy)
            ? $ultimoConDatos
            : $hoy->copy();

        $inicio = $fin->copy()->subMonths($cantidad - 1);

        $serie = [];

        for ($i = 0; $i < $cantidad; $i++) {
            $mes = $inicio->copy()->addMonths($i);
            $clave = $mes->format('Y-m');

            $serie[$clave] = (object) [
                'clave' => $clave,
                'anio' => (int) $mes->year,
                'mes' => (int) $mes->month,
                'etiqueta' => self::MESES_CORTOS[(int) $mes->month] . ' ' . substr((string) $mes->year, -2),
                'etiqueta_larga' => self::MESES[(int) $mes->month] . ' ' . $mes->year,
                'programadas' => 0.0,
                'ejecutadas' => 0.0,
            ];
        }

        foreach ($asignaciones as $asignacion) {
            $anio = (int) ($asignacion->anio ?? 0);
            $mes = (int) ($asignacion->mes ?? 0);

            if ($mes < 1 || $mes > 12) {
                continue;
            }

            $clave = sprintf('%04d-%02d', $anio, $mes);

            if (!isset($serie[$clave])) {
                continue;
            }

            $serie[$clave]->programadas += (float) ($asignacion->horas_programadas ?? 0);
            $serie[$clave]->ejecutadas += (float) ($asignacion->horas_ejecutadas ?? 0);
        }

        foreach ($serie as $mes) {
            $mes->brecha = $mes->programadas - $mes->ejecutadas;
            $mes->porcentaje = $mes->programadas > 0
                ? round($mes->ejecutadas / $mes->programadas * 100, 1)
                : 0.0;
            $mes->tiene_datos = $mes->programadas > 0 || $mes->ejecutadas > 0;

            if (!$mes->tiene_datos) {
                [$mes->estado, $mes->estado_texto, $mes->estado_clase, $mes->estado_hex] = [
                    'sin_datos', 'Sin datos',
                    'border-slate-200 bg-slate-50 text-slate-500',
                    '#cbd5e1',
                ];
            } elseif ($mes->porcentaje < $amarillo) {
                [$mes->estado, $mes->estado_texto, $mes->estado_clase, $mes->estado_hex] = [
                    'critico', 'Crítico',
                    'border-rose-200 bg-rose-50 text-rose-700',
                    '#f43f5e',
                ];
            } elseif ($mes->porcentaje < $verde) {
                [$mes->estado, $mes->estado_texto, $mes->estado_clase, $mes->estado_hex] = [
                    'seguimiento', 'En seguimiento',
                    'border-amber-200 bg-amber-50 text-amber-700',
                    '#f59e0b',
                ];
            } else {
                [$mes->estado, $mes->estado_texto, $mes->estado_clase, $mes->estado_hex] = [
                    'adecuado', 'Adecuado',
                    'border-emerald-200 bg-emerald-50 text-emerald-700',
                    '#10b981',
                ];
            }
        }

        return array_values($serie);
    }

    private static function ultimoPeriodo(Collection $asignaciones): ?Carbon
    {
        $periodos = $asignaciones
            ->filter(function ($asignacion) {
                $mes = (int) ($asignacion->mes ?? 0);
                $anio = (int) ($asignacion->anio ?? 0);

                return $mes >= 1 && $mes <= 12 && $anio > 0;
            })
            ->map(fn ($asignacion) => (int) $asignacion->anio * 12 + (int) $asignacion->mes);

        if ($periodos->isEmpty()) {
            return null;
        }

        $maximo = $periodos->max();
        $anio = intdiv($maximo - 1, 12);
        $mes = $maximo - $anio * 12;

        return Carbon::create($anio, $mes, 1);
    }
}
