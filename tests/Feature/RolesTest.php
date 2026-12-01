<?php

namespace Tests\Feature;

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolesTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(string $nombre, string $rut, string $rol, bool $estado = true): Usuario
    {
        return Usuario::create([
            'nombre' => $nombre,
            'apellido' => 'Prueba',
            'rut' => $rut,
            'usuario' => strtolower($nombre),
            'email' => strtolower($nombre) . '@test.cl',
            'password' => bcrypt('secret'),
            'rol' => $rol,
            'estado' => $estado,
        ]);
    }

    public function test_pagina_lista_las_cuentas_con_su_rol(): void
    {
        $admin = $this->usuario('Admin', '11111111-1', 'Administrador');
        $this->usuario('Ana', '22222222-2', 'Usuario');

        $this->actingAs($admin)
            ->get('/roles')
            ->assertOk()
            ->assertSee('Cuentas y rol asignado')
            ->assertSee('Ana Prueba')
            ->assertSee('Tu cuenta');
    }

    public function test_administrador_cambia_el_rol_de_otra_cuenta(): void
    {
        $admin = $this->usuario('Admin', '11111111-1', 'Administrador');
        $ana = $this->usuario('Ana', '22222222-2', 'Usuario');

        $this->actingAs($admin)
            ->patch('/roles/' . $ana->id, ['rol' => 'Administrador'])
            ->assertRedirect('/roles')
            ->assertSessionHas('success');

        $this->assertSame('Administrador', $ana->fresh()->rol);
    }

    public function test_no_puede_cambiar_su_propio_rol(): void
    {
        $admin = $this->usuario('Admin', '11111111-1', 'Administrador');

        $this->actingAs($admin)
            ->patch('/roles/' . $admin->id, ['rol' => 'Usuario'])
            ->assertRedirect('/roles')
            ->assertSessionHas('error');

        $this->assertSame('Administrador', $admin->fresh()->rol);
    }

    public function test_no_puede_quedar_sin_administradores_activos(): void
    {
        // Se simula una sesión administrativa que quedó abierta tras desactivar la cuenta.
        $adminInactivo = $this->usuario('Admin', '11111111-1', 'Administrador', false);
        $otroAdmin = $this->usuario('Bruno', '33333333-3', 'Administrador');

        $this->actingAs($adminInactivo)
            ->patch('/roles/' . $otroAdmin->id, ['rol' => 'Usuario'])
            ->assertRedirect('/roles')
            ->assertSessionHas('error');

        $this->assertSame('Administrador', $otroAdmin->fresh()->rol);
    }

    public function test_no_puede_desactivar_al_ultimo_administrador_activo(): void
    {
        $adminInactivo = $this->usuario('Admin', '11111111-1', 'Administrador', false);
        $otroAdmin = $this->usuario('Bruno', '33333333-3', 'Administrador');

        $this->actingAs($adminInactivo)
            ->patch('/usuarios/' . $otroAdmin->id . '/estado')
            ->assertRedirect('/usuarios')
            ->assertSessionHas('error');

        $this->assertTrue($otroAdmin->fresh()->estado);
    }

    public function test_no_puede_desactivar_su_propia_cuenta(): void
    {
        $admin = $this->usuario('Admin', '11111111-1', 'Administrador');

        $this->actingAs($admin)
            ->patch('/usuarios/' . $admin->id . '/estado')
            ->assertRedirect('/usuarios')
            ->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->estado);
    }

    public function test_usuario_sin_permiso_recibe_403(): void
    {
        $ana = $this->usuario('Ana', '22222222-2', 'Usuario');
        $bruno = $this->usuario('Bruno', '33333333-3', 'Usuario');

        $this->actingAs($ana)->get('/roles')->assertForbidden();
        $this->actingAs($ana)->patch('/roles/' . $bruno->id, ['rol' => 'Administrador'])->assertForbidden();
    }
}
