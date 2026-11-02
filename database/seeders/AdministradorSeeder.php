<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdministradorSeeder extends Seeder
{
    public function run(): void
    {
        if (Usuario::where('rol', 'Administrador')->exists()) {
            return;
        }

        $email = env('DAS_ADMIN_EMAIL');

        if (!$email) {
            $this->command?->warn('Sin DAS_ADMIN_EMAIL no se creó la cuenta administradora inicial.');

            return;
        }

        $rut = env('DAS_ADMIN_RUT', '11111111-1');

        Usuario::firstOrCreate(
            ['email' => $email],
            [
                'nombre' => env('DAS_ADMIN_NOMBRE', 'Administrador'),
                'apellido' => env('DAS_ADMIN_APELLIDO', 'DAS'),
                'rut' => $rut,
                'usuario' => env('DAS_ADMIN_USUARIO', 'admin'),
                'password' => Hash::make(env('DAS_ADMIN_PASSWORD', $rut)),
                'rol' => 'Administrador',
                'estado' => true,
            ]
        );
    }
}
