<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tipos_establecimiento')) {
            Schema::create('tipos_establecimiento', function (Blueprint $table) {
                $table->id();
                $table->string('codigo', 30)->unique();
                $table->string('nombre', 80);
                $table->boolean('activo')->default(true);
                $table->timestamps();
            });
        }

        $ahora = now();

        $tipos = [
            ['codigo' => 'cesfam', 'nombre' => 'CESFAM'],
            ['codigo' => 'cecosf', 'nombre' => 'CECOSF'],
            ['codigo' => 'laboratorio', 'nombre' => 'Laboratorio clínico'],
            ['codigo' => 'uapo', 'nombre' => 'UAPO'],
            ['codigo' => 'sar', 'nombre' => 'SAR'],
            ['codigo' => 'posta', 'nombre' => 'Posta rural'],
            ['codigo' => 'dental', 'nombre' => 'Clínica dental'],
            ['codigo' => 'adri', 'nombre' => 'Sala ADRI'],
        ];

        foreach ($tipos as $tipo) {
            DB::table('tipos_establecimiento')->insertOrIgnore([
                'codigo' => $tipo['codigo'],
                'nombre' => $tipo['nombre'],
                'activo' => true,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tipos_establecimiento');
    }
};
