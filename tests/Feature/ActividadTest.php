<?php

namespace Tests\Feature;

use App\Models\Actividad;
use App\Models\Bitacora;
use App\Models\Establecimiento;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActividadTest extends TestCase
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

    private function profesional(): Usuario
    {
        return Usuario::create([
            'nombre' => 'Ana',
            'apellido' => 'Pérez',
            'rut' => '22222222-2',
            'usuario' => 'ana',
            'email' => 'ana@test.cl',
            'password' => bcrypt('secret'),
            'rol' => 'Usuario',
            'estado' => true,
        ]);
    }

    private function tipo(): TipoActividad
    {
        return TipoActividad::firstOrCreate(
            ['codigo' => 'consulta_profesional'],
            ['nombre' => 'Consulta profesional', 'activo' => true]
        );
    }

    public function test_administrador_ve_el_catalogo_de_actividades(): void
    {
        $tipo = $this->tipo();
        $establecimiento = Establecimiento::create(['nombre' => 'CESFAM Piloto']);

        Actividad::create([
            'tipo_actividad_id' => $tipo->id,
            'codigo' => 'CONS-ENF',
            'nombre' => 'Consulta de enfermería',
            'establecimiento_id' => $establecimiento->id,
            'activo' => true,
        ]);

        $this->actingAs($this->administrador())
            ->get('/actividades')
            ->assertOk()
            ->assertSee('Catálogo de actividades')
            ->assertSee('Consulta de enfermería')
            ->assertSee('CESFAM Piloto');
    }

    public function test_administrador_crea_una_actividad_y_queda_en_bitacora(): void
    {
        $tipo = $this->tipo();

        $this->actingAs($this->administrador())
            ->post('/actividades', [
                'tipo_actividad_id' => $tipo->id,
                'codigo' => 'PAP',
                'nombre' => 'PAP',
                'activo' => '1',
            ])
            ->assertRedirect('/actividades')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('actividades', [
            'codigo' => 'PAP',
            'nombre' => 'PAP',
            'establecimiento_id' => null,
            'activo' => 1,
        ]);

        $this->assertDatabaseHas('bitacoras', [
            'accion' => 'Creación',
            'modulo' => 'Actividades',
        ]);
    }

    public function test_codigo_y_nombre_deben_ser_unicos(): void
    {
        $tipo = $this->tipo();

        Actividad::create([
            'tipo_actividad_id' => $tipo->id,
            'codigo' => 'PAP',
            'nombre' => 'PAP',
            'activo' => true,
        ]);

        $this->actingAs($this->administrador())
            ->post('/actividades', [
                'tipo_actividad_id' => $tipo->id,
                'codigo' => 'PAP',
                'nombre' => 'PAP',
                'activo' => '1',
            ])
            ->assertSessionHasErrors(['codigo', 'nombre']);

        $this->assertSame(1, Actividad::count());
    }

    public function test_administrador_edita_y_cambia_el_estado(): void
    {
        $tipo = $this->tipo();

        $actividad = Actividad::create([
            'tipo_actividad_id' => $tipo->id,
            'codigo' => 'CONS-MED',
            'nombre' => 'Consulta médica',
            'activo' => true,
        ]);

        $admin = $this->administrador();

        $this->actingAs($admin)
            ->put('/actividades/'.$actividad->id, [
                'tipo_actividad_id' => $tipo->id,
                'codigo' => 'CONS-MED',
                'nombre' => 'Consulta médica general',
                'activo' => '1',
            ])
            ->assertRedirect('/actividades');

        $this->assertSame('Consulta médica general', $actividad->fresh()->nombre);

        $this->actingAs($admin)
            ->patch('/actividades/'.$actividad->id.'/estado')
            ->assertRedirect('/actividades');

        $this->assertFalse($actividad->fresh()->activo);
    }

    public function test_usuario_sin_permiso_recibe_403(): void
    {
        $usuario = $this->profesional();

        $this->actingAs($usuario)->get('/actividades')->assertForbidden();
        $this->actingAs($usuario)->post('/actividades', [])->assertForbidden();
    }
}
