<?php

namespace Tests\Feature;

use App\Models\Actividad;
use App\Models\Agenda;
use App\Models\Establecimiento;
use App\Models\TipoActividad;
use App\Models\Usuario;
use App\Services\PlantillaAgendaDas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AgendaDasTest extends TestCase
{
    use RefreshDatabase;

    private Usuario $admin;

    private Usuario $profesional;

    protected function setUp(): void
    {
        parent::setUp();

        $est = Establecimiento::firstOrCreate(['nombre' => 'CESFAM Piloto']);
        $base = ['password' => bcrypt('secret'), 'estado' => true, 'establecimiento_id' => $est->id];
        $this->admin = Usuario::create($base + ['nombre' => 'Admin', 'apellido' => 'Uno', 'rut' => '11111111-1', 'usuario' => 'admin', 'email' => 'a@t.cl', 'rol' => 'Administrador']);
        $this->profesional = Usuario::create($base + ['nombre' => 'Ana', 'apellido' => 'Pérez', 'rut' => '22222222-2', 'usuario' => 'ana', 'email' => 'ana@t.cl', 'rol' => 'Usuario']);
    }

    private function archivo(): UploadedFile
    {
        return new UploadedFile(base_path('tests/Fixtures/agenda_das_ejemplo.xlsx'), 'Agenda Diciembre.xlsx', null, null, true);
    }

    public function test_la_planilla_se_convierte_en_bloques_por_actividad(): void
    {
        $r = (new PlantillaAgendaDas)->leer(base_path('tests/Fixtures/agenda_das_ejemplo.xlsx'));
        $bloques = collect($r['bloques']);

        // Lunes: Morbilidad 08:00, 08:20 y 08:40 -> un bloque de 08:00 a 09:00 con 3 cupos
        $morbilidad = $bloques->first(fn ($b) => $b['dia_semana'] === 1 && $b['hora_inicio'] === '08:00');
        $this->assertSame('09:00', $morbilidad['hora_fin']);
        $this->assertSame(3, $morbilidad['cupos']);
        $this->assertSame('Morbilidad', $r['actividades'][$morbilidad['clave']]);

        // "PSCV" y "Pscv" son la misma actividad; el último cupo termina a las 13:00
        $pscv = $bloques->first(fn ($b) => $b['dia_semana'] === 1 && $b['hora_inicio'] === '10:00');
        $this->assertSame(['13:00', 4], [$pscv['hora_fin'], $pscv['cupos']]);

        // "Ingresor/Control Multimorbilidad" se une con "Ingreso/Control Multimorbilidad"
        $multi = $bloques->first(fn ($b) => $b['dia_semana'] === 2 && $b['hora_inicio'] === '10:00');
        $this->assertSame(['13:00', 3], [$multi['hora_fin'], $multi['cupos']]);

        // Viernes: la nota de Preparación box queda como observación
        $box = $bloques->first(fn ($b) => $b['dia_semana'] === 5 && $b['hora_inicio'] === '08:00');
        $this->assertSame('08:15', $box['hora_fin']);
        $this->assertStringContainsString('Abrir box', $box['observacion']);

        $this->assertCount(26, $r['bloques']);
    }

    public function test_el_administrador_carga_la_agenda_y_se_crean_las_actividades(): void
    {
        $tipo = TipoActividad::firstOrCreate(['codigo' => 'consulta_medica'], ['nombre' => 'Consulta médica', 'activo' => true]);
        Actividad::create(['tipo_actividad_id' => $tipo->id, 'codigo' => 'MORB', 'nombre' => 'Morbilidad', 'activo' => true]);

        $this->actingAs($this->admin)
            ->post('/agendas/importar-das', [
                'usuario_id' => $this->profesional->id, 'mes' => 12, 'anio' => 2026, 'archivo' => $this->archivo(),
            ])
            ->assertRedirect()
            ->assertSessionHas('success', fn ($m) => str_contains($m, '26 bloques') && str_contains($m, 'PSCV'));

        $this->assertSame(26, Agenda::where('usuario_id', $this->profesional->id)->where('mes', 12)->count());
        // Morbilidad ya existía: no se duplica
        $this->assertSame(1, Actividad::where('nombre', 'Morbilidad')->count());
        $this->assertDatabaseHas('actividades', ['nombre' => 'PSCV', 'activo' => true]);

        // El trabajador ve la agenda y la nota en Mi agenda
        $this->actingAs($this->profesional)
            ->get('/mi-agenda?mes=12&anio=2026')
            ->assertOk()
            ->assertSee('Ecografia Renal')
            ->assertSee('Abrir box');
    }

    public function test_sin_reemplazar_no_choca_con_la_agenda_existente_y_con_reemplazar_la_cambia(): void
    {
        $tipo = TipoActividad::firstOrCreate(['codigo' => 'otra'], ['nombre' => 'Otra actividad', 'activo' => true]);
        $act = Actividad::create(['tipo_actividad_id' => $tipo->id, 'codigo' => 'X', 'nombre' => 'Antigua', 'activo' => true]);
        Agenda::create(['usuario_id' => $this->profesional->id, 'actividad_id' => $act->id, 'anio' => 2026, 'mes' => 12,
            'dia_semana' => 1, 'hora_inicio' => '08:30:00', 'hora_fin' => '09:30:00', 'cupos' => 2]);

        $this->actingAs($this->admin)
            ->post('/agendas/importar-das', ['usuario_id' => $this->profesional->id, 'mes' => 12, 'anio' => 2026, 'archivo' => $this->archivo()])
            ->assertSessionHas('error');
        $this->assertSame(1, Agenda::count());

        $this->actingAs($this->admin)
            ->post('/agendas/importar-das', ['usuario_id' => $this->profesional->id, 'mes' => 12, 'anio' => 2026,
                'archivo' => $this->archivo(), 'reemplazar' => '1'])
            ->assertSessionHas('success');
        $this->assertSame(26, Agenda::count());
        $this->assertSame(0, Agenda::where('actividad_id', $act->id)->count());
    }

    public function test_un_usuario_no_puede_cargar_agendas(): void
    {
        $this->actingAs($this->profesional)
            ->post('/agendas/importar-das', ['usuario_id' => $this->profesional->id, 'mes' => 12, 'anio' => 2026, 'archivo' => $this->archivo()])
            ->assertForbidden();
    }
}
