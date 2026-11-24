<?php

namespace Tests\Feature;

use App\Models\Actividad;
use App\Models\Agenda;
use App\Models\Establecimiento;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MiAgendaFechaTest extends TestCase
{
    use RefreshDatabase;

    public function test_bloque_de_fecha_puntual_solo_aparece_en_esa_fecha(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 24, 9, 0, 0, 'America/Santiago'));

        $est = Establecimiento::firstOrCreate(['nombre' => 'CESFAM Piloto']);
        $tipo = TipoActividad::firstOrCreate(['codigo' => 'taller'], ['nombre' => 'Taller', 'activo' => true]);
        $act = Actividad::firstOrCreate(['codigo' => 'TALLER'], ['tipo_actividad_id' => $tipo->id, 'nombre' => 'Taller grupal', 'activo' => true]);
        $usuario = Usuario::create([
            'nombre' => 'Ana', 'apellido' => 'Pérez', 'rut' => '22222222-2', 'usuario' => 'ana',
            'email' => 'ana@t.cl', 'password' => bcrypt('secret'), 'rol' => 'Usuario',
            'estado' => true, 'establecimiento_id' => $est->id,
        ]);

        // Martes 24 de noviembre, solo esa fecha
        Agenda::create([
            'usuario_id' => $usuario->id, 'actividad_id' => $act->id, 'anio' => 2026, 'mes' => 11,
            'fecha' => '2026-11-24', 'dia_semana' => 2, 'hora_inicio' => '08:00', 'hora_fin' => '12:00', 'cupos' => 6,
        ]);

        $respuesta = $this->actingAs($usuario)->get('/mi-agenda?mes=11&anio=2026')->assertOk();

        $this->assertSame(1, $respuesta->viewData('diasConAtencion'));

        // Hoy en tu agenda lo muestra el 24 y no el martes 17
        $this->actingAs($usuario)->get('/mis-consultas')->assertOk()->assertSee('Taller grupal');
        Carbon::setTestNow(Carbon::create(2026, 11, 17, 9, 0, 0, 'America/Santiago'));
        $this->actingAs($usuario)->get('/mis-consultas')->assertOk()->assertDontSee('Taller grupal');

        Carbon::setTestNow();
    }
}
