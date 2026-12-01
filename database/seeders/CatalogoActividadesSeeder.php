<?php

namespace Database\Seeders;

use App\Models\Actividad;
use App\Models\TipoActividad;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogoActividadesSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            'consulta_medica' => 'Consulta médica',
            'consulta_profesional' => 'Consulta profesional',
            'prestacion_preventiva' => 'Prestación preventiva',
            'procedimiento' => 'Procedimiento',
            'taller' => 'Taller y educación grupal',
            'capacitacion' => 'Capacitación',
            'otra' => 'Otra actividad',
        ];

        foreach ($tipos as $codigo => $nombre) {
            TipoActividad::updateOrCreate(
                ['codigo' => $codigo],
                ['nombre' => $nombre, 'activo' => true]
            );
        }

        $tiposPorCodigo = TipoActividad::pluck('id', 'codigo');

        $actividades = [
            ['CONS-MED', 'Consulta médica', 'consulta_medica'],
            ['CONS-ENF', 'Consulta de enfermería', 'consulta_profesional'],
            ['CONS-PSI', 'Consulta de psicología', 'consulta_profesional'],
            ['CONS-NUT', 'Consulta nutricional', 'consulta_profesional'],
            ['CONS-DEN', 'Consulta dental', 'consulta_profesional'],
            ['EMPAM', 'EMPAM', 'prestacion_preventiva'],
            ['PAP', 'PAP', 'prestacion_preventiva'],
            ['CONTROL-CR', 'Control de crónico', 'prestacion_preventiva'],
            ['PROC', 'Procedimiento', 'procedimiento'],
            ['TALLER', 'Taller y educación grupal', 'taller'],
            ['CAP', 'Capacitación', 'capacitacion'],
        ];

        $existentes = Actividad::pluck('nombre')
            ->map(fn ($nombre) => $this->normalizar($nombre))
            ->all();

        foreach ($actividades as [$codigo, $nombre, $tipo]) {
            $clave = $this->normalizar($nombre);

            if (in_array($clave, $existentes, true)) {
                continue;
            }

            Actividad::firstOrCreate(
                ['codigo' => $codigo],
                [
                    'tipo_actividad_id' => $tiposPorCodigo[$tipo],
                    'nombre' => $nombre,
                    'establecimiento_id' => null,
                    'activo' => true,
                ]
            );

            $existentes[] = $clave;
        }
    }

    private function normalizar(string $nombre): string
    {
        return Str::lower(Str::ascii(trim($nombre)));
    }
}
