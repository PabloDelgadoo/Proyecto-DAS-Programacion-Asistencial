<?php

namespace Tests\Feature;

use App\Models\Actividad;
use App\Models\AsignacionHora;
use App\Models\Establecimiento;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CharterVerificacionTest extends TestCase
{
    use RefreshDatabase;

    public function test_programacion_anual_muestra_matriz_y_guarda_horas(): void
    {
        $establecimiento = Establecimiento::firstOrCreate(['nombre' => 'CESFAM Piloto']);

        $tipo = TipoActividad::firstOrCreate(['codigo' => 'consulta_medica'], ['nombre' => 'Consulta médica', 'activo' => true]);
        $actividad = Actividad::firstOrCreate(['codigo' => 'CONS-MED'], [
            'tipo_actividad_id' => $tipo->id,
            'nombre' => 'Consulta médica',
            'activo' => true,
        ]);

        $admin = Usuario::create([
            'nombre' => 'Admin',
            'apellido' => 'Prueba',
            'rut' => '11111111-1',
            'usuario' => 'admin',
            'email' => 'admin@test.cl',
            'password' => bcrypt('secret'),
            'rol' => 'Administrador',
            'estado' => true,
            'establecimiento_id' => $establecimiento->id,
        ]);

        $profesional = Usuario::create([
            'nombre' => 'Ana',
            'apellido' => 'Pérez',
            'rut' => '22222222-2',
            'usuario' => 'ana',
            'email' => 'ana@test.cl',
            'password' => bcrypt('secret'),
            'rol' => 'Usuario',
            'estado' => true,
            'establecimiento_id' => $establecimiento->id,
        ]);

        AsignacionHora::create([
            'usuario_id' => $profesional->id,
            'actividad_id' => $actividad->id,
            'mes' => 1,
            'anio' => 2026,
            'horas_programadas' => 40,
            'horas_ejecutadas' => 30,
            'fecha_limite' => '2026-01-31',
        ]);

        $this->actingAs($admin)
            ->get('/programacion-anual?anio=2026')
            ->assertOk()
            ->assertSee('Matriz de programación 2026')
            ->assertSee('Ana')
            ->assertSee('En seguimiento');

        $horas = array_fill(1, 12, null);
        $horas[1] = 44;
        $horas[2] = 44;

        $this->actingAs($admin)
            ->post('/programacion-anual', [
                'usuario_id' => $profesional->id,
                'actividad_id' => $actividad->id,
                'anio' => 2026,
                'horas' => $horas,
            ])
            ->assertRedirect('/programacion-anual?anio=2026');

        $this->assertDatabaseHas('asignacion_horas', [
            'usuario_id' => $profesional->id,
            'actividad_id' => $actividad->id,
            'mes' => 2,
            'anio' => 2026,
            'horas_programadas' => 44,
        ]);

        // El mes 1 ya existía: se actualiza la programación y se conservan las ejecutadas.
        $enero = AsignacionHora::where('usuario_id', $profesional->id)->where('mes', 1)->first();
        $this->assertEquals(44, (float) $enero->horas_programadas);
        $this->assertEquals(30, (float) $enero->horas_ejecutadas);
    }

    public function test_dashboard_muestra_semaforo_por_profesional_y_brecha_de_prestaciones(): void
    {
        $establecimiento = Establecimiento::firstOrCreate(['nombre' => 'CESFAM Piloto']);

        $tipo = TipoActividad::firstOrCreate(['codigo' => 'consulta_medica'], ['nombre' => 'Consulta médica', 'activo' => true]);
        $actividad = Actividad::firstOrCreate(['codigo' => 'CONS-MED'], [
            'tipo_actividad_id' => $tipo->id,
            'nombre' => 'Consulta médica',
            'activo' => true,
        ]);

        $admin = Usuario::create([
            'nombre' => 'Admin',
            'apellido' => 'Prueba',
            'rut' => '11111111-1',
            'usuario' => 'admin',
            'email' => 'admin@test.cl',
            'password' => bcrypt('secret'),
            'rol' => 'Administrador',
            'estado' => true,
            'establecimiento_id' => $establecimiento->id,
        ]);

        $profesional = Usuario::create([
            'nombre' => 'Ana',
            'apellido' => 'Pérez',
            'rut' => '22222222-2',
            'usuario' => 'ana',
            'email' => 'ana@test.cl',
            'password' => bcrypt('secret'),
            'rol' => 'Usuario',
            'estado' => true,
            'establecimiento_id' => $establecimiento->id,
        ]);

        AsignacionHora::create([
            'usuario_id' => $profesional->id,
            'actividad_id' => $actividad->id,
            'mes' => 1,
            'anio' => 2026,
            'horas_programadas' => 40,
            'horas_ejecutadas' => 10,
            'fecha_limite' => '2026-01-31',
        ]);

        \App\Models\Consulta::create([
            'usuario_id' => $profesional->id,
            'nombre' => 'Consulta médica',
            'meta_mensual' => 100,
            'realizadas' => 60,
        ]);

        $this->actingAs($admin)
            ->get('/dashboard?anio=2026')
            ->assertOk()
            ->assertSee('Ranking por profesional')
            ->assertSee('Brecha de prestaciones')
            ->assertSee('Crítico');
    }
}
