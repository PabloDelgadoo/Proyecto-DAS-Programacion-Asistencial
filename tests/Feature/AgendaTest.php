<?php

namespace Tests\Feature;

use App\Models\Actividad;
use App\Models\Agenda;
use App\Models\Establecimiento;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgendaTest extends TestCase
{
    use RefreshDatabase;

    private Establecimiento $establecimiento;

    private TipoActividad $tipo;

    private Actividad $actividad;

    private Usuario $admin;

    private Usuario $profesional;

    protected function setUp(): void
    {
        parent::setUp();

        $this->establecimiento = Establecimiento::firstOrCreate(['nombre' => 'CESFAM Piloto']);

        $this->tipo = TipoActividad::firstOrCreate(
            ['codigo' => 'consulta_medica'],
            ['nombre' => 'Consulta médica', 'activo' => true]
        );

        $this->actividad = Actividad::firstOrCreate(
            ['codigo' => 'CONS-MED'],
            [
                'tipo_actividad_id' => $this->tipo->id,
                'nombre' => 'Consulta médica',
                'activo' => true,
            ]
        );

        $this->admin = Usuario::create([
            'nombre' => 'Admin',
            'apellido' => 'Prueba',
            'rut' => '11111111-1',
            'usuario' => 'admin',
            'email' => 'admin@test.cl',
            'password' => bcrypt('secret'),
            'rol' => 'Administrador',
            'estado' => true,
            'establecimiento_id' => $this->establecimiento->id,
        ]);

        $this->profesional = Usuario::create([
            'nombre' => 'Ana',
            'apellido' => 'Pérez',
            'rut' => '22222222-2',
            'usuario' => 'ana',
            'email' => 'ana@test.cl',
            'password' => bcrypt('secret'),
            'rol' => 'Usuario',
            'estado' => true,
            'establecimiento_id' => $this->establecimiento->id,
            'horas_semana' => 44,
        ]);
    }

    private function bloque(array $cambios = []): array
    {
        return array_merge([
            'usuario_id' => $this->profesional->id,
            'actividad_id' => $this->actividad->id,
            'anio' => 2026,
            'mes' => 1,
            'dia_semana' => 4,
            'hora_inicio' => '08:00',
            'hora_fin' => '12:00',
            'cupos' => 6,
        ], $cambios);
    }

    public function test_admin_crea_bloque_y_el_profesional_lo_ve_en_su_agenda(): void
    {
        $this->actingAs($this->admin)
            ->post('/agendas', $this->bloque())
            ->assertRedirect();

        $this->assertDatabaseHas('agendas', [
            'usuario_id' => $this->profesional->id,
            'mes' => 1,
            'anio' => 2026,
            'dia_semana' => 4,
            'hora_inicio' => '08:00:00',
            'hora_fin' => '12:00:00',
            'cupos' => 6,
        ]);

        $this->assertDatabaseHas('bitacoras', [
            'modulo' => 'Agendas',
            'accion' => 'Creación',
        ]);

        $this->actingAs($this->admin)
            ->get('/agendas?anio=2026&mes=1')
            ->assertOk()
            ->assertSee('Agenda de Enero 2026')
            ->assertSee('Jueves')
            ->assertSee('Consulta médica');

        $this->actingAs($this->profesional)
            ->get('/mi-agenda?anio=2026&mes=1')
            ->assertOk()
            ->assertSee('Consulta médica')
            ->assertSee('08:00 – 12:00');
    }

    public function test_profesional_no_puede_administrar_agendas(): void
    {
        $this->actingAs($this->profesional)->get('/agendas')->assertForbidden();
        $this->actingAs($this->profesional)->post('/agendas', $this->bloque())->assertForbidden();
    }

    public function test_no_permite_bloques_superpuestos_del_mismo_profesional(): void
    {
        Agenda::create($this->bloque());

        $this->actingAs($this->admin)
            ->from('/agendas')
            ->post('/agendas', $this->bloque(['hora_inicio' => '11:00', 'hora_fin' => '13:00']))
            ->assertRedirect('/agendas')
            ->assertSessionHasErrors('hora_inicio');

        $this->assertDatabaseCount('agendas', 1);
    }

    public function test_permite_bloques_contiguos_y_en_otros_dias(): void
    {
        Agenda::create($this->bloque());

        $this->actingAs($this->admin)
            ->post('/agendas', $this->bloque(['hora_inicio' => '12:00', 'hora_fin' => '14:00']))
            ->assertSessionHasNoErrors();

        $this->actingAs($this->admin)
            ->post('/agendas', $this->bloque(['dia_semana' => 5]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('agendas', 3);
    }

    public function test_rechaza_actividad_inactiva(): void
    {
        $this->actividad->update(['activo' => false]);

        $this->actingAs($this->admin)
            ->from('/agendas')
            ->post('/agendas', $this->bloque())
            ->assertSessionHasErrors('actividad_id');

        $this->assertDatabaseCount('agendas', 0);
    }

    public function test_admin_actualiza_y_elimina_bloques(): void
    {
        $agenda = Agenda::create($this->bloque());

        $this->actingAs($this->admin)
            ->put("/agendas/{$agenda->id}", $this->bloque([
                'hora_fin' => '13:00',
                'cupos' => 8,
            ]))
            ->assertRedirect();

        $this->assertDatabaseHas('agendas', [
            'id' => $agenda->id,
            'hora_fin' => '13:00:00',
            'cupos' => 8,
        ]);

        $this->actingAs($this->admin)
            ->delete("/agendas/{$agenda->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('agendas', ['id' => $agenda->id]);
    }

    public function test_calcula_horas_y_cupos_del_mes(): void
    {
        // Enero de 2026 tiene 5 jueves: 1, 8, 15, 22 y 29.
        $agenda = new Agenda($this->bloque());
        $agenda->hora_inicio = '08:00:00';
        $agenda->hora_fin = '12:00:00';
        $agenda->cupos = 6;

        $this->assertCount(5, $agenda->ocurrenciasEnMes());
        $this->assertSame(4.0, $agenda->duracionHoras());
        $this->assertSame(20.0, $agenda->horasDelMes());
    }
}
