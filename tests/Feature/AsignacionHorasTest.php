<?php

namespace Tests\Feature;

use App\Models\Actividad;
use App\Models\AsignacionHora;
use App\Models\Establecimiento;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AsignacionHorasTest extends TestCase
{
    use RefreshDatabase;

    private function administrador(): Usuario
    {
        return Usuario::create([
            'nombre' => 'Admin',
            'apellido' => 'Prueba',
            'rut' => '11111111-1',
            'usuario' => 'admin',
            'email' => 'admin@test.cl',
            'password' => bcrypt('secret'),
            'rol' => 'Administrador',
            'estado' => true,
        ]);
    }

    private function profesional(string $usuario, string $rut, ?int $establecimientoId = null): Usuario
    {
        return Usuario::create([
            'nombre' => ucfirst($usuario),
            'apellido' => 'Prueba',
            'rut' => $rut,
            'usuario' => $usuario,
            'email' => $usuario . '@test.cl',
            'password' => bcrypt('secret'),
            'rol' => 'Usuario',
            'estado' => true,
            'establecimiento_id' => $establecimientoId,
        ]);
    }

    private function tipo(): TipoActividad
    {
        return TipoActividad::firstOrCreate(
            ['codigo' => 'consulta_profesional'],
            ['nombre' => 'Consulta profesional', 'activo' => true]
        );
    }

    private function actividad(string $nombre, string $codigo): Actividad
    {
        return Actividad::create([
            'tipo_actividad_id' => $this->tipo()->id,
            'codigo' => $codigo,
            'nombre' => $nombre,
            'activo' => true,
        ]);
    }

    private function asignacion(Usuario $usuario, Actividad $actividad, float $programadas, float $ejecutadas, string $limite): AsignacionHora
    {
        return AsignacionHora::create([
            'usuario_id' => $usuario->id,
            'actividad_id' => $actividad->id,
            'mes' => 11,
            'anio' => 2026,
            'horas_programadas' => $programadas,
            'horas_ejecutadas' => $ejecutadas,
            'fecha_limite' => $limite,
        ]);
    }

    public function test_administrador_filtra_por_estado_y_los_totales_consideran_el_filtro(): void
    {
        $establecimiento = Establecimiento::create(['nombre' => 'CESFAM Piloto']);
        $profesional = $this->profesional('ana', '22222222-2', $establecimiento->id);

        $this->asignacion($profesional, $this->actividad('Consejería', 'CONS'), 10, 10, now()->addDays(5)->toDateString());
        $this->asignacion($profesional, $this->actividad('Visita domiciliaria', 'VIS'), 8, 0, now()->subDays(4)->toDateString());
        $this->asignacion($profesional, $this->actividad('Taller grupal', 'TAL'), 10, 2, now()->addDays(10)->toDateString());

        $response = $this->actingAs($this->administrador())
            ->get('/asignacion-horas?estado=vencida');

        $response->assertOk()
            ->assertSee('Filtros')
            ->assertSee('Visita domiciliaria')
            ->assertSee('1 asignación')
            ->assertSee('8,0 h');

        $this->assertSame(
            ['Visita domiciliaria'],
            $response->viewData('asignaciones')->pluck('actividad.nombre')->all()
        );
    }

    public function test_administrador_filtra_por_establecimiento_y_busca_por_actividad(): void
    {
        $cesfam = Establecimiento::create(['nombre' => 'CESFAM Piloto']);
        $posta = Establecimiento::create(['nombre' => 'Posta Rural']);

        $ana = $this->profesional('ana', '22222222-2', $cesfam->id);
        $bruno = $this->profesional('bruno', '33333333-3', $posta->id);

        $consejeria = $this->actividad('Consejería', 'CONS');
        $visita = $this->actividad('Visita domiciliaria', 'VIS');

        $this->asignacion($ana, $consejeria, 10, 10, now()->addDays(5)->toDateString());
        $this->asignacion($bruno, $visita, 8, 0, now()->addDays(5)->toDateString());

        $admin = $this->administrador();

        $porEstablecimiento = $this->actingAs($admin)
            ->get('/asignacion-horas?establecimiento_id=' . $cesfam->id);

        $porEstablecimiento->assertOk();
        $this->assertSame(
            [$ana->id],
            $porEstablecimiento->viewData('asignaciones')->pluck('usuario_id')->unique()->values()->all()
        );

        $porBusqueda = $this->actingAs($admin)
            ->get('/asignacion-horas?buscar=Visita');

        $porBusqueda->assertOk();
        $this->assertSame(
            [$visita->id],
            $porBusqueda->viewData('asignaciones')->pluck('actividad_id')->unique()->values()->all()
        );
    }

    public function test_totales_y_paginacion_cubren_todo_el_filtro(): void
    {
        $profesional = $this->profesional('ana', '22222222-2');

        for ($i = 1; $i <= 20; $i++) {
            $this->asignacion(
                $profesional,
                $this->actividad('Actividad ' . $i, 'ACT-' . $i),
                5,
                0,
                now()->addDays(5)->toDateString()
            );
        }

        $response = $this->actingAs($this->administrador())
            ->get('/asignacion-horas');

        $response->assertOk()
            ->assertSee('100,0 h')
            ->assertSee('Mostrando');

        $this->assertSame(20, $response->viewData('asignaciones')->total());
        $this->assertSame(15, $response->viewData('asignaciones')->count());
    }

    public function test_usuario_solo_ve_sus_tareas_y_no_puede_usar_los_filtros(): void
    {
        $ana = $this->profesional('ana', '22222222-2');
        $bruno = $this->profesional('bruno', '33333333-3');

        $this->asignacion($ana, $this->actividad('Consejería', 'CONS'), 10, 2, now()->addDays(5)->toDateString());
        $this->asignacion($bruno, $this->actividad('Visita domiciliaria', 'VIS'), 8, 0, now()->addDays(5)->toDateString());

        $this->actingAs($ana)
            ->get('/asignacion-horas?usuario_id=' . $bruno->id)
            ->assertOk()
            ->assertSee('Consejería')
            ->assertDontSee('Visita domiciliaria')
            ->assertDontSee('Aplicar filtros');
    }
}
