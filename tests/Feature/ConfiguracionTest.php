<?php

namespace Tests\Feature;

use App\Mail\AlertaMail;
use App\Models\Configuracion;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ConfiguracionTest extends TestCase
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
            'apellido' => 'Prueba',
            'rut' => '22222222-2',
            'usuario' => 'ana',
            'email' => 'ana@test.cl',
            'password' => bcrypt('secret'),
            'rol' => 'Usuario',
            'estado' => true,
        ]);
    }

    public function test_pagina_muestra_tipos_de_actividad(): void
    {
        $this->actingAs($this->administrador())
            ->get('/configuracion')
            ->assertOk()
            ->assertSee('Tipos de actividad')
            ->assertSee('Consulta médica')
            ->assertDontSee('Estado del sistema')
            ->assertSee('Umbrales del semáforo');
    }

    public function test_administrador_crea_un_tipo_de_actividad(): void
    {
        $this->actingAs($this->administrador())
            ->post('/configuracion/tipos', ['nombre' => 'Visita domiciliaria'])
            ->assertRedirect('/configuracion')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('tipos_actividad', [
            'codigo' => 'visita_domiciliaria',
            'nombre' => 'Visita domiciliaria',
            'activo' => 1,
        ]);

        $this->assertDatabaseHas('bitacoras', [
            'accion' => 'Creación',
            'modulo' => 'Tipos de actividad',
        ]);
    }

    public function test_nombre_de_tipo_debe_ser_unico(): void
    {
        $this->actingAs($this->administrador())
            ->post('/configuracion/tipos', ['nombre' => 'Consulta médica'])
            ->assertSessionHasErrors('nombre');

        $this->assertSame(1, TipoActividad::where('nombre', 'Consulta médica')->count());
    }

    public function test_no_se_puede_desactivar_el_ultimo_tipo_activo(): void
    {
        TipoActividad::where('codigo', '!=', 'otra')->update(['activo' => false]);
        $ultimo = TipoActividad::where('codigo', 'otra')->firstOrFail();

        $this->actingAs($this->administrador())
            ->patch('/configuracion/tipos/' . $ultimo->id . '/estado')
            ->assertRedirect('/configuracion')
            ->assertSessionHas('error');

        $this->assertTrue($ultimo->fresh()->activo);
    }

    public function test_administrador_desactiva_un_tipo_cuando_queda_otro_activo(): void
    {
        $tipo = TipoActividad::where('codigo', 'taller')->firstOrFail();

        $this->actingAs($this->administrador())
            ->patch('/configuracion/tipos/' . $tipo->id . '/estado')
            ->assertRedirect('/configuracion')
            ->assertSessionHas('success');

        $this->assertFalse($tipo->fresh()->activo);
    }

    public function test_correo_de_prueba_se_envia_a_los_destinatarios_configurados(): void
    {
        Mail::fake();
        Configuracion::actualizar('alertas_correo_destinatarios', 'jefe@test.cl');

        $this->actingAs($this->administrador())
            ->post('/configuracion/probar-correo')
            ->assertRedirect('/configuracion')
            ->assertSessionHas('success');

        Mail::assertSent(AlertaMail::class, function (AlertaMail $correo) {
            return $correo->hasTo('jefe@test.cl');
        });
    }

    public function test_usuario_sin_permiso_recibe_403(): void
    {
        $usuario = $this->profesional();
        $tipo = TipoActividad::firstOrFail();

        $this->actingAs($usuario)->get('/configuracion')->assertForbidden();
        $this->actingAs($usuario)->post('/configuracion/tipos', ['nombre' => 'Otro'])->assertForbidden();
        $this->actingAs($usuario)->patch('/configuracion/tipos/' . $tipo->id . '/estado')->assertForbidden();
        $this->actingAs($usuario)->post('/configuracion/probar-correo')->assertForbidden();
    }
}
