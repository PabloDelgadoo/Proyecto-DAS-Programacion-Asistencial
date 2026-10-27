<?php

namespace App\Console\Commands;

use App\Services\MotorAlertas;
use App\Services\MotorNotificaciones;
use Illuminate\Console\Command;

class EvaluarAlertas extends Command
{
    protected $signature = 'alertas:evaluar';

    protected $description = 'Evalúa las reglas de alerta activas y genera las notificaciones correspondientes';

    public function handle(): int
    {
        $creadas = MotorAlertas::evaluar();
        MotorNotificaciones::revisarVencimientos();

        $this->info('Notificaciones nuevas: ' . $creadas);

        return self::SUCCESS;
    }
}
