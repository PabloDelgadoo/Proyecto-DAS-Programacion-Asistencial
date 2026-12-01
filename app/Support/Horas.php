<?php

namespace App\Support;

/**
 * Muestra una cantidad de horas en formato legible: 36,5 → "36 h 30 min".
 */
class Horas
{
    public static function formato($valor): string
    {
        $minutosTotales = (int) round(((float) $valor) * 60);
        $signo = $minutosTotales < 0 ? '-' : '';
        $minutosTotales = abs($minutosTotales);
        $horas = intdiv($minutosTotales, 60);
        $minutos = $minutosTotales % 60;

        if ($horas === 0 && $minutos > 0) {
            return $signo . $minutos . ' min';
        }
        if ($minutos === 0) {
            return $signo . number_format($horas, 0, ',', '.') . ' h';
        }

        return $signo . number_format($horas, 0, ',', '.') . ' h ' . $minutos . ' min';
    }
}
