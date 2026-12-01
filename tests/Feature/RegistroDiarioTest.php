<?php

namespace Tests\Feature;

use App\Models\Actividad;
use App\Models\AsignacionHora;
use App\Models\Establecimiento;
use App\Models\Notificacion;
use App\Models\RegistroHora;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistroDiarioTest extends TestCase
{
    use RefreshDatabase;

    private Usuario $admin;

    private Usuario $profesional;

    private Usuario $otro;

    private AsignacionHora $tareaA;

    private AsignacionHora $tareaB;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::create(2026, 11, 18, 12, 0, 0, 'America/Santiago'));

        $est = Establecimiento::firstOrCreate(['nombre' => 'CESFAM Piloto']);
        $tipo = TipoActividad::firstOrCreate(['codigo' => 'consulta'], ['nombre' => 'Consulta', 'activo' => true]);
        $actA = Actividad::firstOrCreate(['codigo' => 'A'], ['tipo_actividad_id' => $tipo->id, 'nombre' => 'Consulta médica', 'activo' => true]);
        $actB = Actividad::firstOrCreate(['codigo' => 'B'], ['tipo_actividad_id' => $tipo->id, 'nombre' => 'Control sano', 'activo' => true]);

        $base = ['password' => bcrypt('secret'), 'estado' => true, 'establecimiento_id' => $est->id];
        $this->admin = Usuario::create($base + ['nombre' => 'Admin', 'apellido' => 'Uno', 'rut' => '11111111-1', 'usuario' => 'admin', 'email' => 'a@t.cl', 'rol' => 'Administrador']);
        $this->profesional = Usuario::create($base + ['nombre' => 'Ana', 'apellido' => 'Pérez', 'rut' => '22222222-2', 'usuario' => 'ana', 'email' => 'ana@t.cl', 'rol' => 'Usuario']);
        $this->otro = Usuario::create($base + ['nombre' => 'Otro', 'apellido' => 'Más', 'rut' => '33333333-3', 'usuario' => 'otro', 'email' => 'o@t.cl', 'rol' => 'Usuario']);

        $this->tareaA = AsignacionHora::create(['usuario_id' => $this->profesional->id, 'actividad_id' => $actA->id, 'mes' => 11, 'anio' => 2026, 'horas_programadas' => 10, 'horas_ejecutadas' => 0, 'fecha_limite' => '2026-11-30']);
        $this->tareaB = AsignacionHora::create(['usuario_id' => $this->profesional->id, 'actividad_id' => $actB->id, 'mes' => 11, 'anio' => 2026, 'horas_programadas' => 4, 'horas_ejecutadas' => 0, 'fecha_limite' => '2026-11-30']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_el_trabajador_ve_su_registro_diario(): void
    {
        $this->actingAs($this->profesional)
            ->get('/registro-diario')
            ->assertOk()
            ->assertSee('Mis horas de hoy')
            ->assertSee('Consulta médica')
            ->assertSee('Control sano');
    }

    public function test_registra_horas_del_dia_en_varias_tareas(): void
    {
        $this->actingAs($this->profesional)
            ->post('/registro-diario', ['fecha' => '2026-11-18', 'horas' => [$this->tareaA->id => '3', $this->tareaB->id => '1.5']])
            ->assertRedirect();

        $this->assertSame(2, RegistroHora::count());
        $this->assertEquals(3, (float) $this->tareaA->fresh()->horas_ejecutadas);
        $this->assertEquals(1.5, (float) $this->tareaB->fresh()->horas_ejecutadas);
    }

    public function test_no_deja_pasarse_de_lo_pendiente_ni_registrar_dias_futuros(): void
    {
        $this->actingAs($this->profesional)
            ->post('/registro-diario', ['fecha' => '2026-11-18', 'horas' => [$this->tareaB->id => '5']])
            ->assertSessionHasErrors('horas.' . $this->tareaB->id);

        $this->actingAs($this->profesional)
            ->post('/registro-diario', ['fecha' => '2026-11-19', 'horas' => [$this->tareaA->id => '1']])
            ->assertSessionHasErrors('fecha');

        $this->assertSame(0, RegistroHora::count());
    }

    public function test_no_deja_registrar_en_tareas_ajenas(): void
    {
        $this->actingAs($this->otro)
            ->post('/registro-diario', ['fecha' => '2026-11-18', 'horas' => [$this->tareaA->id => '1']])
            ->assertNotFound();
    }

    public function test_al_completar_el_mes_avisa_al_trabajador_y_al_administrador_una_sola_vez(): void
    {
        $this->actingAs($this->profesional)
            ->post('/registro-diario', ['fecha' => '2026-11-17', 'horas' => [$this->tareaA->id => '6']]);

        $this->assertSame(0, Notificacion::where('tipo', 'mes_cumplido')->count());

        $this->actingAs($this->profesional)
            ->post('/registro-diario', ['fecha' => '2026-11-18', 'horas' => [$this->tareaA->id => '4', $this->tareaB->id => '4']])
            ->assertSessionHas('success', fn ($m) => str_contains($m, 'cumpliste todas tus horas del mes'));

        $this->assertSame(1, Notificacion::where('tipo', 'mes_cumplido')->where('usuario_id', $this->profesional->id)->count());
        $this->assertSame(1, Notificacion::where('tipo', 'mes_cumplido')->where('usuario_id', $this->admin->id)->count());

        // Quitar y volver a registrar no repite el aviso
        $registro = RegistroHora::where('asignacion_hora_id', $this->tareaB->id)->first();
        $this->actingAs($this->profesional)->delete('/registro-diario/' . $registro->id)->assertRedirect();
        $this->assertEquals(0, (float) $this->tareaB->fresh()->horas_ejecutadas);

        $this->actingAs($this->profesional)
            ->post('/registro-diario', ['fecha' => '2026-11-18', 'horas' => [$this->tareaB->id => '4']]);

        $this->assertSame(2, Notificacion::where('tipo', 'mes_cumplido')->count());
    }

    public function test_el_registro_por_tarea_tambien_queda_en_el_diario(): void
    {
        $this->actingAs($this->profesional)
            ->post('/asignacion-horas/' . $this->tareaA->id . '/registrar-horas', ['horas' => '2'])
            ->assertRedirect();

        $this->assertSame(1, RegistroHora::whereDate('fecha', '2026-11-18')->count());
    }

    public function test_no_quita_registros_de_otro_trabajador(): void
    {
        $registro = RegistroHora::create(['usuario_id' => $this->profesional->id, 'asignacion_hora_id' => $this->tareaA->id, 'fecha' => '2026-11-18', 'horas' => 1]);

        $this->actingAs($this->otro)->delete('/registro-diario/' . $registro->id)->assertNotFound();
        $this->assertNotNull($registro->fresh());
    }
}
