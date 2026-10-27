<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipos_actividad', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 30)->unique();
            $table->string('nombre', 80);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        $ahora = now();

        DB::table('tipos_actividad')->insert([
            ['codigo' => 'consulta_medica', 'nombre' => 'Consulta médica', 'activo' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
            ['codigo' => 'consulta_profesional', 'nombre' => 'Consulta profesional', 'activo' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
            ['codigo' => 'prestacion_preventiva', 'nombre' => 'Prestación preventiva', 'activo' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
            ['codigo' => 'procedimiento', 'nombre' => 'Procedimiento', 'activo' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
            ['codigo' => 'taller', 'nombre' => 'Taller y educación grupal', 'activo' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
            ['codigo' => 'capacitacion', 'nombre' => 'Capacitación', 'activo' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
            ['codigo' => 'otra', 'nombre' => 'Otra actividad', 'activo' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('tipos_actividad');
    }
};
