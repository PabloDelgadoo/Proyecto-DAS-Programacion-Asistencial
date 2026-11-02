<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CumplimientoExport implements FromCollection, WithHeadings, WithMapping
{
    protected Collection $asignaciones;

    public function __construct($asignaciones)
    {
        $this->asignaciones = collect($asignaciones);
    }

    public function collection(): Collection
    {
        return $this->asignaciones;
    }

    public function headings(): array
    {
        return [
            'Usuario',
            'Establecimiento',
            'Actividad',
            'Tipo de actividad',
            'Mes',
            'Año',
            'Horas programadas',
            'Horas ejecutadas',
            'Brecha (programadas − ejecutadas)',
            'Cumplimiento (%)',
        ];
    }

    public function map($asignacion): array
    {
        $programadas = (float) ($asignacion->horas_programadas ?? 0);
        $ejecutadas = (float) ($asignacion->horas_ejecutadas ?? 0);
        $brecha = $programadas - $ejecutadas;
        $cumplimiento = $programadas > 0
            ? round(($ejecutadas / $programadas) * 100, 1)
            : 0;

        $usuario = $asignacion->usuario;
        $nombre = trim(
            ($usuario?->nombre ?? '') . ' ' .
            ($usuario?->apellido ?? '')
        );

        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo',
            4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
            7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre',
            10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
        ];

        return [
            $nombre !== '' ? $nombre : ($usuario?->usuario ?? 'Sin usuario'),
            $usuario?->establecimientoAsignado?->nombre ?? 'Sin establecimiento',
            $asignacion->actividad?->nombre ?? 'Sin actividad',
            $asignacion->actividad?->tipoActividad?->nombre ?? 'Sin tipo',
            $meses[(int) $asignacion->mes] ?? 'Mes no válido',
            $asignacion->anio,
            $programadas,
            $ejecutadas,
            $brecha,
            $cumplimiento,
        ];
    }
}
