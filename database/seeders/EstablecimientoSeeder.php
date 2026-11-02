<?php

namespace Database\Seeders;

use App\Models\Establecimiento;
use Illuminate\Database\Seeder;

class EstablecimientoSeeder extends Seeder
{
    public function run(): void
    {
        // Son los 15 centros del listado DAS; el KPI-2 habla de 16 y falta
        // que la contraparte confirme el establecimiento restante.
        $nombres = [
            'CESFAM Alcalde León Portus Govinden',
            'CESFAM Paulina Avendaño Pereda',
            'CESFAM Los Cerros de Talcahuano',
            'CESFAM San Vicente',
            'CECOSF Los Lobos - La Gloria',
            'CECOSF Villa Centinela',
            'CECOSF Libertad - Gaete',
            'CECOSF Esmeralda',
            'CECOSF 8 de Mayo',
            'Laboratorio Comunal',
            'UAPO',
            'SAR',
            'Posta de Salud Rural',
            'Clínicas Dentales Municipales',
            'Sala ADRI',
        ];

        foreach ($nombres as $nombre) {
            Establecimiento::firstOrCreate(['nombre' => $nombre]);
        }
    }
}
